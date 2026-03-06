<?php
  $id = (int)($registro['id'] ?? 0);
  $estado = $registro['estado'] ?? 'borrador';
  $num = (int)($semana['numero_semana'] ?? 0);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Semana <?= $num ?> - Registro de Asistencia #<?= $id ?></h4>
    <div class="text-muted small">Estado: <strong><?= htmlspecialchars($estado) ?></strong></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=asistencia&a=editar&id=<?= $id ?>">Volver al registro</a>
  </div>
</div>

<?php if (!$editable): ?>
  <div class="alert alert-info">Este registro ya fue enviado. La semana es solo de lectura.</div>
<?php endif; ?>

<form method="post" action="index.php?c=asistencia&a=guardarSemana&id=<?= $id ?>&semana=<?= $num ?>">
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Desde</label>
          <input type="date" class="form-control" name="fecha_desde" value="<?= htmlspecialchars($semana['fecha_desde'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Hasta</label>
          <input type="date" class="form-control" name="fecha_hasta" value="<?= htmlspecialchars($semana['fecha_hasta'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-12">
          <label class="form-label">Actividades realizadas en la semana</label>
          <textarea class="form-control" rows="4" name="actividades" <?= $editable ? '' : 'readonly' ?>><?= htmlspecialchars($semana['actividades'] ?? '') ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Horas cumplidas</label>
          <input type="number" step="0.25" min="0" class="form-control" name="horas_cumplidas" value="<?= htmlspecialchars($semana['horas_cumplidas'] ?? '') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="col-md-8 d-flex align-items-end">
          <div>
            <?php if ((int)($semana['aprobado_tutor_empresarial'] ?? 0) === 1): ?>
              <span class="badge bg-success">Aprobado por Tutor Empresarial</span>
            <?php else: ?>
              <span class="badge bg-secondary">Pendiente aprobación Tutor Empresarial</span>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if ($editable): ?>
        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-primary" type="submit">Guardar semana</button>
          <a class="btn btn-outline-secondary" href="index.php?c=asistencia&a=editar&id=<?= $id ?>">Cancelar</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</form>
