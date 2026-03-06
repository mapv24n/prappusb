<?php
require_once __DIR__ . '/../core/Database.php';

class SemanaPracticaModel {
  public static function listByPractica(int $practicaId): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT * FROM semana_practica WHERE practica_id=? AND activo=1 ORDER BY fecha_inicio ASC");
    $st->execute([$practicaId]);
    return $st->fetchAll();
  }
}
