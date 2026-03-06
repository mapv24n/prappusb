<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

require_once __DIR__ . '/../models/UsuarioPerfilModel.php';
require_once __DIR__ . '/../models/PracticaModel.php';
require_once __DIR__ . '/../models/SemanaPracticaModel.php';
require_once __DIR__ . '/../models/EncuentroModel.php';

class TutorencuentrosController extends Controller {

  private function requireTutor(): void {
    if (Auth::role() !== 'tutor_academico') {
      http_response_code(403);
      exit('Acceso restringido (Tutor Académico)');
    }
  }

  private function tutorCedulaOrDie(): int {
    $u = Auth::user();
    $perfil = UsuarioPerfilModel::getPerfil((int)$u['id']);
    if (!$perfil || ($perfil['tipo'] ?? '') !== 'tutor_academico') {
      http_response_code(400);
      exit('Tu usuario no está vinculado a un perfil de Tutor Académico (usuario_perfil).');
    }
    return (int)$perfil['cedula'];
  }

  public function index(): void {
    $this->requireTutor();
    $cedulaTutor = $this->tutorCedulaOrDie();
    $practicas = PracticaModel::listByTutorAcademicoCedula($cedulaTutor);
    $this->render('tutorencuentros/index', compact('practicas'));
  }

  public function practica(): void {
    $this->requireTutor();
    $cedulaTutor = $this->tutorCedulaOrDie();

    $practicaId = (int)($_GET['id'] ?? 0);
    if ($practicaId <= 0) { http_response_code(400); exit('Falta id'); }

    $practica = PracticaModel::getForTutorAcademico($practicaId, $cedulaTutor);
    if (!$practica) { http_response_code(404); exit('Práctica no encontrada'); }

    $semanas = SemanaPracticaModel::listByPractica($practicaId);
    $encuentros = EncuentroModel::listByPractica($practicaId);

    $this->render('tutorencuentros/practica', compact('practica','semanas','encuentros'));
  }

  public function create(): void {
    $this->requireTutor();
    $cedulaTutor = $this->tutorCedulaOrDie();

    $practicaId = (int)($_GET['practica_id'] ?? 0);
    if ($practicaId <= 0) { http_response_code(400); exit('Falta practica_id'); }

    $practica = PracticaModel::getForTutorAcademico($practicaId, $cedulaTutor);
    if (!$practica) { http_response_code(404); exit('Práctica no encontrada'); }

    $semanas = SemanaPracticaModel::listByPractica($practicaId);
    if (empty($semanas)) {
      http_response_code(400);
      exit('No hay semanas registradas para esta práctica. Cree primero semanas (semana_practica).');
    }

    $error = '';
    $values = [
      'semana_id' => $semanas[0]['id'],
      'numero_encuentro' => 1,
      'fecha' => date('Y-m-d'),
      'hora_inicio' => '',
      'hora_final' => '',
      'actividades' => '',
      'conclusiones' => '',
      'nota_encuentro' => '',];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      try {
        $data = [
          'semana_id' => (int)($_POST['semana_id'] ?? 0),
          'numero_encuentro' => (int)($_POST['numero_encuentro'] ?? 0),
          'fecha' => trim($_POST['fecha'] ?? ''),
          'hora_inicio' => trim($_POST['hora_inicio'] ?? ''),
          'hora_final' => trim($_POST['hora_final'] ?? ''),
          'actividades' => trim($_POST['actividades'] ?? ''),
          'conclusiones' => trim($_POST['conclusiones'] ?? ''),
          'nota_encuentro' => trim($_POST['nota_encuentro'] ?? ''),
        ];

        if ($data['semana_id'] <= 0) throw new Exception('Seleccione la semana.');
        if ($data['numero_encuentro'] < 1 || $data['numero_encuentro'] > 3) throw new Exception('Número de encuentro inválido (1 a 3).');

        EncuentroModel::create($data);
        $this->redirect('index.php?c=tutorencuentros&a=practica&id=' . $practicaId);
      } catch (Exception $e) {
        $error = $e->getMessage();
        $values = array_merge($values, $_POST);
      }
    }

    $this->render('tutorencuentros/form', compact('practica','semanas','error','values') + ['mode'=>'create']);
  }

  public function edit(): void {
    $this->requireTutor();
    $cedulaTutor = $this->tutorCedulaOrDie();

    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }

    $enc = EncuentroModel::find($id);
    if (!$enc) { http_response_code(404); exit('Encuentro no encontrado'); }

    $practicaId = (int)$enc['practica_id'];
    $practica = PracticaModel::getForTutorAcademico($practicaId, $cedulaTutor);
    if (!$practica) { http_response_code(403); exit('No tienes permiso para editar este encuentro'); }

    if ((int)($enc['firmado_estudiante'] ?? 0) === 1) {
      http_response_code(400);
      exit('Este encuentro ya fue validado (firmado) por el estudiante y no se puede modificar.');
    }

    $semanas = SemanaPracticaModel::listByPractica($practicaId);
    $error = '';
    $values = $enc;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::check();
      try {
        $data = [
          'semana_id' => (int)($_POST['semana_id'] ?? 0),
          'numero_encuentro' => (int)($_POST['numero_encuentro'] ?? 0),
          'fecha' => trim($_POST['fecha'] ?? ''),
          'hora_inicio' => trim($_POST['hora_inicio'] ?? ''),
          'hora_final' => trim($_POST['hora_final'] ?? ''),
          'actividades' => trim($_POST['actividades'] ?? ''),
          'conclusiones' => trim($_POST['conclusiones'] ?? ''),
          'nota_encuentro' => trim($_POST['nota_encuentro'] ?? ''),
        ];
        if ($data['semana_id'] <= 0) throw new Exception('Seleccione la semana.');
        if ($data['numero_encuentro'] < 1 || $data['numero_encuentro'] > 3) throw new Exception('Número de encuentro inválido (1 a 3).');

        EncuentroModel::update($id, $data);
        $this->redirect('index.php?c=tutorencuentros&a=practica&id=' . $practicaId);
      } catch (Exception $e) {
        $error = $e->getMessage();
        $values = array_merge($values, $_POST);
      }
    }

    $this->render('tutorencuentros/form', compact('practica','semanas','error','values') + ['mode'=>'edit']);
  }
}
