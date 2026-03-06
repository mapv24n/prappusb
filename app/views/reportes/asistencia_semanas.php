<?php
  $id = (int)($registro['id'] ?? 0);
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Reporte • Registro de asistencia (F-SE-63C) #<?= $id ?></h4>
    <div class="text-muted small">Selecciona una semana para ver el formato (reporte semana por semana).</div>
  </div>
  <div>
    <a class="btn btn-sm btn-outline-secondary" href="index.php?c=reportes&a=asistencia&practica_id=<?= urlencode((string)($registro['practica_id'] ?? '')) ?>">Volver</a>
  </div>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="text-muted small">Institución / Empresa</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['institucion_empresa'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Programa Académico</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['programa_academico'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Estudiante en práctica</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['estudiante_en_practica'] ?? ($registro['estudiante_nombre'] ?? '')) ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Área</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['area'] ?? '') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:90px;">Semana</th>
          <th style="width:140px;">Desde</th>
          <th style="width:140px;">Hasta</th>
          <th>Actividades</th>
          <th style="width:110px;">Horas</th>
          <th style="width:130px;">Aprobación TE</th>
          <th class="text-end" style="width:160px;">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($semanas as $s): ?>
          <?php
            $tieneContenido = !empty($s['fecha_desde']) || !empty($s['fecha_hasta']) || !empty($s['actividades']) || ($s['horas_cumplidas'] !== null && $s['horas_cumplidas'] !== '');
          ?>
          <tr>
            <td><span class="badge bg-secondary"><?= (int)$s['numero_semana'] ?></span></td>
            <td><?= htmlspecialchars($s['fecha_desde'] ?? '') ?></td>
            <td><?= htmlspecialchars($s['fecha_hasta'] ?? '') ?></td>
            <td class="small"><?= nl2br(htmlspecialchars($s['actividades'] ?? '')) ?></td>
            <td><?= htmlspecialchars($s['horas_cumplidas'] ?? '') ?></td>
            <td>
              <?php if ((int)($s['aprobado_tutor_empresarial'] ?? 0) === 1): ?>
                <span class="badge bg-success">Aprobado</span>
              <?php elseif ($tieneContenido): ?>
                <span class="badge bg-warning text-dark">Pendiente</span>
              <?php else: ?>
                <span class="badge bg-secondary">Sin datos</span>
              <?php endif; ?>
            </td>
            <td class="text-end text-nowrap">
              <?php if ($tieneContenido): ?>
                <a class="btn btn-outline-primary btn-sm"
                   href="index.php?c=reportes&a=verAsistenciaSemana&id=<?= urlencode((string)$id) ?>&semana=<?= (int)$s['numero_semana'] ?>"
                   target="_blank">Ver semana</a>
              <?php else: ?>
                <span class="text-muted small">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
