<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

require_once __DIR__ . '/../models/UsuarioPerfilModel.php';
require_once __DIR__ . '/../models/PracticaModel.php';
require_once __DIR__ . '/../models/AsistenciaRegistroModel.php';

class AsistenciaController extends Controller {

  private function perfilOrDie(string $tipo): array {
    $u = Auth::user();
    $perfil = UsuarioPerfilModel::getPerfil((int)$u['id']);
    if (!$perfil || ($perfil['tipo'] ?? '') !== $tipo) {
      http_response_code(403);
      exit('Acceso restringido');
    }
    return $perfil;
  }

  /* ===================== ESTUDIANTE ===================== */

  public function index(): void {
    $perfil = $this->perfilOrDie('estudiante');
    $cedulaEst = (int)$perfil['cedula'];
    $registros = AsistenciaRegistroModel::listForEstudiante($cedulaEst);
    $this->render('asistencia/estudiante_index', compact('registros'));
  }

  public function crear(): void {
    $perfil = $this->perfilOrDie('estudiante');
    $cedulaEst = (int)$perfil['cedula'];
    $practicaBase = PracticaModel::getForEstudiante($cedulaEst);
    if (!$practicaBase) { http_response_code(400); exit('No se encontró práctica activa/asociada para este estudiante.'); }

    $practica = PracticaModel::getDetails((int)$practicaBase['id']) ?: $practicaBase;

    // Prefill con datos conocidos
    $header = [
      'institucion_empresa' => ($practica['empresa_nombre'] ?? ''),
      'programa_academico' => ($practica['programa_nombre'] ?? ''),
      'estudiante_en_practica' => ($practica['estudiante_nombre'] ?? ''),
      'area' => ''
    ];

    // crear borrador y abrir edición
    $u = Auth::user();
    $newId = AsistenciaRegistroModel::createDraft((int)$practicaBase['id'], (int)$u['id'], $header);
    // precrear 9 filas como el formato (puede ampliarse)
    $rows = [];
    for ($i=1; $i<=9; $i++) {
      $rows[] = ['numero_semana' => $i, 'fecha_desde' => null, 'fecha_hasta' => null, 'actividades' => null, 'horas_cumplidas' => null];
    }
    AsistenciaRegistroModel::upsertSemanas($newId, $rows);
    $this->redirect('index.php?c=asistencia&a=editar&id=' . $newId);
  }

  private function studentOwnsRegistroOrDie(int $registroId, int $cedulaEst): array {
    $ctx = AsistenciaRegistroModel::findWithContext($registroId);
    if (!$ctx) { http_response_code(404); exit('Registro no existe'); }
    if ((int)($ctx['cedula_estudiante'] ?? 0) !== $cedulaEst) { http_response_code(403); exit('No puedes acceder a este registro.'); }
    return $ctx;
  }

  public function editar(): void {
    // A partir de ahora la edición es semana por semana.
    $perfil = $this->perfilOrDie('estudiante');
    $cedulaEst = (int)$perfil['cedula'];
    $id = (int)($_GET['id'] ?? 0);
    $num = (int)($_GET['semana'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }

    $registro = $this->studentOwnsRegistroOrDie($id, $cedulaEst);
    $semanas = AsistenciaRegistroModel::semanas($id);

    // Si no viene semana, enviamos a la primera semana sin diligenciar (o a la 1).
    if ($num <= 0) {
      $num = 1;
      foreach ($semanas as $s) {
        $act = trim((string)($s['actividades'] ?? ''));
        $hor = trim((string)($s['horas_cumplidas'] ?? ''));
        if ($act === '' || $hor === '') {
          $num = (int)$s['numero_semana'];
          break;
        }
      }
    }

    header('Location: index.php?c=asistencia&a=editarSemana&id=' . $id . '&semana=' . $num);
    exit;
  }

  
public function editarSemana(): void {
  $perfil = $this->perfilOrDie('estudiante');
  $cedulaEst = (int)$perfil['cedula'];
  $id = (int)($_GET['id'] ?? 0);
  $num = (int)($_GET['semana'] ?? 0);
  if ($id <= 0 || $num <= 0) { http_response_code(400); exit('Falta id/semana'); }

  $registro = $this->studentOwnsRegistroOrDie($id, $cedulaEst);
  $editable = (($registro['estado'] ?? '') === 'borrador');
  $semanas = AsistenciaRegistroModel::semanas($id);
  $semana = null;
  foreach ($semanas as $s) {
    if ((int)$s['numero_semana'] === $num) { $semana = $s; break; }
  }
  if(!$semana){ http_response_code(404); exit('Semana no encontrada'); }
  $csrf = Csrf::token();
  $this->render('asistencia/estudiante_semana_form', compact('registro','semana','editable','csrf'));
}

public function guardarSemana(): void {
  $perfil = $this->perfilOrDie('estudiante');
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
  Csrf::check();

  $cedulaEst = (int)$perfil['cedula'];
  $id = (int)($_GET['id'] ?? 0);
  $num = (int)($_GET['semana'] ?? 0);
  if ($id <= 0 || $num <= 0) { http_response_code(400); exit('Falta id/semana'); }

  $registro = $this->studentOwnsRegistroOrDie($id, $cedulaEst);
  if (($registro['estado'] ?? '') !== 'borrador') { http_response_code(400); exit('Este registro ya fue enviado y no se puede editar.'); }

  $row = [[
    'numero_semana' => $num,
    'fecha_desde' => ($_POST['fecha_desde'] ?? '') ?: null,
    'fecha_hasta' => ($_POST['fecha_hasta'] ?? '') ?: null,
    'actividades' => ($_POST['actividades'] ?? '') ?: null,
    'horas_cumplidas' => ($_POST['horas_cumplidas'] ?? '') ?: null,
  ]];

  AsistenciaRegistroModel::upsertSemanas($id, $row);
  $this->redirect('index.php?c=asistencia&a=editar&id=' . $id);
}

public function guardar(): void {
    $perfil = $this->perfilOrDie('estudiante');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();

    $cedulaEst = (int)$perfil['cedula'];
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }
    $registro = $this->studentOwnsRegistroOrDie($id, $cedulaEst);
    if (($registro['estado'] ?? '') !== 'borrador') { http_response_code(400); exit('Este registro ya fue enviado y no se puede editar.'); }

    $header = [
      'institucion_empresa' => trim($_POST['institucion_empresa'] ?? ''),
      'programa_academico' => trim($_POST['programa_academico'] ?? ''),
      'estudiante_en_practica' => trim($_POST['estudiante_en_practica'] ?? ''),
      'area' => trim($_POST['area'] ?? ''),
    ];
    AsistenciaRegistroModel::updateDraft($id, $header);
    // Semanas se diligencian semana por semana (ver editarSemana/guardarSemana)
    $this->redirect('index.php?c=asistencia&a=editar&id=' . $id);
  }

