<?php
class Controller {
  protected function render(string $view, array $data = []): void {
    extract($data);
    $cfg = require __DIR__ . '/../config/config.php';
    $appName = $cfg['app']['name'] ?? 'App';
    $primary = $cfg['app']['primary'] ?? '#2E8E51';
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/layout/navbar.php';
    require __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/layout/footer.php';
  }

  protected function renderPublic(string $view, array $data = []): void {
    extract($data);
    $cfg = require __DIR__ . '/../config/config.php';
    $appName = $cfg['app']['name'] ?? 'App';
    $primary = $cfg['app']['primary'] ?? '#2E8E51';
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/layout/footer.php';
  }

  protected function redirect(string $url): void {
    header("Location: $url");
    exit;
  }
}
