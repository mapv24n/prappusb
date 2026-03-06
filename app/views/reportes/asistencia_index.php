<?php
// $practica, $registros
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Reporte • Registro de asistencia (F-SE-63C)</h4>
    <div class="text-muted small">Práctica #<?= htmlspecialchars((string)($practica['id'] ?? '')) ?> • Selecciona un registro para ver el formato.</div>
  </div>
  <div>
    <a class="btn btn-sm btn-outline-secondary" href="index.php?c=reportes&a=index">Volver</a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID Registro</th>
          <th>Estado</th>
          <th>Firmado TE</th>
          <th>Firmado TA</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($registros as $r): ?>
          <tr>
            <td><?= htmlspecialchars((string)$r['id']) ?></td>
            <td><?= htmlspecialchars((string)$r['estado']) ?></td>
            <td><?= htmlspecialchars((string)($r['firmado_empresarial_en'] ?? '')) ?></td>
            <td><?= htmlspecialchars((string)($r['firmado_academico_en'] ?? '')) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-outline-primary btn-sm"
                 href="index.php?c=reportes&a=verAsistencia&id=<?= urlencode((string)$r['id']) ?>"
                 target="_blank">Ver semanas</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($registros)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No hay registros firmados por Tutor Empresarial para esta práctica.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
