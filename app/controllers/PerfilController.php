<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../core/Database.php';

class PerfilController extends Controller {

  public function index(): void {
    $this->redirect('index.php?c=perfil&a=cambiarPassword');
  }

  public function cambiarPassword(): void {
    $u = Auth::user();
    if (!$u) {
      $this->redirect('index.php?c=auth&a=login');
    }

    $error = '';
    $ok = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();

      $actual = (string)($_POST['password_actual'] ?? '');
      $nueva = (string)($_POST['password_nueva'] ?? '');
      $confirmacion = (string)($_POST['password_confirmacion'] ?? '');

      if ($actual === '' || $nueva === '' || $confirmacion === '') {
        $error = 'Todos los campos son obligatorios.';
      } elseif (strlen($nueva) < 8) {
        $error = 'La nueva contraseña debe tener al menos 8 caracteres.';
      } elseif ($nueva !== $confirmacion) {
        $error = 'La confirmación de la nueva contraseña no coincide.';
      } else {
        $row = $this->getUserRow((int)$u['id']);
        if (!$row || (int)($row['activo'] ?? 0) !== 1) {
          Auth::logout();
          $this->redirect('index.php?c=auth&a=login');
        }

        $stored = (string)($row['password_hash'] ?? '');
        if (!$this->verifyPassword($actual, $stored)) {
          $error = 'La contraseña actual no es correcta.';
        } elseif ($this->verifyPassword($nueva, $stored)) {
          $error = 'La nueva contraseña debe ser diferente a la actual.';
        } else {
          $hash = password_hash($nueva, PASSWORD_DEFAULT);
          $pdo = Database::pdo();
          $up = $pdo->prepare("UPDATE usuarios SET password_hash=? WHERE id=?");
          $up->execute([$hash, (int)$u['id']]);
          $ok = 'Contraseña actualizada correctamente.';
        }
      }
    }

    $csrf = Csrf::token();
    $this->render('perfil/cambiar_password', compact('error', 'ok', 'csrf'));
  }

  private function getUserRow(int $id): ?array {
    $pdo = Database::pdo();
    $st = $pdo->prepare("SELECT id, password_hash, activo FROM usuarios WHERE id=? LIMIT 1");
    $st->execute([$id]);
    $r = $st->fetch();
    return $r ?: null;
  }

  private function verifyPassword(string $password, string $stored): bool {
    $isHash = str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2');
    if ($isHash) return password_verify($password, $stored);
    return hash_equals($stored, $password);
  }
}
