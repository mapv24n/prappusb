<?php
require_once __DIR__ . '/../core/Database.php';

class PracticaModel {

  public static function listByTutorAcademicoCedula(int $cedulaTutor): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        em.nombre AS empresa_nombre,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_tutor_academico = ? AND p.activo=1
      ORDER BY p.id DESC
    ");
    $st->execute([$cedulaTutor]);
    return $st->fetchAll();
  }


  public static function getRaw(int $practicaId): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT * FROM practica WHERE id = ? LIMIT 1");
    $st->execute([$practicaId]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function getForTutorAcademico(int $practicaId, int $cedulaTutor): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        e.correo AS estudiante_correo,
        em.nombre AS empresa_nombre,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.id = ? AND p.cedula_tutor_academico = ?
      LIMIT 1
    ");
    $st->execute([$practicaId, $cedulaTutor]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function getForEstudiante(int $cedulaEst): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        em.nombre AS empresa_nombre,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_estudiante = ?
      ORDER BY p.id DESC
      LIMIT 1
    ");
    $st->execute([$cedulaEst]);
    $r = $st->fetch();
    return $r ?: null;
  }

  
  public static function listByTutorEmpresarialCedula(int $cedulaTutor): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        em.nombre AS empresa_nombre,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_tutor_empresarial = ? AND p.activo=1
      ORDER BY p.id DESC
    ");
    $st->execute([$cedulaTutor]);
    return $st->fetchAll();
  }

  public static function getForTutorEmpresarial(int $practicaId, int $cedulaTutor): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        e.telefono AS estudiante_telefono,
        e.correo AS estudiante_correo,
        em.nombre AS empresa_nombre,
        em.nit AS empresa_nit,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.id = ? AND p.cedula_tutor_empresarial = ?
      LIMIT 1
    ");
    $st->execute([$practicaId, $cedulaTutor]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function getDetails(int $practicaId): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        e.telefono AS estudiante_telefono,
        e.correo AS estudiante_correo,
        prg.nombre AS programa_nombre,
        em.nombre AS empresa_nombre,
        em.nit AS empresa_nit,
        per.nombre AS periodo_nombre,
        CONCAT(ta.nombres,' ',ta.apellidos) AS tutor_academico_nombre,
        ta.cedula AS cedula_tutor_academico,
        CONCAT(te.nombres,' ',te.apellidos) AS tutor_empresarial_nombre,
        te.cedula AS cedula_tutor_empresarial
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      LEFT JOIN programa prg ON prg.id = e.programa_id
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      LEFT JOIN tutor_academico ta ON ta.cedula = p.cedula_tutor_academico
      LEFT JOIN tutor_empresarial te ON te.cedula = p.cedula_tutor_empresarial
      WHERE p.id = ?
      LIMIT 1
    ");
    $st->execute([$practicaId]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function listAllActive(): array {
    $pdo = Database::pdo();
    $st = $pdo->query("
      SELECT
        p.*,
        CONCAT(e.nombres,' ',e.apellidos) AS estudiante_nombre,
        e.cedula AS cedula_estudiante,
        em.nombre AS empresa_nombre,
        per.nombre AS periodo_nombre
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.activo=1 AND e.activo=1
      ORDER BY p.id DESC
      LIMIT 1000
    ");
    return $st->fetchAll();
  }

}
