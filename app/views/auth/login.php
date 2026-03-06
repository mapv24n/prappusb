<?php
require_once __DIR__ . '/../../core/Csrf.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-unisimon p-3">
  <div class="card shadow-sm border-0" style="max-width:540px;width:100%;">
    <div class="card-body p-4">
      <div class="d-flex align-items-center gap-3 mb-3">
        <img src="assets/img/unisimon_header_logo.jpg" alt="Unisimón" style="height:44px;">
        <div>
          <div class="fw-bold">Seguimiento de Prácticas</div>
          <div class="text-muted small">Universidad Simón Bolívar</div>
        </div>
      </div>

      <h4 class="mb-1">Iniciar sesión</h4>
      <div class="text-muted mb-3">Ingresa con tu correo institucional o registrado.</div>

      <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" action="index.php?c=auth&a=login">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input class="form-control" type="email" name="email" required autocomplete="username" placeholder="correo@unisimon.edu.co">
        </div>

        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input class="form-control" type="password" name="password" required autocomplete="current-password">
        </div>

        <button class="btn btn-unisimon w-100">Entrar</button>

        <div class="text-muted small mt-3">
          Seguridad: contraseña encriptada con hash seguro (password_hash / password_verify).
        </div>
      </form>
    </div>
  </div>
</div>
