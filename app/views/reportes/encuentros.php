<?php
// Reporte imprimible basado en el formato "Registro de asistencia - Tutor Académico"
$cons = $practica['id'] ?? '';
$programa = $practica['programa_nombre'] ?? '';
$profesor = $practica['tutor_academico_nombre'] ?? '';
$area = $programa ?: '---';

$estudiante = $practica['estudiante_nombre'] ?? '';
$tel = $practica['estudiante_telefono'] ?? '';
$empresa = $practica['empresa_nombre'] ?? '';
$nit = $practica['empresa_nit'] ?? ($practica['nit_empresa'] ?? '');
$direccion = $practica['empresa_direccion'] ?? ''; // puede no existir
?>
<style>
  @media print {
    .no-print { display:none !important; }
    body { background:#fff !important; }
  }
  .rep-box { border:1px solid #000; }
  .rep-cell { border:1px solid #000; padding:6px; font-size:13px; vertical-align:top; }
  .rep-title { font-weight:700; text-align:center; }
  .rep-small { font-size:12px; }
  .firma-ok { font-weight:700; color:#198754; }
</style>

<div class="no-print d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Reporte de Encuentros</h4>
    <div class="text-muted small">Imprime o guarda como PDF desde el navegador.</div>
  </div>
  <button class="btn btn-unisimon" onclick="window.print()">Imprimir</button>
</div>

<table class="w-100 rep-box" cellspacing="0" cellpadding="0">
  <tr>
    <td class="rep-cell rep-small" colspan="7">
      <strong>Consecutivo:</strong> <?= htmlspecialchars((string)$cons) ?>
      <span style="display:inline-block; width:24px;"></span>
      <strong>Programa:</strong> <?= htmlspecialchars((string)$programa) ?>
    </td>
  </tr>

  <tr>
    <td class="rep-cell rep-small" colspan="3"><strong>Profesor Asesor:</strong> <?= htmlspecialchars((string)$profesor) ?></td>
    <td class="rep-cell rep-small" colspan="4"><strong>Área:</strong> <?= htmlspecialchars((string)$area) ?></td>
  </tr>

  <tr>
    <td class="rep-cell rep-title" colspan="7">INFORMACIÓN GENERAL DEL ESTUDIANTE E INSTITUCIÓN</td>
  </tr>

  <tr>
    <td class="rep-cell rep-small" colspan="3"><strong>Nombre del estudiante:</strong> <?= htmlspecialchars((string)$estudiante) ?></td>
    <td class="rep-cell rep-small" colspan="4"><strong>Institución:</strong> <?= htmlspecialchars((string)$empresa) ?></td>
  </tr>

  <tr>
    <td class="rep-cell rep-small" colspan="2"><strong>Teléfono:</strong> <?= htmlspecialchars((string)$tel) ?></td>
    <td class="rep-cell rep-small" colspan="2"><strong>NIT:</strong> <?= htmlspecialchars((string)$nit) ?></td>
    <td class="rep-cell rep-small" colspan="3"><strong>Dirección:</strong> <?= htmlspecialchars((string)$direccion) ?></td>
  </tr>

  <tr>
    <td class="rep-cell rep-small"><strong>Fecha</strong></td>
    <td class="rep-cell rep-small"><strong>Inicio</strong></td>
    <td class="rep-cell rep-small"><strong>Final</strong></td>
    <td class="rep-cell rep-small"><strong>Actividades a desarrollar</strong></td>
    <td class="rep-cell rep-small"><strong>Conclusiones y/o compromiso</strong></td>
    <td class="rep-cell rep-small"><strong>Nota</strong></td>
    <td class="rep-cell rep-small"><strong>Firma del estudiante</strong></td>
  </tr>

  <?php if(empty($encuentros)): ?>
    <tr>
      <td class="rep-cell" colspan="7" style="text-align:center;">Sin encuentros registrados</td>
    </tr>
  <?php else: ?>
    <?php foreach($encuentros as $en): ?>
      <?php
        // Campos pueden variar según tu BD: intentamos soportar ambos nombres
        $fecha = $en['fecha'] ?? ($en['fecha_encuentro'] ?? ($en['fecha_registro'] ?? ''));
        $hini = $en['hora_inicio'] ?? ($en['hora_ini'] ?? ($en['inicio'] ?? ''));
        $hfin = $en['hora_final'] ?? ($en['hora_fin'] ?? ($en['final'] ?? ''));
        $act = $en['actividades'] ?? ($en['actividades_desarrollar'] ?? ($en['actividad'] ?? ''));
        $conc = $en['conclusiones'] ?? ($en['compromisos'] ?? ($en['conclusion'] ?? ''));
        $nota = $en['nota_encuentro'] ?? ($en['nota'] ?? '');

        $firmado = $en['firmado_estudiante'] ?? ($en['firma_estudiante'] ?? 0);
        $firmaOk = ((string)$firmado === '1');
      ?>
      <tr>
        <td class="rep-cell"><?= htmlspecialchars((string)$fecha) ?></td>
        <td class="rep-cell"><?= htmlspecialchars((string)$hini) ?></td>
        <td class="rep-cell"><?= htmlspecialchars((string)$hfin) ?></td>
        <td class="rep-cell"><?= nl2br(htmlspecialchars((string)$act)) ?></td>
        <td class="rep-cell"><?= nl2br(htmlspecialchars((string)$conc)) ?></td>
        <td class="rep-cell"><?= htmlspecialchars((string)$nota) ?></td>
        <td class="rep-cell">
          <?php if ($firmaOk): ?>
            <?= htmlspecialchars((string)$estudiante) ?><br>
            <span class="firma-ok">FIRMADO</span>
          <?php else: ?>
            Pendiente
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php endif; ?>

  <tr>
    <td class="rep-cell" colspan="7" style="height:80px;"></td>
  </tr>
  <tr>
    <td class="rep-cell rep-small" colspan="4" style="text-align:center;"><strong>FIRMA ASESOR</strong></td>
    <td class="rep-cell rep-small" colspan="3" style="text-align:center;"><strong>FIRMA ESTUDIANTE</strong></td>
  </tr>
</table>
