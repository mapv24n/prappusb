<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/UsuarioPerfilModel.php';
require_once __DIR__ . '/../models/PracticaModel.php';
require_once __DIR__ . '/../models/EncuentroModel.php';

require_once __DIR__ . '/../models/AsistenciaRegistroModel.php';
require_once __DIR__ . '/../models/SemanaPracticaModel.php';
class ReportesController extends Controller {

  public function index(): void {
    $u = Auth::user();
    if(!$u){ $this->redirect('index.php?c=auth&a=login'); }

    $rol = $u['rol'] ?? '';
    $perfil = UsuarioPerfilModel::getPerfil((int)$u['id']);

    $practicas = [];
    $error = '';

    if ($rol === 'admin' || $rol === 'lider_practicas') {
      $practicas = PracticaModel::listAllActive();
    } elseif ($rol === 'tutor_academico') {
      if(!$perfil || ($perfil['tipo'] ?? '') !== 'tutor_academico' || empty($perfil['cedula'])){
        $error = 'Tu usuario no está vinculado a un perfil de Tutor Académico (usuarios.cedula).';
      } else {
        $practicas = PracticaModel::listByTutorAcademicoCedula((int)$perfil['cedula']);
      }
    } elseif ($rol === 'tutor_empresarial') {
      if(!$perfil || ($perfil['tipo'] ?? '') !== 'tutor_empresarial' || empty($perfil['cedula'])){
        $error = 'Tu usuario no está vinculado a un perfil de Tutor Empresarial (usuarios.cedula).';
      } else {
        $practicas = PracticaModel::listByTutorEmpresarialCedula((int)$perfil['cedula']);
      }
    } elseif ($rol === 'estudiante') {
      if(!$perfil || ($perfil['tipo'] ?? '') !== 'estudiante' || empty($perfil['cedula'])){
        $error = 'Tu usuario no está vinculado a un perfil de Estudiante (usuarios.cedula).';
      } else {
        $p = PracticaModel::getForEstudiante((int)$perfil['cedula']);
        if($p) $practicas = [$p];
      }
    } else {
      $error = 'Rol no soportado para reportes.';
    }

    $this->render('reportes/index', compact('practicas','rol','error'));
  }

  public function encuentros(): void {
    $u = Auth::user();
    if(!$u){ $this->redirect('index.php?c=auth&a=login'); }

    $rol = $u['rol'] ?? '';
    $cedulaLogin = (int)($u['cedula'] ?? 0);

    $practicaId = (int)($_GET['practica_id'] ?? 0);
    if($practicaId <= 0){ http_response_code(400); exit('Falta practica_id'); }

    // Traer práctica "cruda" para autorización (sin JOINs)
    $raw = PracticaModel::getRaw($practicaId);
    if(!$raw){ http_response_code(404); exit('Práctica no encontrada'); }

    // Control de acceso por rol
    $ok = false;
    if ($rol === 'admin' || $rol === 'lider_practicas') {
      $ok = true;
    } elseif ($rol === 'tutor_academico') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_tutor_academico'] ?? 0) === $cedulaLogin);
    } elseif ($rol === 'tutor_empresarial') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_tutor_empresarial'] ?? 0) === $cedulaLogin);
    } elseif ($rol === 'estudiante') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_estudiante'] ?? 0) === $cedulaLogin);
    }

    if(!$ok){ http_response_code(403); exit('No autorizado'); }

    // Ya autorizado: cargar detalles (con LEFT JOINs para no fallar si faltan tutores)
    $practica = PracticaModel::getDetails($practicaId);
    if(!$practica){
      // Fallback: si por algún JOIN faltante aún no devuelve detalles, usamos el raw
      $practica = $raw;
    }

    $encuentros = EncuentroModel::listByPractica($practicaId);

    $this->render('reportes/encuentros', compact('practica','encuentros'));
  }

  public function asistencia_fse63c(): void {
    $u = Auth::user();
    if(!$u){ $this->redirect('index.php?c=auth&a=login'); }

    $rol = $u['rol'] ?? '';
    $cedulaLogin = (int)($u['cedula'] ?? 0);

    $practicaId = (int)($_GET['practica_id'] ?? 0);
    if($practicaId <= 0){ http_response_code(400); exit('Falta practica_id'); }

    // Autorización usando la práctica "cruda" (solo tabla practica)
    $raw = PracticaModel::getRaw($practicaId);
    if(!$raw){ http_response_code(404); exit('Práctica no encontrada'); }

    $ok = false;
    if ($rol === 'admin' || $rol === 'lider_practicas') {
      $ok = true;
    } elseif ($rol === 'tutor_academico') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_tutor_academico'] ?? 0) === $cedulaLogin);
    } elseif ($rol === 'tutor_empresarial') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_tutor_empresarial'] ?? 0) === $cedulaLogin);
    } elseif ($rol === 'estudiante') {
      $ok = ($cedulaLogin > 0) && ((int)($raw['cedula_estudiante'] ?? 0) === $cedulaLogin);
    }

    if(!$ok){ http_response_code(403); exit('No autorizado'); }

    // Datos de encabezado para el formato
    $practica = PracticaModel::getDetails($practicaId) ?: $raw;

    // Semanas de la práctica (tabla semana_practica)
    $semanas = SemanaPracticaModel::listByPractica($practicaId);

    // Semana seleccionada por el usuario
    $semanaId = (int)($_GET['semana_id'] ?? 0);
    if($semanaId <= 0 && !empty($semanas)) {
      $semanaId = (int)$semanas[0]['id'];
    }

    $semana = null;
    foreach($semanas as $s){
      if((int)$s['id'] === $semanaId){ $semana = $s; break; }
    }

    // Registro de asistencia (tabla asistencia_registro)
    $registro = null;
    if($semana){
      $registro = AsistenciaRegistroModel::getByPracticaSemana($practicaId, (int)$semana['id']);
    }

    $this->render('reportes/fse63c_asistencia', [
      'practica' => $practica,
      'semanas' => $semanas,
      'semana' => $semana,
      'registro' => $registro,
      'rol' => $rol
    ]);
  }

}
