<?php
require_once __DIR__ . '/Database.php';

class Auth {
  public static function start(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
  }

  public static function user(): ?array {
    self::start();
    return $_SESSION['auth'] ?? null;
  }

  public static function check(): bool {
    return self::user() !== null;
  }

  public static function role(): ?string {
    $u = self::user();
    return $u['rol'] ?? null;
  }

  public static function logout(): void {
    self::start();
    unset($_SESSION['auth']);
  }

  public static function login(string $email, string $password): array {
    $pdo = Database::pdo();

        // Toda la autenticación y el rol salen de `usuarios`.
    // En algunos dumps antiguos la columna `cedula` puede no existir.
    try {
      $st = $pdo->prepare("SELECT id, nombre, email, rol, activo, password_hash, cedula FROM usuarios WHERE email = ? LIMIT 1");
      $st->execute([$email]);
      $u = $st->fetch();
    } catch (PDOException $e) {
      if (str_contains($e->getMessage(), 'Unknown column') && str_contains($e->getMessage(), 'cedula')) {
        $st = $pdo->prepare("SELECT id, nombre, email, rol, activo, password_hash FROM usuarios WHERE email = ? LIMIT 1");
        $st->execute([$email]);
        $u = $st->fetch();
        if (is_array($u)) {
          $u['cedula'] = null;
        }
      } else {
        throw $e;
      }
    }

    if (!$u || (int)$u['activo'] !== 1) return ['ok'=>false,'error'=>'Credenciales inválidas'];

    $stored = (string)$u['password_hash'];

    $isHash = str_starts_with($stored,'$2y$') || str_starts_with($stored,'$2a$') || str_starts_with($stored,'$argon2');
    if ($isHash) {
      if (!password_verify($password, $stored)) return ['ok'=>false,'error'=>'Credenciales inválidas'];

      if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $up = $pdo->prepare("UPDATE usuarios SET password_hash=? WHERE id=?");
        $up->execute([$newHash, $u['id']]);
      }
    } else {
      // legado texto plano (opcional)
      if (!hash_equals($stored, $password)) return ['ok'=>false,'error'=>'Credenciales inválidas'];
      $newHash = password_hash($password, PASSWORD_DEFAULT);
      $up = $pdo->prepare("UPDATE usuarios SET password_hash=? WHERE id=?");
      $up->execute([$newHash, $u['id']]);
    }

    self::start();
    $_SESSION['auth'] = [
      'id' => (int)$u['id'],
      'nombre' => $u['nombre'],
      'email' => $u['email'],
      'rol' => $u['rol'],
      // clave para relacionar con estudiante / tutor_* (por cédula)
      'cedula' => isset($u['cedula']) ? (int)$u['cedula'] : null,
      // compatibilidad con código antiguo
      'cedula_persona' => isset($u['cedula']) ? (int)$u['cedula'] : null,
    ];
    return ['ok'=>true];
  }
}
