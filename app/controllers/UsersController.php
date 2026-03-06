<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Csrf.php';

class UsersController extends Controller {

  private array $roles = ['estudiante','tutor_academico','tutor_empresarial','lider_practicas','admin'];

  private function requireAdmin(): void {
    if (Auth::role() !== 'admin') {
      http_response_code(403);
      exit('Acceso restringido (solo Administrador)');
    }
  }
  private function syncRolTable(
    PDO $pdo,
    string $rol,
    int $cedula,
    string $nombres,
    string $apellidos,
    string $correo,
    ?string $telefono = null,
    ?string $nit = null
  ): void {
    // Inserta (si no existe) el registro del rol correspondiente.
    // Nota: mantenemos compatibilidad con esquemas que tengan más columnas opcionales.
    if ($rol === 'estudiante') {
      // `telefono` es opcional en el esquema.
      $st = $pdo->prepare("
        INSERT INTO estudiante (cedula, nombres, apellidos, telefono, correo)
        VALUES (?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
          nombres = VALUES(nombres),
          apellidos = VALUES(apellidos),
          telefono = VALUES(telefono),
          correo = VALUES(correo)
      ");
      $st->execute([$cedula, $nombres, $apellidos, $telefono, $correo]);
    } elseif ($rol === 'tutor_academico') {
      $st = $pdo->prepare("
        INSERT INTO tutor_academico (cedula, nombres, apellidos, correo, telefono)
        VALUES (?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
          nombres = VALUES(nombres),
          apellidos = VALUES(apellidos),
          correo = VALUES(correo),
          telefono = VALUES(telefono)
      ");
      $st->execute([$cedula, $nombres, $apellidos, $correo, $telefono]);
    } elseif ($rol === 'tutor_empresarial') {
      // OJO: en el esquema, `nit` es NOT NULL.
      if ($nit === null || trim($nit) === '') {
        throw new PDOException('Falta NIT para Tutor Empresarial');
      }
      $st = $pdo->prepare("
        INSERT INTO tutor_empresarial (cedula, nit, nombres, apellidos, correo, telefono)
        VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
          nit = VALUES(nit),
          nombres = VALUES(nombres),
          apellidos = VALUES(apellidos),
          correo = VALUES(correo),
          telefono = VALUES(telefono)
      ");
      $st->execute([$cedula, $nit, $nombres, $apellidos, $correo, $telefono]);
    }
    // Para admin/lider_practicas no se inserta en tablas de rol.
  }

public function index(): void {
    $this->requireAdmin();
    $q = trim($_GET['q'] ?? '');
    $rol = trim($_GET['rol'] ?? '');
    $act = trim($_GET['activo'] ?? '');

    $where = [];
    $params = [];

    if ($q !== '') {
      $where[] = "(nombre LIKE ? OR email LIKE ?)";
      $params[] = "%$q%";
      $params[] = "%$q%";
    }
    if ($rol !== '' && in_array($rol, $this->roles, true)) {
      $where[] = "rol = ?";
      $params[] = $rol;
    }
    if ($act !== '' && in_array($act, ['0','1'], true)) {
      $where[] = "activo = ?";
      $params[] = (int)$act;
    }

    $sql = "SELECT id, nombre, email, rol, activo, creado_en
            FROM usuarios";
    if ($where) $sql .= " WHERE " . implode(" AND ", $where);
    $sql .= " ORDER BY id DESC LIMIT 500";

    $st = Database::pdo()->prepare($sql);
    $st->execute($params);
    $users = $st->fetchAll();

    $roles = $this->roles;
    $this->render('users/index', compact('users','roles','q','rol','act'));
  }

  public function create(): void {
    $this->requireAdmin();
    $roles = $this->roles;
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      $cedula = (int)trim($_POST['cedula'] ?? '');
      $nombres = trim($_POST['nombres'] ?? '');
      $apellidos = trim($_POST['apellidos'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $rol = trim($_POST['rol'] ?? '');
      $password = $_POST['password'] ?? '';
      $telefono = trim($_POST['telefono'] ?? '');
      $nit = trim($_POST['nit'] ?? '');
      $activo = isset($_POST['activo']) ? 1 : 0;

      $nombre = trim($nombres . ' ' . $apellidos);

      if ($cedula <= 0 || $nombres === '' || $apellidos === '' || $email === '' || $password === '' || !in_array($rol, $roles, true)) {
        $error = 'Completa todos los campos obligatorios.';
      } elseif ($rol === 'tutor_empresarial' && $nit === '') {
        $error = 'Para Tutor Empresarial debes indicar el NIT de la empresa.';
      } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo inválido.';
      } else {
        try {
          $hash = password_hash($password, PASSWORD_DEFAULT);
          $pdo = Database::pdo();
          $pdo->beginTransaction();
          // 1) Guardar primero en la tabla del rol (estudiante / tutor_*)
          $this->syncRolTable($pdo, $rol, $cedula, $nombres, $apellidos, $email, $telefono, $nit);

          // 2) Crear usuario
          $st = $pdo->prepare("INSERT INTO usuarios(nombre,email,cedula,password_hash,rol,activo) VALUES(?,?,?,?,?,?)");
          $st->execute([$nombre,$email,$cedula,$hash,$rol,$activo]);
          $userId = (int)$pdo->lastInsertId();


          $pdo->commit();
          $this->redirect('index.php?c=users&a=index');
        } catch (PDOException $e) {
          if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) { $pdo->rollBack(); }
          $msg = $e->getMessage();
          if (str_contains($msg, 'Duplicate') || str_contains($msg, 'UNIQUE')) {
            $error = 'Ya existe un usuario con ese correo.';
          } elseif (str_contains($msg, 'foreign key constraint fails') || str_contains($msg, 'Integrity constraint violation')) {
            $error = 'Error de integridad (FK). Revisa las llaves foráneas en la base de datos y que la cédula exista en la tabla del rol correspondiente. Detalle: ' . $msg;
          } elseif (str_contains($msg, 'Unknown column')) {
            $error = 'Error de columnas en la BD (revisa que importaste la base de datos correcta). Detalle: ' . $msg;
          } elseif (str_contains($msg, 'Falta NIT')) {
            $error = 'Para Tutor Empresarial debes indicar el NIT de la empresa.';
          } else {
            $error = 'Error al guardar. Detalle: ' . $msg;
          }
        }
      }
    }

    $this->render('users/form', [
      'mode' => 'create',
      'roles' => $roles,
      'error' => $error,
      'user' => ['cedula'=>'','nombres'=>'','apellidos'=>'','telefono'=>'','nit'=>'','email'=>'','rol'=>'estudiante','activo'=>1],
    ]);
  }

  public function edit(): void {
    $this->requireAdmin();
    $roles = $this->roles;
    $error = '';

    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }

    $st = Database::pdo()->prepare("SELECT u.id,u.nombre,u.email,u.rol,u.activo,u.cedula
         FROM usuarios u
         WHERE u.id=? LIMIT 1");
    $st->execute([$id]);
    $user = $st->fetch();
    if (!$user) { http_response_code(404); exit('Usuario no encontrado'); }

    // Prefill de nombres/apellidos/telefono desde tabla del rol (si existe)
    $user['nombres'] = '';
    $user['apellidos'] = '';
    $user['telefono'] = '';
    $user['nit'] = '';
    try {
      $ced = isset($user['cedula']) ? (int)$user['cedula'] : 0;
      if ($ced > 0) {
        if (($user['rol'] ?? '') === 'estudiante') {
          $stp = Database::pdo()->prepare("SELECT nombres, apellidos, telefono FROM estudiante WHERE cedula=? LIMIT 1");
          $stp->execute([$ced]);
          $p = $stp->fetch();
        } elseif (($user['rol'] ?? '') === 'tutor_academico') {
          $stp = Database::pdo()->prepare("SELECT nombres, apellidos, telefono FROM tutor_academico WHERE cedula=? LIMIT 1");
          $stp->execute([$ced]);
          $p = $stp->fetch();
        } elseif (($user['rol'] ?? '') === 'tutor_empresarial') {
          $stp = Database::pdo()->prepare("SELECT nit, nombres, apellidos, telefono FROM tutor_empresarial WHERE cedula=? LIMIT 1");
          $stp->execute([$ced]);
          $p = $stp->fetch();
        } else {
          $p = null;
        }

        if (!empty($p)) {
          $user['nombres'] = $p['nombres'] ?? '';
          $user['apellidos'] = $p['apellidos'] ?? '';
          $user['telefono'] = $p['telefono'] ?? '';
          $user['nit'] = $p['nit'] ?? '';
        }
      }
    } catch (Throwable $e) {
      // no bloquear edición por falta de columnas opcionales
    }

    // Fallback: si no hay datos en tablas de rol, intenta separar u.nombre
    if ($user['nombres'] === '' && !empty($user['nombre'])) {
      $parts = preg_split('/\s+/', trim($user['nombre']));
      $user['nombres'] = $parts[0] ?? '';
      $user['apellidos'] = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      $cedula = (int)trim($_POST['cedula'] ?? '');
      $nombres = trim($_POST['nombres'] ?? '');
      $apellidos = trim($_POST['apellidos'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $rol = trim($_POST['rol'] ?? '');
      $password = $_POST['password'] ?? ''; // opcional
      $telefono = trim($_POST['telefono'] ?? '');
      $nit = trim($_POST['nit'] ?? '');
      $activo = isset($_POST['activo']) ? 1 : 0;

      $nombre = trim($nombres . ' ' . $apellidos);

      if ($cedula <= 0 || $nombres === '' || $apellidos === '' || $email === '' || !in_array($rol, $roles, true)) {
        $error = 'Completa los campos obligatorios.';
      } elseif ($rol === 'tutor_empresarial' && $nit === '') {
        $error = 'Para Tutor Empresarial debes indicar el NIT de la empresa.';
      } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo inválido.';
      } else {
        try {
          $pdo = Database::pdo();          $pdo->beginTransaction();
            // 1) Guardar primero en la tabla del rol (si aplica)
            $this->syncRolTable($pdo, $rol, $cedula, $nombres, $apellidos, $email, $telefono, $nit);

            // 2) Actualizar usuario
            if ($password !== '') {
              $hash = password_hash($password, PASSWORD_DEFAULT);
              $up = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, cedula=?, rol=?, activo=?, password_hash=? WHERE id=?");
              $up->execute([$nombre,$email,$cedula,$rol,$activo,$hash,$id]);
            } else {
              $up = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, cedula=?, rol=?, activo=? WHERE id=?");
              $up->execute([$nombre,$email,$cedula,$rol,$activo,$id]);
            }

            $pdo->commit();
          $this->redirect('index.php?c=users&a=index');
        } catch (PDOException $e) {
          if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) { $pdo->rollBack(); }
          $msg = $e->getMessage();
          if (str_contains($msg, 'Duplicate') || str_contains($msg, 'UNIQUE')) {
            $error = 'Ya existe un usuario con ese correo.';
          } elseif (str_contains($msg, 'Falta NIT')) {
            $error = 'Para Tutor Empresarial debes indicar el NIT de la empresa.';
          } else {
            $error = 'Error al actualizar. Detalle: ' . $msg;
          }
        }
      }
    }

    $this->render('users/form', compact('user','roles','error') + ['mode'=>'edit']);
  }

  public function toggleActive(): void {
    $this->requireAdmin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();

    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }

    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT activo FROM usuarios WHERE id=? LIMIT 1");
    $st->execute([$id]);
    $u = $st->fetch();
    if (!$u) { http_response_code(404); exit('Usuario no encontrado'); }

    $new = ((int)$u['activo'] === 1) ? 0 : 1;
    $up = $pdo->prepare("UPDATE usuarios SET activo=? WHERE id=?");
    $up->execute([$new,$id]);

    $this->redirect('index.php?c=users&a=index');
  }

  public function delete(): void {
    $this->requireAdmin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();

    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }

    // Evitar auto-borrado del admin logueado
    $me = Auth::user();
    if ($me && (int)$me['id'] === $id) {
      http_response_code(400);
      exit('No puedes eliminar tu propio usuario.');
    }

    $pdo = Database::pdo();
    $pdo->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);

    $this->redirect('index.php?c=users&a=index');
  }
}
