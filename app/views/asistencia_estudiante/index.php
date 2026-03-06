<?php
// Variables esperadas: $practica, $semanas, $registrosBySemana
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Registro de asistencia (F-SE-63C)</h4>
    <div class="text-muted small">Registra tus actividades y horas cumplidas semana por semana para tu práctica asignada.</div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=dashboard&a=estudiante">Volver</a>
  </div>
</div>

<?php if(!$practica): ?>
  <div class="alert alert-warning">
    No tienes una práctica asignada actualmente.
  </div>
  <?php return; ?>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-2">
      <div class="col-12 col-md-6">
        <div class="fw-bold">Práctica #<?= htmlspecialchars($practica['id']) ?></div>
        <div class="text-muted small">Periodo: <?= htmlspecialchars($practica['periodo_nombre'] ?? '') ?></div>
      </div>
      <div class="col-12 col-md-6 text-md-end">
        <div class="text-muted small">Empresa: <?= htmlspecialchars($practica['empresa_nombre'] ?? '') ?></div>
        <div class="text-muted small">Estado: <?= htmlspecialchars($practica['estado'] ?? '') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <?php if(empty($semanas)): ?>
      <div class="alert alert-info mb-0">Aún no hay semanas registradas en <code>semana_practica</code> para esta práctica.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Semana</th>
              <th>Fechas</th>
              <th>Horas</th>
              <th>Actividades</th>
              <th>Estado</th>
              <th class="text-end">Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($semanas as $s):
              $sid = (int)$s['id'];
              $r = $registrosBySemana[$sid] ?? null;
              $horas = $r ? (string)$r['horas_cumplidas'] : '';
              $act = $r ? trim((string)$r['actividades']) : '';
              $estado = $r ? (string)$r['estado'] : '—';
              $actPreview = $act === '' ? '—' : (mb_strlen($act) > 60 ? (mb_substr($act,0,60) . '…') : $act);
            ?>
              <tr>
                <td class="fw-bold">#<?= htmlspecialchars($s['numero_semana']) ?></td>
                <td class="text-muted small"><?= htmlspecialchars($s['fecha_inicio']) ?> → <?= htmlspecialchars($s['fecha_fin']) ?></td>
                <td><?= htmlspecialchars($horas === '' ? '—' : $horas) ?></td>
                <td class="text-muted small"><?= htmlspecialchars($actPreview) ?></td>
                <td><span class="badge text-bg-secondary"><?= htmlspecialchars($estado) ?></span></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-unisimon" href="index.php?c=asistenciaestudiante&a=edit&semana_id=<?= $sid ?>">
                    <?= $r ? 'Editar' : 'Registrar' ?>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
