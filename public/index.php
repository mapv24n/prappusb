<?php
require_once __DIR__ . '/../app/core/Auth.php';

Auth::start();

$c = $_GET['c'] ?? null;
$a = $_GET['a'] ?? null;

// Default route
if (!$c) {
  if (Auth::check()) {
    header('Location: index.php?c=dashboard&a=redirectByRole');
  } else {
    header('Location: index.php?c=auth&a=login');
  }
  exit;
}

$controllerClass = ucfirst($c) . 'Controller';
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) { http_response_code(404); exit('Controlador no existe'); }
require_once $controllerFile;

$ctrl = new $controllerClass();

// Public route
$public = ($c === 'auth' && $a === 'login');

if (!$public && !Auth::check()) {
  header('Location: index.php?c=auth&a=login');
  exit;
}

if (!$a || !method_exists($ctrl, $a)) { http_response_code(404); exit('Acción no existe'); }

$ctrl->$a();
