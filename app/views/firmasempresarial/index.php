<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<h4 class="mb-3">Tutor Empresarial • Firmas</h4>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="fw-bold mb-1">Reportes REGISTRO DE ASISTENCIA (F-SE-63C) pendientes por firma</div>
    <div class="text-muted small">Selecciona un reporte para ver el formato y firma para avalar la información registrada.</div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Práctica</th>
          <th>Empresa</th>
          <th>Estudiante</th>
          <th>Semana</th>
          <th>Horas</th>
          <th>Enviado</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach(($pendientes ?? []) as $p): ?>
          <?php
            $est = trim((string)($p['estudiante_nombres'] ?? '') . ' ' . (string)($p['estudiante_apellidos'] ?? ''));
            $sem = (string)($p['numero_semana'] ?? '');
            if ($sem !== '') {
              $sem = 'Semana ' . $sem;
            } else {
              $sem = '—';
            }
            $enviado = (string)($p['enviado_en'] ?? '');
          ?>
          <tr>
            <td><?= htmlspecialchars((string)$p['practica_id']) ?></td>
            <td><?= htmlspecialchars((string)($p['empresa_nombre'] ?? '')) ?></td>
            <td><?= htmlspecialchars($est) ?></td>
            <td>
              <?= htmlspecialchars($sem) ?>
              <?php if(!empty($p['semana_fecha_inicio']) || !empty($p['semana_fecha_fin'])): ?>
                <div class="small text-muted">
                  <?= htmlspecialchars((string)($p['semana_fecha_inicio'] ?? '')) ?> a <?= htmlspecialchars((string)($p['semana_fecha_fin'] ?? '')) ?>
                </div>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars((string)($p['horas_cumplidas'] ?? '')) ?></td>
            <td><?= htmlspecialchars($enviado) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="index.php?c=reportes&a=asistencia_fse63c&practica_id=<?= urlencode((string)$p['practica_id']) ?>&semana_id=<?= urlencode((string)$p['semana_id']) ?>">Ver reporte</a>
              <form class="d-inline" method="post" action="index.php?c=firmasempresarial&a=firmar&id=<?= urlencode((string)$p['id']) ?>"
                    onsubmit="return confirm('¿Confirmas que avalas la información de este reporte?');">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <button class="btn btn-sm btn-unisimon">Firmar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($pendientes)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No tienes reportes pendientes por firmar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
