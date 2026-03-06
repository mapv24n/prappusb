<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<h4 class="mb-3">Estudiante • Firmar encuentros</h4>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="fw-bold mb-1">Firmas pendientes</div>
    <div class="text-muted small">Valida (firma) los encuentros registrados por tu Tutor Académico.</div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Periodo</th>
          <th>Empresa</th>
          <th>Semana</th>
          <th>Encuentro</th>
          <th>Fecha</th>
          <th>Actividad</th>
          <th class="text-end">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($pendientes as $p): ?>
          <tr>
            <td><?= htmlspecialchars((string)$p['periodo_nombre']) ?></td>
            <td><?= htmlspecialchars((string)$p['empresa_nombre']) ?></td>
            <td><?= htmlspecialchars((string)$p['numero_semana']) ?></td>
            <td><?= htmlspecialchars((string)$p['numero_encuentro']) ?></td>
            <td><?= htmlspecialchars((string)($p['fecha'] ?? '')) ?></td>
            <td>
              <?php
                $s = (string)($p['actividades'] ?? '');
                if (strlen($s) > 60) $s = substr($s,0,60) . '…';
                echo htmlspecialchars($s);
              ?>
            </td>
            <td class="text-end">
              <form method="post" action="index.php?c=estudiantefirmas&a=firmar&id=<?= urlencode((string)$p['id']) ?>"
                    onsubmit="return confirm('¿Confirmas que asististe y validas este encuentro?');">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <button class="btn btn-sm btn-unisimon">Firmar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($pendientes)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No tienes encuentros pendientes por firmar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
