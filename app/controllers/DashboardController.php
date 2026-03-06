<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';

class DashboardController extends Controller {

  public function redirectByRole(): void {
    $rol = Auth::role();
    if (!$rol) { header('Location: index.php?c=auth&a=login'); exit; }

    switch ($rol) {
      case 'estudiante':        $this->redirect('index.php?c=dashboard&a=estudiante'); break;
      case 'tutor_academico':   $this->redirect('index.php?c=dashboard&a=tutorAcademico'); break;
      case 'tutor_empresarial': $this->redirect('index.php?c=dashboard&a=tutorEmpresarial'); break;
      case 'lider_practicas':   $this->redirect('index.php?c=dashboard&a=liderPracticas'); break;
      case 'admin':             $this->redirect('index.php?c=dashboard&a=admin'); break;
      default:                  $this->redirect('index.php?c=dashboard&a=estudiante');
    }
  }

  private function requireRole(array $allowed): void {
    $rol = Auth::role();
    if (!$rol || !in_array($rol, $allowed, true)) {
      http_response_code(403);
      exit('Acceso restringido');
    }
  }

  public function estudiante(): void {
    $this->requireRole(['estudiante']);
    $this->render('dashboard/estudiante');
  }

  public function tutorAcademico(): void {
    $this->requireRole(['tutor_academico']);
    $this->render('dashboard/tutor_academico');
  }

  public function tutorEmpresarial(): void {
    $this->requireRole(['tutor_empresarial']);
    $this->render('dashboard/tutor_empresarial');
  }

  public function liderPracticas(): void {
    $this->requireRole(['lider_practicas']);
    $pdo = Database::pdo();

    $stats = [
      'encuentros' => 0,
      'estudiantes' => 0,
      'empresas' => 0,
      'asistencias' => 0,
    ];

    $stats['encuentros'] = (int)$pdo->query("
      SELECT COUNT(*)
      FROM encuentro en
      JOIN semana_practica sp ON sp.id = en.semana_id
      JOIN practica p ON p.id = sp.practica_id
      WHERE en.activo = 1 AND sp.activo = 1 AND p.activo = 1
    ")->fetchColumn();

    $stats['estudiantes'] = (int)$pdo->query("
      SELECT COUNT(DISTINCT p.cedula_estudiante)
      FROM practica p
      JOIN estudiante e ON e.cedula = p.cedula_estudiante
      WHERE p.activo = 1 AND e.activo = 1
    ")->fetchColumn();

    $stats['empresas'] = (int)$pdo->query("
      SELECT COUNT(DISTINCT p.nit_empresa)
      FROM practica p
      JOIN empresa em ON em.nit = p.nit_empresa
      WHERE p.activo = 1 AND em.activo = 1
    ")->fetchColumn();

    $stats['asistencias'] = (int)$pdo->query("
      SELECT COUNT(*)
      FROM asistencia_registro ar
      JOIN practica p ON p.id = ar.practica_id
      WHERE p.activo = 1
    ")->fetchColumn();

    $asistenciaEstadoRows = $pdo->query("
      SELECT ar.estado, COUNT(*) AS total
      FROM asistencia_registro ar
      JOIN practica p ON p.id = ar.practica_id
      WHERE p.activo = 1
      GROUP BY ar.estado
      ORDER BY total DESC
    ")->fetchAll();

    $encuentrosFirma = $pdo->query("
      SELECT
        SUM(CASE WHEN en.firmado_estudiante = 1 THEN 1 ELSE 0 END) AS firmados,
        SUM(CASE WHEN en.firmado_estudiante = 0 THEN 1 ELSE 0 END) AS pendientes
      FROM encuentro en
      JOIN semana_practica sp ON sp.id = en.semana_id
      JOIN practica p ON p.id = sp.practica_id
      WHERE en.activo = 1 AND sp.activo = 1 AND p.activo = 1
    ")->fetch() ?: ['firmados' => 0, 'pendientes' => 0];

    $empresasTopRows = $pdo->query("
      SELECT em.nombre, COUNT(*) AS total
      FROM practica p
      JOIN empresa em ON em.nit = p.nit_empresa
      WHERE p.activo = 1 AND em.activo = 1
      GROUP BY em.nit, em.nombre
      ORDER BY total DESC, em.nombre ASC
      LIMIT 6
    ")->fetchAll();

    $chartData = [
      'asistenciaEstados' => [
        'labels' => array_map(fn($r) => (string)$r['estado'], $asistenciaEstadoRows),
        'data' => array_map(fn($r) => (int)$r['total'], $asistenciaEstadoRows),
      ],
      'encuentrosFirma' => [
        'labels' => ['Firmados', 'Pendientes'],
        'data' => [(int)($encuentrosFirma['firmados'] ?? 0), (int)($encuentrosFirma['pendientes'] ?? 0)],
      ],
      'empresasTop' => [
        'labels' => array_map(fn($r) => (string)$r['nombre'], $empresasTopRows),
        'data' => array_map(fn($r) => (int)$r['total'], $empresasTopRows),
      ],
    ];

    $this->render('dashboard/lider_practicas', compact('stats', 'chartData'));
  }

  public function admin(): void {
    $this->requireRole(['admin']);
    $this->render('dashboard/admin');
  }
}
