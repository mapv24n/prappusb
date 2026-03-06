<?php
require_once __DIR__ . '/../../core/Csrf.php';
$isEdit = ($mode ?? 'create') === 'edit';
$title = $isEdit ? 'Editar usuario' : 'Nuevo usuario';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0"><?= htmlspecialchars($title) ?></h4>
    <div class="text-muted small">Crea el usuario y sincroniza datos con el perfil seleccionado (Estudiante / Tutor Académico / Tutor Empresarial).</div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=users&a=index">Volver</a>
  </div>
</div>

<?php if(!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

      <div class="row g-3">
        <div class="col-12 col-md-4">
          <label class="form-label">Cédula</label>
          <input class="form-control" name="cedula" required inputmode="numeric"
                 value="<?= htmlspecialchars($user['cedula'] ?? '') ?>">
          <div class="form-text">Será la llave para enlazar con Estudiante / Tutor Académico / Tutor Empresarial.</div>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Nombres</label>
          <input class="form-control" name="nombres" required value="<?= htmlspecialchars($user['nombres'] ?? '') ?>">
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Apellidos</label>
          <input class="form-control" name="apellidos" required value="<?= htmlspecialchars($user['apellidos'] ?? '') ?>">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Correo</label>
          <input class="form-control" type="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Rol</label>
          <select class="form-select" name="rol" required>
            <?php foreach($roles as $r): ?>
              <option value="<?= htmlspecialchars($r) ?>" <?= (($user['rol'] ?? '')===$r)?'selected':'' ?>>
                <?= htmlspecialchars($r) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Contraseña <?= $isEdit ? '(dejar vacío para no cambiar)' : '' ?></label>
          <input class="form-control" type="password" name="password" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
          <div class="form-text">Se encripta usando <code>password_hash</code>.</div>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Teléfono (opcional)</label>
          <input class="form-control" name="telefono" value="<?= htmlspecialchars($user['telefono'] ?? '') ?>">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">NIT de empresa (solo Tutor Empresarial)</label>
          <input class="form-control" name="nit" value="<?= htmlspecialchars($user['nit'] ?? '') ?>">
          <div class="form-text">Requerido si el rol es <code>tutor_empresarial</code>.</div>
        </div>

        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="activo" name="activo" <?= ((int)($user['activo'] ?? 1)===1)?'checked':'' ?>>
            <label class="form-check-label" for="activo">Usuario activo</label>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-unisimon">Guardar</button>
        <a class="btn btn-outline-secondary" href="index.php?c=users&a=index">Cancelar</a>
      </div>
    </form>
  </div>
</div>
