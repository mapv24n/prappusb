<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/PracticaModel.php';
require_once __DIR__ . '/../models/SemanaPracticaModel.php';
require_once __DIR__ . '/../models/AsistenciaRegistroModel.php';

class AsistenciaestudianteController extends Controller {

  private function requireRole(array $allowed): void {
    $rol = Auth::role();
    if (!$rol || !in_array($rol, $allowed, true)) {
      http_response_code(403);
      exit('Acceso restringido');
    }
  }

  public function index(): void {
    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

    $this->requireRole(['estudiante']);
    $u = Auth::user();
    $cedula = (int)($u['cedula'] ?? 0);

    $practica = PracticaModel::getForEstudiante($cedula);
    if (!$practica) {
      $this->render('asistencia_estudiante/index', [
        'practica' => null,
        'semanas' => [],
        'registrosBySemana' => [],
      ]);
      return;
    }

    $semanas = SemanaPracticaModel::listByPractica((int)$practica['id']);
    $registros = AsistenciaRegistroModel::listByPractica((int)$practica['id']);

    $registrosBySemana = [];
    foreach ($registros as $r) {
      $sid = (int)$r['semana_id'];
      // si hay duplicados, prioriza el más reciente (id mayor)
      if (!isset($registrosBySemana[$sid]) || (int)$r['id'] > (int)$registrosBySemana[$sid]['id']) {
        $registrosBySemana[$sid] = $r;
      }
    }

    $this->render('asistencia_estudiante/index', [
      'practica' => $practica,
      'semanas' => $semanas,
      'registrosBySemana' => $registrosBySemana,
    ]);
  }

  public function edit(): void {
    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

    $this->requireRole(['estudiante']);
    $u = Auth::user();
    $cedula = (int)($u['cedula'] ?? 0);
    $userId = (int)($u['id'] ?? 0);

    $semanaId = (int)($_GET['semana_id'] ?? 0);
    if ($semanaId <= 0) {
      http_response_code(400);
      exit('Semana inválida');
    }

    $practica = PracticaModel::getForEstudiante($cedula);
    if (!$practica) {
      http_response_code(404);
      exit('No tienes práctica asignada');
    }

    $semanas = SemanaPracticaModel::listByPractica((int)$practica['id']);
    $semana = null;
    foreach ($semanas as $s) {
      if ((int)$s['id'] === $semanaId) { $semana = $s; break; }
    }
    if (!$semana) {
      http_response_code(404);
      exit('Semana no pertenece a tu práctica');
    }

    $registro = AsistenciaRegistroModel::getByPracticaSemana((int)$practica['id'], $semanaId);
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
    die('Token CSRF inválido');
}


      $actividades = trim((string)($_POST['actividades'] ?? ''));
      $horasRaw = str_replace(',', '.', (string)($_POST['horas_cumplidas'] ?? '0'));
      $horas = (float)$horasRaw;

      // Validaciones simples
      if ($actividades === '') {
        $error = 'Por favor escribe las actividades de la semana.';
      } elseif ($horas < 0) {
        $error = 'Las horas cumplidas no pueden ser negativas.';
      } elseif ($horas > 300) {
        $error = 'Revisa el número de horas. Parece demasiado alto.';
      } else {
        AsistenciaRegistroModel::upsertDraft((int)$practica['id'], $semanaId, $actividades, $horas, $userId);
        $this->redirect('index.php?c=asistenciaestudiante&a=index');
      }
    }

    $this->render('asistencia_estudiante/edit', [
      'practica' => $practica,
      'semana' => $semana,
      'registro' => $registro,
      'error' => $error,
    ]);
  }
}
