<?php
require_once __DIR__ . '/../../core/Auth.php';
$u = Auth::user();
?>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: var(--unisimon-primary);">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php"><img src="assets/img/unisimon_header_logo.jpg" alt="Universidad Simón Bolívar" class="unisimon-logo"></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=dashboard&a=redirectByRole">Dashboard</a>
        </li>
        <?php if($u && ($u['rol'] ?? '') === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=users&a=index">Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=admincrud&a=index&t=usuarios">BD</a>
        </li>
      <?php endif; ?>
      <?php if($u && ($u['rol'] ?? '') === 'tutor_academico'): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?c=tutorencuentros&a=index">Encuentros</a></li>
        <?php endif; ?>
        <?php if($u && ($u['rol'] ?? '') === 'tutor_empresarial'): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?c=firmasempresarial&a=index">Firmas</a></li>
        <?php endif; ?>
        <?php if($u && ($u['rol'] ?? '') === 'estudiante'): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?c=estudiantefirmas&a=index">Firmas</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?c=asistenciaestudiante&a=index">Asistencia</a></li>
        <?php endif; ?>
        <?php if($u && in_array(($u['rol'] ?? ''), ['admin','lider_practicas'], true)): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?c=reportes&a=index">Reportes</a></li>
        <?php endif; ?>
        <?php if($u): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?c=perfil&a=cambiarPassword">Cambiar contraseña</a></li>
        <?php endif; ?>
      </ul>

      <?php if($u): ?>
        <div class="d-flex align-items-center gap-2">
          <span class="badge text-bg-light"><?= htmlspecialchars($u['nombre'] ?? $u['email']) ?></span>
          <span class="badge text-bg-warning text-dark"><?= htmlspecialchars($u['rol']) ?></span>
          <a class="btn btn-outline-light btn-sm" href="index.php?c=auth&a=logout">Salir</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container py-4">
