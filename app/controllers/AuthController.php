<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

class AuthController extends Controller {
  public function login(): void {
    Auth::start();
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      $email = trim($_POST['email'] ?? '');
      $pass  = $_POST['password'] ?? '';
      $res = Auth::login($email, $pass);
      if ($res['ok']) $this->redirect('index.php?c=dashboard&a=redirectByRole');
      $error = $res['error'] ?? 'Error';
    }

    $this->renderPublic('auth/login', compact('error'));
  }

  public function logout(): void {
    Auth::logout();
    $this->redirect('index.php?c=auth&a=login');
  }
}
