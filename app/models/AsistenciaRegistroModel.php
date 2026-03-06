<?php
require_once __DIR__ . '/../core/Database.php';

class AsistenciaRegistroModel {
  private static array $colCache = [];

  private static function hasColumn(string $table, string $column): bool {
    $key = $table . '.' . $column;
    if (isset(self::$colCache[$key])) return self::$colCache[$key];

    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT COUNT(*) 
      FROM information_schema.COLUMNS 
      WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?
    ");
    $st->execute([$table, $column]);
    self::$colCache[$key] = ((int)$st->fetchColumn() > 0);
    return self::$colCache[$key];
  }

  private static function isLegacyFlatSchema(): bool {
    return self::hasColumn('asistencia_registro', 'semana_id')
      && self::hasColumn('asistencia_registro', 'actividades')
      && self::hasColumn('asistencia_registro', 'horas_cumplidas');
  }

  private static function getSemanaNumeroById(int $practicaId, int $semanaId): ?int {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT numero_semana FROM semana_practica WHERE id=? AND practica_id=? LIMIT 1");
    $st->execute([$semanaId, $practicaId]);
    $n = $st->fetchColumn();
    return $n === false ? null : (int)$n;
  }

  public static function getByPracticaSemana(int $practicaId, int $semanaId): ?array {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $st = $pdo->prepare("
        SELECT ar.*,
               ue.nombre AS firmado_empresarial_por_nombre,
               ua.nombre AS firmado_academico_por_nombre
        FROM asistencia_registro ar
        LEFT JOIN usuarios ue ON ue.id = ar.firmado_empresarial_por_usuario_id
        LEFT JOIN usuarios ua ON ua.id = ar.firmado_academico_por_usuario_id
        WHERE ar.practica_id=? AND ar.semana_id=?
        ORDER BY ar.id DESC
        LIMIT 1
      ");
      $st->execute([$practicaId, $semanaId]);
      $r = $st->fetch();
      return $r ?: null;
    }

    $numeroSemana = self::getSemanaNumeroById($practicaId, $semanaId);
    if ($numeroSemana === null) return null;

    $st = $pdo->prepare("
      SELECT ar.*,
             ? AS semana_id,
             s.numero_semana,
             s.fecha_desde,
             s.fecha_hasta,
             s.actividades,
             s.horas_cumplidas,
             s.aprobado_tutor_empresarial,
             s.aprobado_en,
             ue.nombre AS firmado_empresarial_por_nombre,
             ua.nombre AS firmado_academico_por_nombre
      FROM asistencia_registro ar
      INNER JOIN asistencia_semana s ON s.registro_id = ar.id
      LEFT JOIN usuarios ue ON ue.id = ar.firmado_empresarial_por_usuario_id
      LEFT JOIN usuarios ua ON ua.id = ar.firmado_academico_por_usuario_id
      WHERE ar.practica_id = ? AND s.numero_semana = ?
      ORDER BY ar.id DESC
      LIMIT 1
    ");
    $st->execute([$semanaId, $practicaId, $numeroSemana]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function listByPractica(int $practicaId): array {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $st = $pdo->prepare("SELECT * FROM asistencia_registro WHERE practica_id=? ORDER BY semana_id ASC, id ASC");
      $st->execute([$practicaId]);
      return $st->fetchAll();
    }

    $st = $pdo->prepare("
      SELECT ar.id,
             ar.practica_id,
             ar.estado,
             ar.enviado_en,
             ar.creado_en,
             s.numero_semana,
             sp.id AS semana_id,
             s.actividades,
             s.horas_cumplidas,
             s.aprobado_tutor_empresarial,
             s.aprobado_en
      FROM asistencia_registro ar
      INNER JOIN asistencia_semana s ON s.registro_id = ar.id
      LEFT JOIN semana_practica sp ON sp.practica_id = ar.practica_id AND sp.numero_semana = s.numero_semana
      WHERE ar.practica_id=?
      ORDER BY s.numero_semana ASC, ar.id ASC
    ");
    $st->execute([$practicaId]);
    return $st->fetchAll();
  }

  public static function upsertDraft(int $practicaId, int $semanaId, string $actividades, float $horas, int $userId): int {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $existing = self::getByPracticaSemana($practicaId, $semanaId);
      if ($existing) {
        $st = $pdo->prepare("UPDATE asistencia_registro
          SET actividades=?, horas_cumplidas=?, estado='borrador', actualizado_en=NOW()
          WHERE id=?");
        $st->execute([$actividades, $horas, (int)$existing['id']]);
        return (int)$existing['id'];
      }

      $st = $pdo->prepare("INSERT INTO asistencia_registro
        (practica_id, semana_id, estado, actividades, horas_cumplidas, creado_por_usuario_id, creado_en)
        VALUES (?, ?, 'borrador', ?, ?, ?, NOW())");
      $st->execute([$practicaId, $semanaId, $actividades, $horas, $userId]);
      return (int)$pdo->lastInsertId();
    }

    $numeroSemana = self::getSemanaNumeroById($practicaId, $semanaId);
    if ($numeroSemana === null) {
      throw new RuntimeException('Semana inválida para la práctica.');
    }

    $st = $pdo->prepare("SELECT id FROM asistencia_registro WHERE practica_id=? AND estado='borrador' ORDER BY id DESC LIMIT 1");
    $st->execute([$practicaId]);
    $registroId = (int)($st->fetchColumn() ?: 0);

    if ($registroId <= 0) {
      $ins = $pdo->prepare("
        INSERT INTO asistencia_registro
          (practica_id, estado, creado_por_usuario_id, creado_en)
        VALUES (?, 'borrador', ?, NOW())
      ");
      $ins->execute([$practicaId, $userId]);
      $registroId = (int)$pdo->lastInsertId();
    }

    self::upsertSemanas($registroId, [[
      'numero_semana' => $numeroSemana,
      'fecha_desde' => null,
      'fecha_hasta' => null,
      'actividades' => $actividades,
      'horas_cumplidas' => $horas,
    ]]);

    return $registroId;
  }

  public static function listForEstudiante(int $cedulaEst): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT ar.id,
             ar.estado,
             ar.creado_en,
             ar.enviado_en,
             em.nombre AS empresa_nombre,
             per.nombre AS periodo_nombre
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      INNER JOIN empresa em ON em.nit = p.nit_empresa
      INNER JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_estudiante = ?
      ORDER BY ar.id DESC
    ");
    $st->execute([$cedulaEst]);
    return $st->fetchAll();
  }

  public static function createDraft(int $practicaId, int $userId, array $header): int {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      INSERT INTO asistencia_registro
        (practica_id, institucion_empresa, programa_academico, estudiante_en_practica, area, estado, creado_por_usuario_id, creado_en)
      VALUES
        (?, ?, ?, ?, ?, 'borrador', ?, NOW())
    ");
    $st->execute([
      $practicaId,
      $header['institucion_empresa'] ?? null,
      $header['programa_academico'] ?? null,
      $header['estudiante_en_practica'] ?? null,
      $header['area'] ?? null,
      $userId,
    ]);
    return (int)$pdo->lastInsertId();
  }

  public static function upsertSemanas(int $registroId, array $rows): void {
    $pdo = Database::pdo();
    $up = $pdo->prepare("
      INSERT INTO asistencia_semana
        (registro_id, numero_semana, fecha_desde, fecha_hasta, actividades, horas_cumplidas)
      VALUES
        (?, ?, ?, ?, ?, ?)
      ON DUPLICATE KEY UPDATE
        fecha_desde = VALUES(fecha_desde),
        fecha_hasta = VALUES(fecha_hasta),
        actividades = VALUES(actividades),
        horas_cumplidas = VALUES(horas_cumplidas)
    ");

    foreach ($rows as $r) {
      $up->execute([
        $registroId,
        (int)($r['numero_semana'] ?? 0),
        $r['fecha_desde'] ?? null,
        $r['fecha_hasta'] ?? null,
        $r['actividades'] ?? null,
        ($r['horas_cumplidas'] === '' ? null : ($r['horas_cumplidas'] ?? null)),
      ]);
    }
  }

  public static function findWithContext(int $registroId): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT ar.*,
             p.cedula_estudiante,
             p.cedula_tutor_empresarial,
             p.cedula_tutor_academico,
             CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
             em.nombre AS empresa_nombre,
             per.nombre AS periodo_nombre,
             ue.nombre AS firmado_empresarial_por_nombre,
             ua.nombre AS firmado_academico_por_nombre
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      LEFT JOIN estudiante e ON e.cedula = p.cedula_estudiante
      LEFT JOIN empresa em ON em.nit = p.nit_empresa
      LEFT JOIN periodo per ON per.id = p.periodo_id
      LEFT JOIN usuarios ue ON ue.id = ar.firmado_empresarial_por_usuario_id
      LEFT JOIN usuarios ua ON ua.id = ar.firmado_academico_por_usuario_id
      WHERE ar.id = ?
      LIMIT 1
    ");
    $st->execute([$registroId]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function semanas(int $registroId): array {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $st = $pdo->prepare("
        SELECT COALESCE(sp.numero_semana, ar.semana_id) AS numero_semana,
               sp.fecha_inicio AS fecha_desde,
               sp.fecha_fin AS fecha_hasta,
               ar.actividades,
               ar.horas_cumplidas,
               ar.firmado_tutor_empresarial AS aprobado_tutor_empresarial,
               ar.firmado_empresarial_en AS aprobado_en
        FROM asistencia_registro ar
        LEFT JOIN semana_practica sp ON sp.id = ar.semana_id AND sp.practica_id = ar.practica_id
        WHERE ar.id=?
        ORDER BY COALESCE(sp.numero_semana, ar.semana_id) ASC
      ");
      $st->execute([$registroId]);
      return $st->fetchAll();
    }

    $st = $pdo->prepare("
      SELECT *
      FROM asistencia_semana
      WHERE registro_id=?
      ORDER BY numero_semana ASC
    ");
    $st->execute([$registroId]);
    return $st->fetchAll();
  }

  public static function updateDraft(int $id, array $header): void {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      UPDATE asistencia_registro
      SET institucion_empresa=?,
          programa_academico=?,
          estudiante_en_practica=?,
          area=?,
          actualizado_en=NOW()
      WHERE id=? AND estado='borrador'
    ");
    $st->execute([
      $header['institucion_empresa'] ?? null,
      $header['programa_academico'] ?? null,
      $header['estudiante_en_practica'] ?? null,
      $header['area'] ?? null,
      $id,
    ]);
  }

  public static function submit(int $id): void {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      UPDATE asistencia_registro
      SET estado='enviado', enviado_en=NOW(), actualizado_en=NOW()
      WHERE id=? AND estado='borrador'
    ");
    $st->execute([$id]);
  }

  public static function listPendingEmpresarialByTutor(int $cedulaTutor): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT ar.id,
             ar.enviado_en,
             CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
             em.nombre AS empresa_nombre,
             per.nombre AS periodo_nombre
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      INNER JOIN estudiante e ON e.cedula = p.cedula_estudiante
      INNER JOIN empresa em ON em.nit = p.nit_empresa
      INNER JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_tutor_empresarial = ?
        AND ar.estado IN ('enviado', 'firmado_empresarial')
        AND ar.firmado_tutor_empresarial = 0
      ORDER BY ar.enviado_en DESC, ar.id DESC
    ");
    $st->execute([$cedulaTutor]);
    return $st->fetchAll();
  }

  public static function approveSemanaEmpresarial(int $registroId, int $numeroSemana, int $userId): void {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $check = $pdo->prepare("
        SELECT ar.actividades,
               ar.horas_cumplidas,
               sp.fecha_inicio,
               sp.fecha_fin
        FROM asistencia_registro ar
        LEFT JOIN semana_practica sp ON sp.id = ar.semana_id AND sp.practica_id = ar.practica_id
        WHERE ar.id = ?
        LIMIT 1
      ");
      $check->execute([$registroId]);
      $row = $check->fetch();
      if (!$row) return;

      $hasContenido = (
        ($row['actividades'] !== null && trim((string)$row['actividades']) !== '')
        || ($row['horas_cumplidas'] !== null && $row['horas_cumplidas'] !== '')
        || ($row['fecha_inicio'] !== null && $row['fecha_inicio'] !== '')
        || ($row['fecha_fin'] !== null && $row['fecha_fin'] !== '')
      );
      if (!$hasContenido) return;

      $upReg = $pdo->prepare("
        UPDATE asistencia_registro
        SET firmado_tutor_empresarial = 1,
            firmado_empresarial_en = NOW(),
            firmado_empresarial_por_usuario_id = ?,
            estado = CASE WHEN firmado_tutor_academico = 1 THEN 'firmado_completo' ELSE 'firmado_empresarial' END
        WHERE id = ?
          AND firmado_tutor_empresarial = 0
      ");
      $upReg->execute([$userId, $registroId]);
      return;
    }

    $upSemana = $pdo->prepare("
      UPDATE asistencia_semana
      SET aprobado_tutor_empresarial = 1,
          aprobado_en = NOW()
      WHERE registro_id = ?
        AND numero_semana = ?
        AND (
          (actividades IS NOT NULL AND TRIM(actividades) <> '')
          OR horas_cumplidas IS NOT NULL
          OR fecha_desde IS NOT NULL
          OR fecha_hasta IS NOT NULL
        )
    ");
    $upSemana->execute([$registroId, $numeroSemana]);

    $pend = $pdo->prepare("
      SELECT COUNT(*)
      FROM asistencia_semana
      WHERE registro_id = ?
        AND (
          (actividades IS NOT NULL AND TRIM(actividades) <> '')
          OR horas_cumplidas IS NOT NULL
          OR fecha_desde IS NOT NULL
          OR fecha_hasta IS NOT NULL
        )
        AND aprobado_tutor_empresarial = 0
    ");
    $pend->execute([$registroId]);
    $pending = (int)$pend->fetchColumn();

    if ($pending === 0) {
      $upReg = $pdo->prepare("
        UPDATE asistencia_registro
        SET firmado_tutor_empresarial = 1,
            firmado_empresarial_en = NOW(),
            firmado_empresarial_por_usuario_id = ?,
            estado = CASE WHEN firmado_tutor_academico = 1 THEN 'firmado_completo' ELSE 'firmado_empresarial' END
        WHERE id = ?
      ");
      $upReg->execute([$userId, $registroId]);
    }
  }

  public static function listPendingAcademicoByTutor(int $cedulaTutor): array {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $st = $pdo->prepare("
        SELECT ar.id,
               ar.firmado_empresarial_en,
               CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
               em.nombre AS empresa_nombre,
               per.nombre AS periodo_nombre
        FROM asistencia_registro ar
        INNER JOIN practica p ON p.id = ar.practica_id
        INNER JOIN estudiante e ON e.cedula = p.cedula_estudiante
        INNER JOIN empresa em ON em.nit = p.nit_empresa
        INNER JOIN periodo per ON per.id = p.periodo_id
        WHERE p.cedula_tutor_academico = ?
          AND ar.firmado_tutor_empresarial = 1
          AND ar.firmado_tutor_academico = 0
        ORDER BY ar.firmado_empresarial_en DESC, ar.id DESC
      ");
      
      $st->execute([$cedulaTutor]);
      return $st->fetchAll();
    }

    $st = $pdo->prepare("
      SELECT ar.id,
             MAX(s.aprobado_en) AS firmado_empresarial_en,
             CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
             em.nombre AS empresa_nombre,
             per.nombre AS periodo_nombre
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      INNER JOIN estudiante e ON e.cedula = p.cedula_estudiante
      INNER JOIN empresa em ON em.nit = p.nit_empresa
      INNER JOIN periodo per ON per.id = p.periodo_id
      INNER JOIN asistencia_semana s ON s.registro_id = ar.id
      WHERE p.cedula_tutor_academico = ?
        AND ar.firmado_tutor_academico = 0
      GROUP BY ar.id, estudiante_nombre, empresa_nombre, periodo_nombre
      HAVING
        SUM(
          CASE
            WHEN (s.actividades IS NOT NULL AND TRIM(s.actividades) <> '')
              OR s.horas_cumplidas IS NOT NULL
              OR s.fecha_desde IS NOT NULL
              OR s.fecha_hasta IS NOT NULL
            THEN 1 ELSE 0
          END
        ) > 0
        AND
        SUM(
          CASE
            WHEN (
              (s.actividades IS NOT NULL AND TRIM(s.actividades) <> '')
              OR s.horas_cumplidas IS NOT NULL
              OR s.fecha_desde IS NOT NULL
              OR s.fecha_hasta IS NOT NULL
            )
            AND s.aprobado_tutor_empresarial = 0
            THEN 1 ELSE 0
          END
        ) = 0
      ORDER BY firmado_empresarial_en DESC, ar.id DESC
    ");
    $st->execute([$cedulaTutor]);
    return $st->fetchAll();
  }

  public static function signAcademico(int $id, int $userId, ?string $fechaRevision): void {
    $pdo = Database::pdo();
    $fecha = ($fechaRevision && trim($fechaRevision) !== '') ? $fechaRevision : date('Y-m-d');
    $st = $pdo->prepare("
      UPDATE asistencia_registro
      SET firmado_tutor_academico = 1,
          firmado_academico_en = NOW(),
          firmado_academico_por_usuario_id = ?,
          fecha_revision = ?,
          estado = CASE WHEN firmado_tutor_empresarial = 1 THEN 'firmado_completo' ELSE estado END
      WHERE id = ?
        AND firmado_tutor_empresarial = 1
        AND firmado_tutor_academico = 0
    ");
    $st->execute([$userId, $fecha, $id]);
  }

  public static function listPendingForTutorEmpresarial(int $cedulaTutorEmpresarial): array {
    $pdo = Database::pdo();

    if (self::isLegacyFlatSchema()) {
      $sql = "SELECT ar.*,
                p.cedula_estudiante,
                p.nit_empresa,
                e.nombres AS estudiante_nombres,
                e.apellidos AS estudiante_apellidos,
                em.nombre AS empresa_nombre,
                sp.numero_semana,
                sp.fecha_inicio AS semana_fecha_inicio,
                sp.fecha_fin AS semana_fecha_fin
              FROM asistencia_registro ar
              INNER JOIN practica p ON p.id = ar.practica_id
              LEFT JOIN semana_practica sp ON sp.id = ar.semana_id
              LEFT JOIN estudiante e ON e.cedula = p.cedula_estudiante
              LEFT JOIN empresa em ON em.nit = p.nit_empresa
              WHERE ar.firmado_tutor_empresarial = 0
                AND p.cedula_tutor_empresarial = ?
              ORDER BY ar.enviado_en DESC, ar.id DESC";
      $st = $pdo->prepare($sql);
      $st->execute([$cedulaTutorEmpresarial]);
      return $st->fetchAll();
    }

    $sql = "
      SELECT ar.id,
             ar.practica_id,
             sp.id AS semana_id,
             ar.enviado_en,
             p.cedula_estudiante,
             p.nit_empresa,
             e.nombres AS estudiante_nombres,
             e.apellidos AS estudiante_apellidos,
             em.nombre AS empresa_nombre,
             s.numero_semana,
             sp.fecha_inicio AS semana_fecha_inicio,
             sp.fecha_fin AS semana_fecha_fin,
             s.horas_cumplidas
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      INNER JOIN asistencia_semana s ON s.registro_id = ar.id
      LEFT JOIN semana_practica sp ON sp.practica_id = ar.practica_id AND sp.numero_semana = s.numero_semana
      LEFT JOIN estudiante e ON e.cedula = p.cedula_estudiante
      LEFT JOIN empresa em ON em.nit = p.nit_empresa
      WHERE ar.firmado_tutor_empresarial = 0
        AND p.cedula_tutor_empresarial = ?
        AND (
          (s.actividades IS NOT NULL AND TRIM(s.actividades) <> '')
          OR s.horas_cumplidas IS NOT NULL
        )
      ORDER BY ar.enviado_en DESC, ar.id DESC, s.numero_semana ASC
    ";
    $st = $pdo->prepare($sql);
    $st->execute([$cedulaTutorEmpresarial]);
    return $st->fetchAll();
  }

  public static function getPendingForTutorEmpresarial(int $registroId, int $cedulaTutorEmpresarial): ?array {
    $pdo = Database::pdo();
    $sql = "
      SELECT ar.*
      FROM asistencia_registro ar
      INNER JOIN practica p ON p.id = ar.practica_id
      WHERE ar.id = ?
        AND ar.firmado_tutor_empresarial = 0
        AND p.cedula_tutor_empresarial = ?
      LIMIT 1
    ";
    $st = $pdo->prepare($sql);
    $st->execute([$registroId, $cedulaTutorEmpresarial]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function signByTutorEmpresarial(int $registroId, int $userId): void {
    $pdo = Database::pdo();
    $sql = "
      UPDATE asistencia_registro
      SET firmado_tutor_empresarial = 1,
          firmado_empresarial_en = NOW(),
          firmado_empresarial_por_usuario_id = ?,
          estado = CASE WHEN firmado_tutor_academico = 1 THEN 'firmado_completo' ELSE 'firmado_empresarial' END
      WHERE id = ?
    ";
    $st = $pdo->prepare($sql);
    $st->execute([$userId, $registroId]);
  }
}
