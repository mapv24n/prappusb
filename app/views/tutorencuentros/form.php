<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<?php
$isEdit = ($mode ?? 'create') === 'edit';
$title = $isEdit ? 'Editar encuentro' : 'Nuevo encuentro';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0"><?= htmlspecialchars($title) ?></h4>
    <div class="text-muted small">
      Formato: Fecha, Hora inicio/fin, Actividades, Conclusiones/compromiso, Nota y firma del estudiante (validación).
    </div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=tutorencuentros&a=practica&id=<?= urlencode((string)$practica['id']) ?>">Volver</a>
  </div>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Semana</label>
          <select class="form-select" name="semana_id" required>
            <?php foreach($semanas as $s): ?>
              <option value="<?= htmlspecialchars((string)$s['id']) ?>"
                <?= ((string)($values['semana_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['numero_semana']) ?> (<?= htmlspecialchars($s['fecha_inicio']) ?> → <?= htmlspecialchars($s['fecha_fin']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Número de encuentro</label>
          <select class="form-select" name="numero_encuentro" required>
            <?php for($i=1;$i<=3;$i++): ?>
              <option value="<?= $i ?>" <?= ((int)($values['numero_encuentro'] ?? 1) === $i) ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Fecha</label>
          <input class="form-control" type="date" name="fecha" value="<?= htmlspecialchars((string)($values['fecha'] ?? '')) ?>">
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Hora inicio</label>
          <input class="form-control" type="time" name="hora_inicio" value="<?= htmlspecialchars((string)($values['hora_inicio'] ?? '')) ?>">
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Hora final</label>
          <input class="form-control" type="time" name="hora_final" value="<?= htmlspecialchars((string)($values['hora_final'] ?? '')) ?>">
        </div>

        <div class="col-12">
          <label class="form-label">Actividades a desarrollar</label>
          <textarea class="form-control" rows="3" name="actividades"><?= htmlspecialchars((string)($values['actividades'] ?? '')) ?></textarea>
        </div>

        <div class="col-12">
          <label class="form-label">Conclusiones y/o compromiso</label>
          <textarea class="form-control" rows="3" name="conclusiones"><?= htmlspecialchars((string)($values['conclusiones'] ?? '')) ?></textarea>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Nota</label>
          <input class="form-control" type="number" step="0.01" name="nota_encuentro" value="<?= htmlspecialchars((string)($values['nota_encuentro'] ?? '')) ?>">
        </div><?php if($isEdit && ((int)($values['firmado_estudiante'] ?? 0) === 1)): ?>
          <div class="col-12">
            <div class="alert alert-success mb-0">
              Este encuentro ya fue <b>firmado</b> por el estudiante el <?= htmlspecialchars((string)($values['firmado_en'] ?? '')) ?>.
            </div>
          </div>
        <?php else: ?>
          <div class="col-12">
            <div class="alert alert-warning mb-0">
              La firma del estudiante se realiza desde su Dashboard (validación del encuentro).
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-unisimon">Guardar</button>
        <a class="btn btn-outline-secondary" href="index.php?c=tutorencuentros&a=practica&id=<?= urlencode((string)$practica['id']) ?>">Cancelar</a>
      </div>
    </form>
  </div>
</div>
