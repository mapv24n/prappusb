<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

require_once __DIR__ . '/../models/AsistenciaRegistroModel.php';

class FirmasempresarialController extends Controller {

  private function requireTutorEmpresarial(): void {
    if (Auth::role() !== 'tutor_empresarial') {
      http_response_code(403);
      exit('Acceso restringido (Tutor Empresarial)');
    }
  }

  private function tutorCedulaOrDie(): int {
    $u = Auth::user();
    $cedula = (int)($u['cedula'] ?? 0);
    if ($cedula <= 0) {
      http_response_code(400);
      exit('Tu usuario no tiene cédula asignada en la tabla usuarios.');
    }
    return $cedula;
  }

  public function index(): void {
    $this->requireTutorEmpresarial();
    $cedulaTutor = $this->tutorCedulaOrDie();

    $pendientes = AsistenciaRegistroModel::listPendingForTutorEmpresarial($cedulaTutor);

    $this->render('firmasempresarial/index', compact('pendientes'));
  }

  public function firmar(): void {
    $this->requireTutorEmpresarial();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      http_response_code(405);
      exit('Método no permitido');
    }
    Csrf::check();

    $cedulaTutor = $this->tutorCedulaOrDie();
    $usuario = Auth::user();

    $registroId = (int)($_GET['id'] ?? 0);
    if ($registroId <= 0) {
      http_response_code(400);
      exit('Falta id');
    }

    // Validar que el registro pertenece al tutor empresarial y está pendiente
    $info = AsistenciaRegistroModel::getPendingForTutorEmpresarial($registroId, $cedulaTutor);
    if (!$info) {
      http_response_code(403);
      exit('No puedes firmar este reporte o ya fue firmado.');
    }

    AsistenciaRegistroModel::signByTutorEmpresarial($registroId, (int)$usuario['id']);
    header('Location: index.php?c=firmasempresarial&a=index');
  }
}
