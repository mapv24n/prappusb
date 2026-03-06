<h4 class="mb-3">Tutor Académico • Encuentros (Asesorías)</h4>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="fw-bold mb-1">Prácticas asignadas</div>
    <div class="text-muted small">Seleccione una práctica para registrar los encuentros según el formato de asistencia.</div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Estudiante</th>
          <th>Empresa</th>
          <th>Periodo</th>
          <th>Estado</th>
          <th class="text-end">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($practicas as $p): ?>
          <tr>
            <td><?= htmlspecialchars((string)$p['id']) ?></td>
            <td><?= htmlspecialchars((string)$p['estudiante_nombre']) ?> (<?= htmlspecialchars((string)$p['cedula_estudiante']) ?>)</td>
            <td><?= htmlspecialchars((string)$p['empresa_nombre']) ?></td>
            <td><?= htmlspecialchars((string)$p['periodo_nombre']) ?></td>
            <td><?= htmlspecialchars((string)$p['estado']) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-unisimon" href="index.php?c=tutorencuentros&a=practica&id=<?= urlencode((string)$p['id']) ?>">Gestionar</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($practicas)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No hay prácticas asignadas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
