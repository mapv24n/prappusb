<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Cambiar contraseña</h4>
    <div class="text-muted small">Actualiza tu contraseña de acceso al sistema.</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="index.php?c=dashboard&a=redirectByRole">Volver</a>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if(!empty($ok)): ?>
  <div class="alert alert-success"><?= htmlspecialchars($ok) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form method="post" action="index.php?c=perfil&a=cambiarPassword" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="col-12">
        <label class="form-label">Contraseña actual</label>
        <input type="password" name="password_actual" class="form-control" required autocomplete="current-password">
      </div>

      <div class="col-12">
        <label class="form-label">Nueva contraseña</label>
        <input type="password" name="password_nueva" class="form-control" required minlength="8" autocomplete="new-password">
      </div>

      <div class="col-12">
        <label class="form-label">Confirmar nueva contraseña</label>
        <input type="password" name="password_confirmacion" class="form-control" required minlength="8" autocomplete="new-password">
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-unisimon">Actualizar contraseña</button>
      </div>
    </form>
  </div>
</div>
