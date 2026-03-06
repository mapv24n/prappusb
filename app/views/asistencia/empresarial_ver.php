<?php $id = (int)($registro['id'] ?? 0); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Revisión • Registro de Asistencia #<?= $id ?></h4>
    <div class="text-muted small">Estudiante: <strong><?= htmlspecialchars($registro['estudiante_nombre'] ?? '') ?></strong> • Empresa: <?= htmlspecialchars($registro['empresa_nombre'] ?? '') ?></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=asistencia&a=empresarialPendientes">Volver</a>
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
        <div class="fw-bold"><?= htmlspecialchars($registro['estudiante_en_practica'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Área</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['area'] ?? '') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="fw-bold mb-2">Semanas reportadas</div>
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th style="width:90px;">Semana</th>
            <th style="width:140px;">Desde</th>
            <th style="width:140px;">Hasta</th>
            <th>Actividades</th>
            <th style="width:110px;">Horas</th>
            <th style="width:130px;">Aprobación</th>
            <th style="width:150px;">Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($semanas as $s): ?>
            <?php
              $tieneContenido = !empty($s['fecha_desde']) || !empty($s['fecha_hasta']) || !empty($s['actividades']) || ($s['horas_cumplidas'] !== null && $s['horas_cumplidas'] !== '');
              $aprobado = (int)($s['aprobado_tutor_empresarial'] ?? 0) === 1;
            ?>
            <tr>
              <td><span class="badge bg-secondary"><?= (int)$s['numero_semana'] ?></span></td>
              <td><?= htmlspecialchars($s['fecha_desde'] ?? '') ?></td>
              <td><?= htmlspecialchars($s['fecha_hasta'] ?? '') ?></td>
              <td style="white-space:pre-wrap;"><?= htmlspecialchars($s['actividades'] ?? '') ?></td>
              <td><?= htmlspecialchars($s['horas_cumplidas'] ?? '') ?></td>
              <td>
                <?php if ($aprobado): ?>
                  <span class="badge bg-success">Aprobado</span>
                <?php elseif ($tieneContenido): ?>
                  <span class="badge bg-warning text-dark">Pendiente</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Sin datos</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (!$aprobado && $tieneContenido): ?>
                  <form method="post" action="index.php?c=asistencia&a=empresarialAprobarSemana&id=<?= $id ?>&semana=<?= (int)$s['numero_semana'] ?>" class="m-0">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <button class="btn btn-sm btn-unisimon" type="submit" onclick="return confirm('¿Aprobar la semana <?= (int)$s['numero_semana'] ?>?');">Aprobar</button>
                  </form>
                <?php else: ?>
                  <span class="text-muted small">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ((int)($registro['firmado_tutor_empresarial'] ?? 0) === 1): ?>
      <div class="alert alert-success mb-0">Todas las semanas diligenciadas están aprobadas.</div>
    <?php else: ?>
      <div class="alert alert-info mb-0">Aprueba semana por semana. El registro quedará firmado cuando no haya semanas diligenciadas pendientes.</div>
    <?php endif; ?>
  </div>
</div>
