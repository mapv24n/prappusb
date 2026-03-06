<h4 class="mb-3">Pendientes por revisar • Tutor Académico</h4>

<div class="d-flex gap-2 mb-3">
  <a class="btn btn-outline-secondary" href="index.php?c=dashboard&a=tutorAcademico">Volver al dashboard</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="text-muted small mb-2">Registros ya avalados por el Tutor Empresarial que requieren tu revisión y firma (fecha de revisión incluida en el formato).</div>

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Empresa</th>
            <th>Periodo</th>
            <th>Firmado TE en</th>
            <th class="text-end">Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($pendientes)): ?>
          <tr><td colspan="6" class="text-muted">No hay pendientes.</td></tr>
        <?php else: foreach ($pendientes as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= htmlspecialchars($r['estudiante_nombre'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['empresa_nombre'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['periodo_nombre'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['firmado_empresarial_en'] ?? '') ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-unisimon" href="index.php?c=asistencia&a=academicoVer&id=<?= (int)$r['id'] ?>">Revisar y firmar</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
