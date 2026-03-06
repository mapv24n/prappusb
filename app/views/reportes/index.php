<?php
function pretty($s){ $s=str_replace('_',' ',$s); return mb_strtoupper(mb_substr($s,0,1)).mb_substr($s,1); }
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Reportes</h4>
    <?php if(($rol ?? '') === 'lider_practicas'): ?>
      <div class="text-muted small">Visualiza encuentros y registro de asistencia de estudiantes en prácticas activas.</div>
    <?php else: ?>
      <div class="text-muted small">Selecciona una práctica para ver el reporte.</div>
    <?php endif; ?>
  </div>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Estudiante</th>
          <th>Empresa</th>
          <th>Periodo</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($practicas as $p): ?>
          <tr>
            <td><?= htmlspecialchars((string)$p['id']) ?></td>
            <td><?= htmlspecialchars((string)($p['estudiante_nombre'] ?? '')) ?></td>
            <td><?= htmlspecialchars((string)($p['empresa_nombre'] ?? '')) ?></td>
            <td><?= htmlspecialchars((string)($p['periodo_nombre'] ?? '')) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-outline-primary btn-sm"
                 href="index.php?c=reportes&a=encuentros&practica_id=<?= urlencode((string)$p['id']) ?>"
                 target="_blank">Reporte de encuentros</a>
              <a class="btn btn-outline-success btn-sm ms-1"
                 href="index.php?c=reportes&a=asistencia_fse63c&practica_id=<?= urlencode((string)$p['id']) ?>"
                 target="_blank">Registro de asistencia (F-SE-63C)</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($practicas)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No hay prácticas disponibles</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
