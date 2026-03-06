<h4 class="mb-3">Dashboard • Líder de prácticas</h4>
<a class="btn btn-sm btn-outline-secondary mb-3" href="index.php?c=perfil&a=cambiarPassword">Cambiar contraseña</a>

<?php
$stats = $stats ?? ['encuentros'=>0,'estudiantes'=>0,'empresas'=>0,'asistencias'=>0];
$chartData = $chartData ?? [
  'asistenciaEstados' => ['labels' => [], 'data' => []],
  'encuentrosFirma' => ['labels' => ['Firmados','Pendientes'], 'data' => [0,0]],
  'empresasTop' => ['labels' => [], 'data' => []],
];
?>

<style>
  .lider-chart-wrap {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
  }
  .lider-chart-wrap-wide {
    height: 260px;
  }
  .lider-chart-wrap canvas {
    width: 100% !important;
    height: 100% !important;
    max-height: 100% !important;
  }
  @media (max-width: 768px) {
    .lider-chart-wrap { height: 190px; }
    .lider-chart-wrap-wide { height: 220px; }
  }
</style>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="fw-bold">Asignaciones</div>
        <div class="text-muted small">Asignar tutores, empresas y estudiantes</div>
        <a class="btn btn-sm btn-unisimon mt-3" href="#">Gestionar</a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="fw-bold">Reportes</div>
        <div class="text-muted small">Encuentros y registro de asistencia de estudiantes con práctica activa.</div>
        <a class="btn btn-sm btn-unisimon mt-3" href="index.php?c=reportes&a=index">Ver reportes</a>
      </div>
    </div>
  </div>
</div>

<div class="d-flex flex-wrap gap-3 mb-1">
  <div style="width: 200px;">
    <div class="card border-0 shadow-sm h-100" style="width: 200px;">
      <div class="card-body">
        <div class="text-muted small">Encuentros activos</div>
        <div class="display-6 fw-bold"><?= number_format((int)$stats['encuentros']) ?></div>
      </div>
    </div>
  </div>
  <div style="width: 200px;">
    <div class="card border-0 shadow-sm h-100" style="width: 200px;">
      <div class="card-body">
        <div class="text-muted small">Estudiantes activos</div>
        <div class="display-6 fw-bold"><?= number_format((int)$stats['estudiantes']) ?></div>
      </div>
    </div>
  </div>
  <div style="width: 200px;">
    <div class="card border-0 shadow-sm h-100" style="width: 200px;">
      <div class="card-body">
        <div class="text-muted small">Empresas activas</div>
        <div class="display-6 fw-bold"><?= number_format((int)$stats['empresas']) ?></div>
      </div>
    </div>
  </div>
  <div style="width: 200px;">
    <div class="card border-0 shadow-sm h-100" style="width: 200px;">
      <div class="card-body">
        <div class="text-muted small">Registros de asistencia</div>
        <div class="display-6 fw-bold"><?= number_format((int)$stats['asistencias']) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1 mb-1">
  <div class="col-12 col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="fw-bold mb-2">Asistencias por estado</div>
        <div class="lider-chart-wrap">
          <canvas id="chartAsistenciaEstados"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="fw-bold mb-2">Firma de encuentros</div>
        <div class="lider-chart-wrap">
          <canvas id="chartEncuentrosFirma"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="fw-bold mb-2">Top empresas con prácticas activas</div>
        <div class="lider-chart-wrap lider-chart-wrap-wide">
          <canvas id="chartEmpresasTop"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
  (function () {
    if (typeof Chart === 'undefined') return;

    const chartData = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const estadosLabels = chartData.asistenciaEstados.labels || [];
    const estadosData = chartData.asistenciaEstados.data || [];
    const firmaLabels = chartData.encuentrosFirma.labels || ['Firmados', 'Pendientes'];
    const firmaData = chartData.encuentrosFirma.data || [0, 0];
    const empresasLabels = chartData.empresasTop.labels || [];
    const empresasData = chartData.empresasTop.data || [];

    new Chart(document.getElementById('chartAsistenciaEstados'), {
      type: 'bar',
      data: {
        labels: estadosLabels,
        datasets: [{
          label: 'Registros',
          data: estadosData,
          backgroundColor: '#2E8E51'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });

    new Chart(document.getElementById('chartEncuentrosFirma'), {
      type: 'doughnut',
      data: {
        labels: firmaLabels,
        datasets: [{
          data: firmaData,
          backgroundColor: ['#198754', '#dc3545']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('chartEmpresasTop'), {
      type: 'bar',
      data: {
        labels: empresasLabels,
        datasets: [{
          label: 'Prácticas activas',
          data: empresasData,
          backgroundColor: '#0d6efd'
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  })();
</script>
