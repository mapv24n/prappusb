<?php
require_once __DIR__ . '/../../core/Csrf.php';
$actividadesVal = $registro ? (string)$registro['actividades'] : '';
$horasVal = $registro ? (string)$registro['horas_cumplidas'] : '';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Semana #<?= htmlspecialchars($semana['numero_semana']) ?> · Registro de asistencia</h4>
    <div class="text-muted small"><?= htmlspecialchars($semana['fecha_inicio']) ?> → <?= htmlspecialchars($semana['fecha_fin']) ?></div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=asistenciaestudiante&a=index">Volver</a>
  </div>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

      <div class="mb-3">
        <label class="form-label">Actividades de la semana</label>
        <textarea class="form-control" name="actividades" rows="6" required
                  placeholder="Describe las actividades realizadas durante la semana..."><?= htmlspecialchars($actividadesVal) ?></textarea>
        <div class="form-text">Este texto se usará para generar el formato institucional F-SE-63C.</div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-md-4">
          <label class="form-label">Horas cumplidas</label>
          <input class="form-control" name="horas_cumplidas" inputmode="decimal" required
                 value="<?= htmlspecialchars($horasVal) ?>" placeholder="Ej: 40">
          <div class="form-text">Puedes usar punto o coma (ej: 37.5 o 37,5).</div>
        </div>
        <div class="col-12 col-md-8">
          <label class="form-label">Estado</label>
          <div class="form-control-plaintext">
            <span class="badge text-bg-secondary"><?= htmlspecialchars($registro['estado'] ?? 'borrador') ?></span>
            <span class="text-muted small ms-2">(Se guarda como <code>borrador</code> mientras editas)</span>
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-unisimon">Guardar</button>
        <a class="btn btn-outline-secondary" href="index.php?c=asistenciaestudiante&a=index">Cancelar</a>
      </div>
    </form>
  </div>
</div>
