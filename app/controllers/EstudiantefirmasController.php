<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

require_once __DIR__ . '/../models/UsuarioPerfilModel.php';
require_once __DIR__ . '/../models/EncuentroModel.php';

class EstudiantefirmasController extends Controller {

  private function requireEstudiante(): void {
    if (Auth::role() !== 'estudiante') {
      http_response_code(403);
      exit('Acceso restringido (Estudiante)');
    }
  }

  private function estudianteCedulaOrDie(): int {
    $u = Auth::user();
    $perfil = UsuarioPerfilModel::getPerfil((int)$u['id']);
    if (!$perfil || ($perfil['tipo'] ?? '') !== 'estudiante') {
      http_response_code(400);
      exit('Tu usuario no está vinculado a un perfil de Estudiante (usuario_perfil).');
    }
    return (int)$perfil['cedula'];
  }

  public function index(): void {
    $this->requireEstudiante();
    $cedulaEst = $this->estudianteCedulaOrDie();
    $pendientes = EncuentroModel::pendingForStudent($cedulaEst);
    $this->render('estudiantefirmas/index', compact('pendientes'));
  }

  public function firmar(): void {
    $this->requireEstudiante();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();

    $cedulaEst = $this->estudianteCedulaOrDie();
    $usuario = Auth::user();

    $encId = (int)($_GET['id'] ?? 0);
    if ($encId <= 0) { http_response_code(400); exit('Falta id'); }

    // Validar que el encuentro pertenece al estudiante (pendiente)
    $pend = EncuentroModel::pendingForStudent($cedulaEst);
    $ids = array_map(fn($r)=>(int)$r['id'], $pend);
    if (!in_array($encId, $ids, true)) {
      http_response_code(403);
      exit('No puedes firmar este encuentro.');
    }

    EncuentroModel::signByStudent($encId, (int)$usuario['id']);
    header('Location: index.php?c=estudiantefirmas&a=index');
  }
}
