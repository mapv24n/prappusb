<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Encuentros (Asesorías)</h4>
    <div class="text-muted small">
      Estudiante: <b><?= htmlspecialchars($practica['estudiante_nombre']) ?></b> • Empresa: <b><?= htmlspecialchars($practica['empresa_nombre']) ?></b> • Periodo: <b><?= htmlspecialchars($practica['periodo_nombre']) ?></b>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=tutorencuentros&a=index">Volver</a>
    <a class="btn btn-sm btn-unisimon" href="index.php?c=tutorencuentros&a=create&practica_id=<?= urlencode((string)$practica['id']) ?>">+ Nuevo encuentro</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="fw-bold">Semanas registradas</div>
        <div class="text-muted small">El encuentro se asocia a una semana (semana_practica).</div>
        <ul class="mt-3 mb-0 small">
          <?php foreach($semanas as $s): ?>
            <li>
              <b><?= htmlspecialchars($s['numero_semana']) ?></b>:
              <?= htmlspecialchars($s['fecha_inicio']) ?> → <?= htmlspecialchars($s['fecha_fin']) ?>
            </li>
          <?php endforeach; ?>
          <?php if(empty($semanas)): ?>
            <li class="text-muted">No hay semanas</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Semana</th>
              <th>Encuentro</th>
              <th>Fecha</th>
              <th>Hora</th>
              <th>Nota</th>
              <th>Firma estudiante</th>
              <th class="text-end">Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($encuentros as $e): ?>
              <tr>
                <td><?= htmlspecialchars((string)$e['numero_semana']) ?></td>
                <td><?= htmlspecialchars((string)$e['numero_encuentro']) ?></td>
                <td><?= htmlspecialchars((string)($e['fecha'] ?? '')) ?></td>
                <td>
                  <?= htmlspecialchars((string)($e['hora_inicio'] ?? '')) ?>
                  <?php if(!empty($e['hora_final'])): ?> → <?= htmlspecialchars((string)$e['hora_final']) ?><?php endif; ?>
                </td>
                <td><?= htmlspecialchars((string)($e['nota_encuentro'] ?? '')) ?></td>
                <td>
                  <?php if(((int)$e['firmado_estudiante']) === 1): ?>
                    <span class="badge bg-success">Firmado</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark">Pendiente</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <?php if(((int)$e['firmado_estudiante']) === 1): ?>
                    <button class="btn btn-sm btn-outline-secondary" disabled>Bloqueado</button>
                  <?php else: ?>
                    <a class="btn btn-sm btn-outline-primary"
                       href="index.php?c=tutorencuentros&a=edit&id=<?= urlencode((string)$e['id']) ?>">Editar</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if(empty($encuentros)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Aún no hay encuentros registrados.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