  public function enviar(): void {
    $perfil = $this->perfilOrDie('estudiante');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();
    $cedulaEst = (int)$perfil['cedula'];
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }
    $registro = $this->studentOwnsRegistroOrDie($id, $cedulaEst);
    if (($registro['estado'] ?? '') !== 'borrador') { http_response_code(400); exit('Solo se puede enviar un borrador.'); }
    AsistenciaRegistroModel::submit($id);
    $this->redirect('index.php?c=asistencia&a=editar&id=' . $id);
  }

  /* ===================== TUTOR EMPRESARIAL ===================== */

  public function empresarialPendientes(): void {
    $perfil = $this->perfilOrDie('tutor_empresarial');
    $pendientes = AsistenciaRegistroModel::listPendingEmpresarialByTutor((int)$perfil['cedula']);
    $this->render('asistencia/empresarial_index', compact('pendientes'));
  }

  private function empresarialCanSeeOrDie(int $registroId, int $cedulaTutor): array {
    $ctx = AsistenciaRegistroModel::findWithContext($registroId);
    if (!$ctx) { http_response_code(404); exit('Registro no existe'); }
    if ((int)($ctx['cedula_tutor_empresarial'] ?? 0) !== $cedulaTutor) { http_response_code(403); exit('No puedes acceder a este registro.'); }
    return $ctx;
  }

  public function empresarialVer(): void {
    $perfil = $this->perfilOrDie('tutor_empresarial');
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }
    $registro = $this->empresarialCanSeeOrDie($id, (int)$perfil['cedula']);
    $semanas = AsistenciaRegistroModel::semanas($id);
    $csrf = Csrf::token();
    $this->render('asistencia/empresarial_ver', compact('registro','semanas','csrf'));
  }

  
public function empresarialAprobarSemana(): void {
  $perfil = $this->perfilOrDie('tutor_empresarial');
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
  Csrf::check();

  $id = (int)($_GET['id'] ?? 0);
  $num = (int)($_GET['semana'] ?? 0);
  if ($id <= 0 || $num <= 0) { http_response_code(400); exit('Falta id/semana'); }

  $this->empresarialCanSeeOrDie($id, (int)$perfil['cedula']);
  $u = Auth::user();
  AsistenciaRegistroModel::approveSemanaEmpresarial($id, $num, (int)$u['id']);
  $this->redirect('index.php?c=asistencia&a=empresarialVer&id=' . $id);
}


  /* ===================== TUTOR ACADÉMICO ===================== */

  public function academicoPendientes(): void {
    $perfil = $this->perfilOrDie('tutor_academico');
    $pendientes = AsistenciaRegistroModel::listPendingAcademicoByTutor((int)$perfil['cedula']);
    $this->render('asistencia/academico_index', compact('pendientes'));
  }

  private function academicoCanSeeOrDie(int $registroId, int $cedulaTutor): array {
    $ctx = AsistenciaRegistroModel::findWithContext($registroId);
    if (!$ctx) { http_response_code(404); exit('Registro no existe'); }
    if ((int)($ctx['cedula_tutor_academico'] ?? 0) !== $cedulaTutor) { http_response_code(403); exit('No puedes acceder a este registro.'); }
    return $ctx;
  }

  public function academicoVer(): void {
    $perfil = $this->perfilOrDie('tutor_academico');
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }
    $registro = $this->academicoCanSeeOrDie($id, (int)$perfil['cedula']);
    $semanas = AsistenciaRegistroModel::semanas($id);
    $csrf = Csrf::token();
    $this->render('asistencia/academico_ver', compact('registro','semanas','csrf'));
  }

  public function academicoFirmar(): void {
    $perfil = $this->perfilOrDie('tutor_academico');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
    Csrf::check();
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('Falta id'); }
    $this->academicoCanSeeOrDie($id, (int)$perfil['cedula']);
    $u = Auth::user();
    $fecha = ($_POST['fecha_revision'] ?? '') ?: null;
    AsistenciaRegistroModel::signAcademico($id, (int)$u['id'], $fecha);
    $this->redirect('index.php?c=asistencia&a=academicoPendientes');
  }
}