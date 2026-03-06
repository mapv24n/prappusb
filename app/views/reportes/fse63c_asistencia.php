<?php
// Variables esperadas: $practica, $semanas, $semana, $registro
$rol = $rol ?? '';
$registro = $registro ?? null;
$practica = $practica ?? [];
$semanas = $semanas ?? [];
$semana = $semana ?? null;
require_once __DIR__ . '/../../core/Csrf.php';

function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$empresa = $practica['empresa_nombre'] ?? '';
$programa = $practica['programa_nombre'] ?? '';
$estudiante = $practica['estudiante_nombre'] ?? '';
$area = $practica['area'] ?? ''; // si no existe en BD quedará vacío

$actividades = $registro['actividades'] ?? '';
$horas = $registro['horas_cumplidas'] ?? '';

$aprobado = '';
if ($registro) {
  $firmado = (int)($registro['firmado_tutor_empresarial'] ?? 0);
  $aprobado = $firmado ? 'APROBADO' : 'PENDIENTE';
}
$firmadoEmp = (int)($registro['firmado_tutor_empresarial'] ?? 0) === 1;
$nombreTutorEmp = trim((string)($registro['firmado_empresarial_por_nombre'] ?? ''));
if ($nombreTutorEmp === '') {
  $nombreTutorEmp = $firmadoEmp ? 'Firmado' : '';
}
$firmadoAcad = (int)($registro['firmado_tutor_academico'] ?? 0) === 1;
$nombreProfesor = trim((string)($registro['firmado_academico_por_nombre'] ?? ''));
if ($nombreProfesor === '') {
  $nombreProfesor = $firmadoAcad ? 'Firmado' : 'Pendiente por firma';
}
?>
<style>
  .fse63c-wrap{ max-width: 980px; margin: 0 auto; font-family: Arial, sans-serif; color:#111; }
  .fse63c-title{ text-align:center; font-weight:700; margin: 8px 0 14px; }
  .fse63c-table{ width:100%; border-collapse: collapse; font-size: 13px; }
  .fse63c-table td, .fse63c-table th{ border:1px solid #000; padding:6px 8px; vertical-align: top; }
  .fse63c-table th{ text-align:center; font-weight:700; }
  .small{ font-size:12px; }
  .muted{ color:#555; }
  .firma-ok{ font-weight:700; color:#1e7e34; }
  .controls{ margin: 10px 0 14px; display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
  .controls select{ padding:6px 10px; }
</style>

<div class="fse63c-wrap">
  <div class="fse63c-title">REGISTRO DE ASISTENCIA (F-SE-63C) - TUTOR EMPRESARIAL</div>

  <div class="controls">
    <div class="small"><b>Práctica:</b> <?= h($practica['id'] ?? '') ?> <span class="muted">(elige la semana)</span></div>
    <form method="get" action="index.php" class="d-inline-flex align-items-center gap-2">
      <input type="hidden" name="c" value="reportes">
      <input type="hidden" name="a" value="asistencia_fse63c">
      <input type="hidden" name="practica_id" value="<?= h($practica['id'] ?? '') ?>">
      <label class="small mb-0"><b>Semana:</b></label>
      <select name="semana_id" onchange="this.form.submit()">
        <?php foreach($semanas as $s): ?>
          <option value="<?= h($s['id']) ?>" <?= ($semana && (int)$semana['id']===(int)$s['id'])?'selected':'' ?>>
            Semana <?= h($s['numero_semana']) ?> (<?= h($s['fecha_inicio']) ?> a <?= h($s['fecha_fin']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <noscript><button type="submit">Ver</button></noscript>
    </form>
  </div>

  <table class="fse63c-table">
    <tr>
      <td><b>INSTITUCIÓN / EMPRESA:</b> <?= h($empresa) ?></td>
      <td><b>INSTITUCIÓN / EMPRESA:</b> <?= h($empresa) ?></td>
    </tr>
    <tr>
      <td><b>PROGRAMA ACADÉMICO:</b> <?= h($programa) ?></td>
      <td><b>PROGRAMA ACADÉMICO:</b> <?= h($programa) ?></td>
    </tr>
    <tr>
      <td><b>ESTUDIANTE EN PRÁCTICA:</b> <?= h($estudiante) ?></td>
      <td><b>ÁREA</b> <?= h($area) ?></td>
    </tr>
  </table>

  <?php if ($rol === 'tutor_empresarial' && $registro && (string)($registro['estado'] ?? '') === 'enviado' && (int)($registro['firmado_tutor_empresarial'] ?? 0) === 0): ?>
    <div style="margin-top:12px; display:flex; justify-content:flex-end;">
      <form method="post" action="index.php?c=firmasempresarial&a=firmar&id=<?= h($registro['id'] ?? '') ?>"
            onsubmit="return confirm('¿Confirmas que avalas la información de este reporte?');">
        <input type="hidden" name="_csrf" value="<?= h(Csrf::token()) ?>">
        <button class="btn btn-unisimon">Firmar reporte</button>
      </form>
    </div>
  <?php endif; ?>

  <div style="height:10px"></div>

  <table class="fse63c-table">
    <tr>
      <th style="width:10%">SEMANA</th>
      <th style="width:50%">ACTIVIDADES REALIZADAS EN LA SEMANA</th>
      <th style="width:15%">HORAS CUMPLIDAS EN LA SEMANA</th>
      <th style="width:25%">Aprobación del Tutor Empresarial</th>
    </tr>

    <?php if($semana): ?>
      <tr>
        <td style="text-align:center;">
          <?= h($semana['numero_semana'] ?? '') ?>
        </td>
        <td><?= nl2br(h($actividades)) ?></td>
        <td style="text-align:center;"><?= h($horas) ?></td>
        <td style="text-align:center;">
          <?php if ($firmadoEmp): ?>
            <?= h($nombreTutorEmp) ?><br>
            <span class="firma-ok">FIRMADO</span>
          <?php else: ?>
            <?= h($aprobado) ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php else: ?>
      <tr>
        <td colspan="4" class="muted">No hay semanas registradas para esta práctica.</td>
      </tr>
    <?php endif; ?>
  </table>

  <div style="height:12px"></div>

  <?php
    $fechaRev = $registro['fecha_revision'] ?? '';
    $dia = $mes = $anio = '';
    if ($fechaRev) {
      $parts = explode('-', substr($fechaRev,0,10));
      if (count($parts)===3){ $anio=$parts[0]; $mes=$parts[1]; $dia=$parts[2]; }
    }
  ?>

  <table class="fse63c-table">
    <tr>
      <td style="width:20%"><b>Fecha de Revisión:</b></td>
      <td style="width:10%; text-align:center;"><b>DIA</b><br><?= h($dia) ?></td>
      <td style="width:10%; text-align:center;"><b>MES</b><br><?= h($mes) ?></td>
      <td style="width:10%; text-align:center;"><b>AÑO</b><br><?= h($anio) ?></td>
      <td style="width:35%"><b>Revisado por Profesor de Práctica</b></td>
      <td style="width:15%; text-align:center;">
        <?= h($nombreProfesor) ?><br>
        <span class="small" style="font-weight:700; color:<?= $firmadoAcad ? '#1e7e34' : '#8a6d3b' ?>;">
          <?= $firmadoAcad ? 'FIRMADO' : 'PENDIENTE' ?>
        </span>
      </td>
    </tr>
  </table>

  <div class="small muted" style="margin-top:8px;">
    Nota: Este reporte usa únicamente las tablas del esquema practicas_unisimon.sql: practica, semana_practica, asistencia_registro, estudiante, empresa, periodo, programa, tutor_academico, tutor_empresarial, usuarios.
  </div>
</div>
