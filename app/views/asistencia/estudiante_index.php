<h4 class="mb-3">Registro de Asistencia (F-SE-63C)</h4>

<div class="d-flex gap-2 mb-3">
  <a class="btn btn-unisimon" href="index.php?c=asistencia&a=crear">Nuevo registro</a>
  <a class="btn btn-outline-secondary" href="index.php?c=dashboard&a=estudiante">Volver al dashboard</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="text-muted small mb-2">Diligencia tu formato y luego envíalo para que el Tutor Empresarial lo avale y el Tutor Académico lo firme como revisión.</div>

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Empresa</th>
            <th>Periodo</th>
            <th>Estado</th>
            <th>Creado</th>
            <th class="text-end">Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($registros)): ?>
          <tr><td colspan="6" class="text-muted">Aún no tienes registros.</td></tr>
        <?php else: foreach ($registros as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= htmlspecialchars($r['empresa_nombre'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['periodo_nombre'] ?? '') ?></td>
            <td>
              <?php
                $estado = $r['estado'] ?? 'borrador';
                $badge = 'secondary';
                if ($estado === 'borrador') $badge = 'warning';
                if ($estado === 'enviado') $badge = 'info';
                if ($estado === 'firmado_empresarial') $badge = 'primary';
                if ($estado === 'firmado_completo') $badge = 'success';
              ?>
              <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($estado) ?></span>
            </td>
            <td><?= htmlspecialchars($r['creado_en'] ?? '') ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="index.php?c=asistencia&a=editar&id=<?= (int)$r['id'] ?>">Abrir</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="mt-3 text-muted small">
  Este módulo está basado en el formato institucional <strong>F-SE-63C Registro de asistencia</strong>.
</div>
