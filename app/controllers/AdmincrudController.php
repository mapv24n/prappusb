<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/AdminCrudModel.php';

class AdmincrudController extends Controller {

  private function requireAdmin(): void {
    if (Auth::role() !== 'admin') {
      http_response_code(403);
      exit('Acceso restringido (solo Administrador)');
    }
  }

  private function tableOrDie(): string {
    $table = trim($_GET['t'] ?? '');
    if (!$table || !AdminCrudModel::tableExists($table)) {
      http_response_code(400);
      exit('Tabla no permitida.');
    }
    return $table;
  }

  public function index(): void {
    $this->requireAdmin();
    $table = $this->tableOrDie();

    $pk = AdminCrudModel::primaryKey($table);
    if (!$pk) { http_response_code(500); exit('La tabla no tiene PK definida.'); }

    $columns = AdminCrudModel::columns($table);
    $rows = AdminCrudModel::listRows($table, $pk, 300);
    $tables = AdminCrudModel::allowedTables();

    $this->render('admincrud/index', compact('table','pk','columns','rows','tables'));
  }

  public function create(): void {
    $this->requireAdmin();
    $table = $this->tableOrDie();

    $pk = AdminCrudModel::primaryKey($table);
    if (!$pk) { http_response_code(500); exit('La tabla no tiene PK definida.'); }

    $columns = AdminCrudModel::columns($table);
    $fks = AdminCrudModel::foreignKeys($table);
    $tables = AdminCrudModel::allowedTables();

    $error = '';
    $values = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      try {
        $data = $this->collectData($columns, $pk, $fks, false);
        AdminCrudModel::insertRow($table, $data);
        $this->redirect("index.php?c=admincrud&a=index&t={$table}");
      } catch (Exception $e) {
        $error = $e->getMessage();
        $values = $_POST;
      }
    }

    $this->render('admincrud/form', [
      'mode' => 'create',
      'table' => $table,
      'pk' => $pk,
      'columns' => $columns,
      'fks' => $fks,
      'tables' => $tables,
      'error' => $error,
      'values' => $values
    ]);
  }

  public function edit(): void {
    $this->requireAdmin();
    $table = $this->tableOrDie();

    $pk = AdminCrudModel::primaryKey($table);
    if (!$pk) { http_response_code(500); exit('La tabla no tiene PK definida.'); }

    $id = $_GET['id'] ?? null;
    if ($id === null || $id === '') { http_response_code(400); exit('Falta id'); }

    $columns = AdminCrudModel::columns($table);
    $fks = AdminCrudModel::foreignKeys($table);
    $tables = AdminCrudModel::allowedTables();

    $row = AdminCrudModel::findRow($table, $pk, $id);
    if (!$row) { http_response_code(404); exit('Registro no encontrado'); }

    $error = '';
    $values = $row;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      try {
        $data = $this->collectData($columns, $pk, $fks, true);
        AdminCrudModel::updateRow($table, $pk, $id, $data);
        $this->redirect("index.php?c=admincrud&a=index&t={$table}");
      } catch (Exception $e) {
        $error = $e->getMessage();
        // mantener lo digitado
        foreach ($_POST as $k=>$v) $values[$k]=$v;
      }
    }

    $this->render('admincrud/form', compact('table','pk','columns','fks','tables','error','values') + ['mode'=>'edit']);
  }

  public function delete(): void {
    $this->requireAdmin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();

    $table = $this->tableOrDie();
    $pk = AdminCrudModel::primaryKey($table);
    if (!$pk) { http_response_code(500); exit('La tabla no tiene PK definida.'); }

    $id = $_GET['id'] ?? null;
    if ($id === null || $id === '') { http_response_code(400); exit('Falta id'); }

    // Evitar borrar el usuario logueado desde este módulo (cuando la tabla es usuarios)
    if ($table === 'usuarios') {
      $me = Auth::user();
      if ($me && (string)$me['id'] === (string)$id) {
        http_response_code(400);
        exit('No puedes eliminar tu propio usuario.');
      }
    }

    AdminCrudModel::deleteRow($table, $pk, $id);
    $this->redirect("index.php?c=admincrud&a=index&t={$table}");
  }

  private function collectData(array $columns, string $pk, array $fks, bool $isEdit): array {
    $data = [];
    foreach ($columns as $col) {
      $name = $col['COLUMN_NAME'];
      $isPk = ($name === $pk);
      $extra = (string)($col['EXTRA'] ?? '');

      // saltar PK auto_increment
      if (!$isEdit && $isPk && str_contains($extra, 'auto_increment')) continue;
      if ($isEdit && $isPk) continue;

      // leer valor
      $val = $_POST[$name] ?? null;

      // Normalizaciones
      $isNullable = (($col['IS_NULLABLE'] ?? 'NO') === 'YES');
      if ($val === '') $val = null;

      // si no nullable y null -> error
      if (!$isNullable && $val === null) {
        // permitir si hay default en DB (no podemos saber fácil), pero normalmente es requerido
        // Para UX mínima: solo avisar para campos sin null y sin autoincrement
        throw new Exception("El campo '{$name}' es obligatorio.");
      }

      // Sanitizar tipos básicos
      $type = (string)($col['DATA_TYPE'] ?? '');
      if ($val !== null) {
        if (in_array($type, ['int','tinyint','smallint','mediumint','bigint'], true)) $val = (int)$val;
        if (in_array($type, ['decimal','float','double'], true)) $val = (float)$val;
      }

      // Si es password_hash en tabla usuarios: hashear si viene en claro
      if ($name === 'password_hash' && $val !== null) {
        // Si parece hash bcrypt/argon, respetar; si no, hashear.
        $s = (string)$val;
        $isHash = str_starts_with($s,'$2y$') || str_starts_with($s,'$2a$') || str_starts_with($s,'$argon2');
        if (!$isHash) $val = password_hash($s, PASSWORD_DEFAULT);
      }

      $data[$name] = $val;
    }
    return $data;
  }
}
