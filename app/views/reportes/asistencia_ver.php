<?php
// $registro, $semanas
function h($v){ return htmlspecialchars((string)$v); }
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">REGISTRO DE ASISTENCIA</h4>
    <div class="text-muted small">F-SE-63C • Versión 1</div>
  </div>
  <div class="d-print-none">
    <button class="btn btn-sm btn-outline-primary" onclick="window.print()">Imprimir</button>
    <a class="btn btn-sm btn-outline-secondary" href="index.php?c=reportes&a=asistencia&practica_id=<?= urlencode((string)$registro['practica_id']) ?>">Volver</a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="small text-muted">INSTITUCIÓN / EMPRESA:</div>
        <div class="fw-semibold"><?= h($registro['institucion_empresa'] ?: $registro['empresa_nombre'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="small text-muted">PROGRAMA ACADÉMICO:</div>
        <div class="fw-semibold"><?= h($registro['programa_academico'] ?: $registro['programa_nombre'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="small text-muted">ESTUDIANTE EN PRÁCTICA:</div>
        <div class="fw-semibold"><?= h($registro['estudiante_en_practica'] ?: $registro['estudiante_nombre'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="small text-muted">ÁREA:</div>
        <div class="fw-semibold"><?= h($registro['area']) ?></div>
      </div>
    </div>

    <hr>

    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th style="width: 110px;">SEMANA</th>
            <th>ACTIVIDADES REALIZADAS EN LA SEMANA</th>
            <th style="width: 160px;">HORAS CUMPLIDAS EN LA SEMANA</th>
            <th style="width: 190px;">Aprobación del Tutor Empresarial</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($semanas as $s): ?>
            <tr>
              <td>
                <div class="fw-semibold">SEMANA: <?= h($s['numero_semana']) ?></div>
                <div class="small text-muted">Desde: <?= h($s['fecha_desde']) ?></div>
                <div class="small text-muted">Hasta: <?= h($s['fecha_hasta']) ?></div>
              </td>
              <td style="white-space: pre-wrap;"><?= h($s['actividades']) ?></td>
              <td class="text-center fw-semibold"><?= h($s['horas_cumplidas']) ?></td>
              <td class="text-center">
                <?= ((int)($s['aprobado_tutor_empresarial'] ?? 0) === 1) ? 'APROBADO' : '—' ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if(empty($semanas)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Sin semanas registradas.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="row g-3 mt-2">
      <div class="col-md-6">
        <div class="small text-muted">Fecha de Revisión:</div>
        <div class="fw-semibold"><?= h($registro['fecha_revision']) ?></div>
      </div>
      <div class="col-md-6">
        <div class="small text-muted">Revisado por Profesor de Práctica:</div>
        <div class="fw-semibold">
          <?= ((int)($registro['firmado_tutor_academico'] ?? 0) === 1) ? 'FIRMADO' : 'PENDIENTE' ?>
        </div>
      </div>
    </div>

    <div class="row g-3 mt-2">
      <div class="col-md-6">
        <div class="small text-muted">Firma Tutor Empresarial:</div>
        <div class="fw-semibold"><?= ((int)($registro['firmado_tutor_empresarial'] ?? 0)===1) ? 'FIRMADO' : 'PENDIENTE' ?></div>
        <div class="small text-muted"><?= h($registro['firmado_empresarial_en']) ?></div>
      </div>
      <div class="col-md-6">
        <div class="small text-muted">Firma Tutor Académico:</div>
        <div class="fw-semibold"><?= ((int)($registro['firmado_tutor_academico'] ?? 0)===1) ? 'FIRMADO' : 'PENDIENTE' ?></div>
        <div class="small text-muted"><?= h($registro['firmado_academico_en']) ?></div>
      </div>
    </div>

  </div>
</div>
