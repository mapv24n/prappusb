<?php
require_once __DIR__ . '/../core/Database.php';

class EncuentroModel {

  public static function listByPractica(int $practicaId): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT en.*, sp.numero_semana, sp.fecha_inicio AS semana_inicio, sp.fecha_fin AS semana_fin
      FROM encuentro en
      JOIN semana_practica sp ON sp.id = en.semana_id
      WHERE sp.practica_id = ?
      ORDER BY sp.fecha_inicio ASC, en.numero_encuentro ASC
    ");
    $st->execute([$practicaId]);
    return $st->fetchAll();
  }

  public static function find(int $id): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT en.*, sp.practica_id
      FROM encuentro en
      JOIN semana_practica sp ON sp.id = en.semana_id
      WHERE en.id=?
      LIMIT 1
    ");
    $st->execute([$id]);
    $r = $st->fetch();
    return $r ?: null;
  }

  public static function create(array $data): void {
    $pdo = Database::pdo();
    $sql = "INSERT INTO encuentro (semana_id, numero_encuentro, fecha, hora_inicio, hora_final, actividades, conclusiones, nota_encuentro, activo, firmado_estudiante)
            VALUES (:semana_id,:numero_encuentro,:fecha,:hora_inicio,:hora_final,:actividades,:conclusiones,:nota_encuentro,1,0)";
    $st = $pdo->prepare($sql);
    $st->execute([
      ':semana_id' => $data['semana_id'],
      ':numero_encuentro' => $data['numero_encuentro'],
      ':fecha' => $data['fecha'] ?: null,
      ':hora_inicio' => $data['hora_inicio'] ?: null,
      ':hora_final' => $data['hora_final'] ?: null,
      ':actividades' => $data['actividades'] ?: null,
      ':conclusiones' => $data['conclusiones'] ?: null,
      ':nota_encuentro' => ($data['nota_encuentro'] === '' ? null : $data['nota_encuentro'])
    ]);
  }

  public static function update(int $id, array $data): void {
    $pdo = Database::pdo();
    $sql = "UPDATE encuentro SET
              semana_id=:semana_id,
              numero_encuentro=:numero_encuentro,
              fecha=:fecha,
              hora_inicio=:hora_inicio,
              hora_final=:hora_final,
              actividades=:actividades,
              conclusiones=:conclusiones,
              nota_encuentro=:nota_encuentro
            WHERE id=:id";
    $st = $pdo->prepare($sql);
    $st->execute([
      ':id' => $id,
      ':semana_id' => $data['semana_id'],
      ':numero_encuentro' => $data['numero_encuentro'],
      ':fecha' => $data['fecha'] ?: null,
      ':hora_inicio' => $data['hora_inicio'] ?: null,
      ':hora_final' => $data['hora_final'] ?: null,
      ':actividades' => $data['actividades'] ?: null,
      ':conclusiones' => $data['conclusiones'] ?: null,
      ':nota_encuentro' => ($data['nota_encuentro'] === '' ? null : $data['nota_encuentro'])
    ]);
  }

  public static function signByStudent(int $encuentroId, int $usuarioId): void {
    $pdo = Database::pdo();
    $st = $pdo->prepare("UPDATE encuentro
      SET firmado_estudiante=1, firmado_en=NOW(), firmado_por_usuario_id=?
      WHERE id=? AND firmado_estudiante=0");
    $st->execute([$usuarioId, $encuentroId]);
  }

  public static function pendingForStudent(int $cedulaEstudiante): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT en.*, sp.numero_semana, sp.fecha_inicio AS semana_inicio, sp.fecha_fin AS semana_fin,
             p.id AS practica_id, em.nombre AS empresa_nombre, per.nombre AS periodo_nombre
      FROM practica p
      JOIN semana_practica sp ON sp.practica_id = p.id
      JOIN encuentro en ON en.semana_id = sp.id
      JOIN empresa em ON em.nit = p.nit_empresa
      JOIN periodo per ON per.id = p.periodo_id
      WHERE p.cedula_estudiante = ? AND en.activo=1 AND en.firmado_estudiante=0
      ORDER BY sp.fecha_inicio ASC, en.numero_encuentro ASC
    ");
    $st->execute([$cedulaEstudiante]);
    return $st->fetchAll();
  }
}
