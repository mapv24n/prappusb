<?php
  $id = (int)($registro['id'] ?? 0);
  $num = (int)($semana['numero_semana'] ?? 0);
?>
<style>
  @media print { .no-print { display:none !important; } }
  .fse-title { font-weight:700; font-size:18px; }
  .fse-meta { font-size:12px; color:#666; }
  .fse-box { border:1px solid #ddd; padding:10px; border-radius:8px; margin-bottom:10px; }
  .fse-table td, .fse-table th { border:1px solid #999; padding:6px; font-size:12px; vertical-align:top; }
  .fse-table { border-collapse:collapse; width:100%; }
</style>

<div class="no-print d-flex justify-content-between align-items-center mb-3">
  <div>
    <div class="fse-title">Registro de asistencia (F-SE-63C) • Semana <?= $num ?></div>
    <div class="fse-meta">Registro #<?= $id ?> • Práctica #<?= htmlspecialchars((string)($registro['practica_id'] ?? '')) ?></div>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">Imprimir</button>
    <a class="btn btn-sm btn-outline-secondary" href="javascript:window.close();">Cerrar</a>
  </div>
</div>

<div class="fse-box">
  <div><strong>INSTITUCIÓN / EMPRESA:</strong> <?= htmlspecialchars($registro['institucion_empresa'] ?? '') ?></div>
  <div><strong>PROGRAMA ACADÉMICO:</strong> <?= htmlspecialchars($registro['programa_academico'] ?? '') ?></div>
  <div><strong>ESTUDIANTE EN PRÁCTICA:</strong> <?= htmlspecialchars($registro['estudiante_en_practica'] ?? ($registro['estudiante_nombre'] ?? '')) ?></div>
  <div><strong>ÁREA:</strong> <?= htmlspecialchars($registro['area'] ?? '') ?></div>
</div>

<table class="fse-table">
  <thead>
    <tr>
      <th style="width:90px;">SEMANA</th>
      <th style="width:130px;">DESDE</th>
      <th style="width:130px;">HASTA</th>
      <th>ACTIVIDADES REALIZADAS EN LA SEMANA</th>
      <th style="width:120px;">HORAS CUMPLIDAS</th>
      <th style="width:160px;">APROBACIÓN TUTOR EMPRESARIAL</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="text-align:center;"><strong><?= $num ?></strong></td>
      <td><?= htmlspecialchars($semana['fecha_desde'] ?? '') ?></td>
      <td><?= htmlspecialchars($semana['fecha_hasta'] ?? '') ?></td>
      <td style="white-space:pre-wrap;"><?= htmlspecialchars($semana['actividades'] ?? '') ?></td>
      <td style="text-align:center;"><?= htmlspecialchars($semana['horas_cumplidas'] ?? '') ?></td>
      <td style="text-align:center;">
        <?php if ((int)($semana['aprobado_tutor_empresarial'] ?? 0) === 1): ?>
          <strong>APROBADO</strong><br>
          <span class="fse-meta"><?= htmlspecialchars($semana['aprobado_en'] ?? '') ?></span>
        <?php else: ?>
          <span class="fse-meta">PENDIENTE</span>
        <?php endif; ?>
      </td>
    </tr>
  </tbody>
</table>

<div class="fse-box" style="margin-top:12px;">
  <div><strong>Fecha de revisión:</strong> <?= htmlspecialchars($registro['fecha_revision'] ?? '') ?></div>
  <div class="fse-meta">Firma Tutor Empresarial: <?= ((int)($registro['firmado_tutor_empresarial'] ?? 0)===1) ? 'Registrada' : 'Pendiente' ?> • Firma Tutor Académico: <?= ((int)($registro['firmado_tutor_academico'] ?? 0)===1) ? 'Registrada' : 'Pendiente' ?></div>
</div>
