<?php
  $id = (int)($registro['id'] ?? 0);
  $estado = $registro['estado'] ?? 'borrador';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Registro de Asistencia (F-SE-63C) #<?= $id ?></h4>
    <div class="text-muted small">Estado: <strong><?= htmlspecialchars($estado) ?></strong></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=asistencia&a=index">Volver</a>
  </div>
</div>

<?php if (!$editable): ?>
  <div class="alert alert-info">Este registro ya fue enviado. Solo es de lectura.</div>
<?php endif; ?>

<form method="post" action="index.php?c=asistencia&a=guardar&id=<?= $id ?>">
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Institución / Empresa</label>
          <input class="form-control" name="institucion_empresa" value="<?= htmlspecialchars($registro['institucion_empresa'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Programa Académico</label>
          <input class="form-control" name="programa_academico" value="<?= htmlspecialchars($registro['programa_academico'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Estudiante en práctica</label>
          <input class="form-control" name="estudiante_en_practica" value="<?= htmlspecialchars($registro['estudiante_en_practica'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Área</label>
          <input class="form-control" name="area" value="<?= htmlspecialchars($registro['area'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="fw-bold mb-2">Semanas</div>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th style="width:120px;">Semana</th>
              <th style="width:140px;">Desde</th>
              <th style="width:140px;">Hasta</th>
              <th>Actividades realizadas en la semana</th>
              <th style="width:160px;">Horas cumplidas</th>
              <th style="width:140px;">Aprobación TE</th><th style="width:140px;">Acción</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($semanas as $s): ?>
  <tr>
    <td><span class="badge bg-secondary"><?= (int)$s['numero_semana'] ?></span></td>
    <td><?= htmlspecialchars($s['fecha_desde'] ?? '') ?></td>
    <td><?= htmlspecialchars($s['fecha_hasta'] ?? '') ?></td>
    <td class="small"><?= nl2br(htmlspecialchars($s['actividades'] ?? '')) ?></td>
    <td><?= htmlspecialchars($s['horas_cumplidas'] ?? '') ?></td>
    <td>
      <?php if ((int)($s['aprobado_tutor_empresarial'] ?? 0) === 1): ?>
        <span class="badge bg-success">Aprobado</span>
      <?php else: ?>
        <span class="badge bg-secondary">Pendiente</span>
      <?php endif; ?>
    </td>
    <td style="width:140px;">
      <a class="btn btn-sm btn-outline-primary"
         href="index.php?c=asistencia&a=editarSemana&id=<?= $id ?>&semana=<?= (int)$s['numero_semana'] ?>">
         Ver / Editar
      </a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>
        </table>
      </div>

      <?php if ($editable): ?>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-unisimon" type="submit">Guardar</button>
        </div>
      <?php else: ?>
        <div class="text-muted small mt-2">Firma TE: <?= (int)($registro['firmado_tutor_empresarial'] ?? 0) ? 'Sí' : 'No' ?> • Firma TA: <?= (int)($registro['firmado_tutor_academico'] ?? 0) ? 'Sí' : 'No' ?></div>
      <?php endif; ?>
    </div>
  </div>
</form>

<?php if ($editable): ?>
  <form method="post" action="index.php?c=asistencia&a=enviar&id=<?= $id ?>" class="mt-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <button class="btn btn-outline-primary" type="submit" onclick="return confirm('¿Enviar para firmas? Luego no podrás editar.');">Enviar para firmas</button>
  </form>
<?php endif; ?>
