<?php
require_once __DIR__ . '/../core/Database.php';

class AdminCrudModel {

  // Whitelist de tablas permitidas para CRUD desde el Admin
  public static function allowedTables(): array {
    return [
      'usuarios',
      'periodo',
      'programa',
      'estudiante',
      'empresa',
      'tutor_academico',
      'tutor_empresarial',
      'practica',
      'semana_practica',
      'encuentro',
      'informe',
      'evaluacion',
      // 'usuario_perfil' (deprecated) — eliminado en el rediseño
    ];
  }

  public static function tableExists(string $table): bool {
    return in_array($table, self::allowedTables(), true);
  }

  public static function columns(string $table): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
      FROM INFORMATION_SCHEMA.COLUMNS
      WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
      ORDER BY ORDINAL_POSITION
    ");
    $st->execute([$table]);
    return $st->fetchAll();
  }

  public static function primaryKey(string $table): ?string {
    foreach (self::columns($table) as $c) {
      if (($c['COLUMN_KEY'] ?? '') === 'PRI') return $c['COLUMN_NAME'];
    }
    return null;
  }

  public static function foreignKeys(string $table): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("
      SELECT
        k.COLUMN_NAME AS column_name,
        k.REFERENCED_TABLE_NAME AS ref_table,
        k.REFERENCED_COLUMN_NAME AS ref_column
      FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
      WHERE k.TABLE_SCHEMA = DATABASE()
        AND k.TABLE_NAME = ?
        AND k.REFERENCED_TABLE_NAME IS NOT NULL
    ");
    $st->execute([$table]);
    $rows = $st->fetchAll();
    $out = [];
    foreach ($rows as $r) {
      $out[$r['column_name']] = [
        'table' => $r['ref_table'],
        'column' => $r['ref_column']
      ];
    }
    return $out;
  }

  public static function enumOptions(array $col): ?array {
    $type = (string)($col['COLUMN_TYPE'] ?? '');
    if (str_starts_with($type, 'enum(')) {
      $inside = trim(substr($type, 5), ')');
      // split respecting quotes
      preg_match_all("/'((?:\\'|[^'])*)'/", $inside, $m);
      return $m[1] ?? [];
    }
    return null;
  }

  public static function guessLabelColumn(string $table): string {
    // heurística simple para mostrar opciones en selects
    $candidates = ['nombre','nombres','apellidos','email','descripcion','titulo'];
    $cols = array_map(fn($c)=>$c['COLUMN_NAME'], self::columns($table));
    foreach ($candidates as $cand) {
      if (in_array($cand, $cols, true)) return $cand;
    }
    // fallback al PK o primera columna
    $pk = self::primaryKey($table);
    return $pk ?: ($cols[0] ?? 'id');
  }

  public static function refOptions(string $refTable, string $refColumn): array {
    $pdo = Database::pdo();
    $label = self::guessLabelColumn($refTable);

    // Si el label coincide con el refColumn, está bien; si no, mostramos label extra
    if ($label === $refColumn) {
      $sql = "SELECT {$refColumn} AS id, {$refColumn} AS label FROM {$refTable} ORDER BY 2 LIMIT 2000";
    } else {
      $sql = "SELECT {$refColumn} AS id, CONCAT({$refColumn}, ' - ', {$label}) AS label
              FROM {$refTable}
              ORDER BY 2 LIMIT 2000";
    }
    return $pdo->query($sql)->fetchAll();
  }

  public static function listRows(string $table, string $pk, int $limit = 200): array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT * FROM {$table} ORDER BY {$pk} DESC LIMIT {$limit}");
    $st->execute();
    return $st->fetchAll();
  }

  public static function findRow(string $table, string $pk, $id): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT * FROM {$table} WHERE {$pk} = ? LIMIT 1");
    $st->execute([$id]);
    $row = $st->fetch();
    return $row ?: null;
  }

  public static function insertRow(string $table, array $data): void {
    $pdo = Database::pdo();
    $cols = array_keys($data);
    $place = implode(',', array_fill(0, count($cols), '?'));
    $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ") VALUES ({$place})";
    $st = $pdo->prepare($sql);
    $st->execute(array_values($data));
  }

  public static function updateRow(string $table, string $pk, $id, array $data): void {
    $pdo = Database::pdo();
    $cols = array_keys($data);
    $set = implode(',', array_map(fn($c)=>"{$c}=?", $cols));
    $sql = "UPDATE {$table} SET {$set} WHERE {$pk}=?";
    $st = $pdo->prepare($sql);
    $vals = array_values($data);
    $vals[] = $id;
    $st->execute($vals);
  }

  public static function deleteRow(string $table, string $pk, $id): void {
    $pdo = Database::pdo();
    $st = $pdo->prepare("DELETE FROM {$table} WHERE {$pk}=?");
    $st->execute([$id]);
  }
}
