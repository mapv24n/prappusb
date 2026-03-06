<?php $id = (int)($registro['id'] ?? 0); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Revisión • Registro de Asistencia #<?= $id ?></h4>
    <div class="text-muted small">Estudiante: <strong><?= htmlspecialchars($registro['estudiante_nombre'] ?? '') ?></strong> • Empresa: <?= htmlspecialchars($registro['empresa_nombre'] ?? '') ?></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=asistencia&a=academicoPendientes">Volver</a>
  </div>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="text-muted small">Institución / Empresa</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['institucion_empresa'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Programa Académico</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['programa_academico'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Estudiante en práctica</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['estudiante_en_practica'] ?? '') ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-muted small">Área</div>
        <div class="fw-bold"><?= htmlspecialchars($registro['area'] ?? '') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="fw-bold mb-2">Semanas reportadas</div>
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Semana</th>
            <th>Desde</th>
            <th>Hasta</th>
            <th>Actividades</th>
            <th>Horas</th>
            <th>TE</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($semanas as $s): ?>
            <tr>
              <td><span class="badge bg-secondary"><?= (int)$s['numero_semana'] ?></span></td>
              <td><?= htmlspecialchars($s['fecha_desde'] ?? '') ?></td>
              <td><?= htmlspecialchars($s['fecha_hasta'] ?? '') ?></td>
              <td style="white-space:pre-wrap;"><?= htmlspecialchars($s['actividades'] ?? '') ?></td>
              <td><?= htmlspecialchars($s['horas_cumplidas'] ?? '') ?></td>
              <td>
                <?php if ((int)($s['aprobado_tutor_empresarial'] ?? 0) === 1): ?>
                  <span class="badge bg-success">Aprobado</span>
                <?php else: ?>
                  <span class="badge bg-secondary">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ((int)($registro['firmado_tutor_academico'] ?? 0) === 1): ?>
      <div class="alert alert-success mb-0">Ya firmaste este registro. Fecha de revisión: <?= htmlspecialchars($registro['fecha_revision'] ?? '') ?></div>
    <?php else: ?>
      <form method="post" action="index.php?c=asistencia&a=academicoFirmar&id=<?= $id ?>" class="mt-3">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

        <div class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label">Fecha de revisión</label>
            <input type="date" class="form-control" name="fecha_revision" required>
          </div>
          <div class="col-md-8">
            <button class="btn btn-unisimon" type="submit" onclick="return confirm('¿Revisar y firmar este registro?');">Revisar y firmar (Tutor Académico)</button>
          </div>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>
