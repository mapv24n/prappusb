<?php
class Csrf {
  public static function start(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
  }

  public static function token(): string {
    self::start();
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
  }

  public static function check(): void {
    self::start();
    $sent = $_POST['_csrf'] ?? '';
    if (!$sent || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $sent)) {
      http_response_code(419);
      exit('CSRF inválido. Recarga la página e intenta de nuevo.');
    }
  }
}
