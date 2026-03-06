<?php
require_once __DIR__ . '/../../core/Csrf.php';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0">Administrar usuarios</h4>
    <div class="text-muted small">Crear usuarios, asignar roles, activar/desactivar y restablecer contraseña (desde edición).</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-unisimon btn-sm" href="index.php?c=users&a=create">+ Nuevo usuario</a>
  </div>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <form class="row g-2" method="get" action="index.php">
      <input type="hidden" name="c" value="users">
      <input type="hidden" name="a" value="index">

      <div class="col-12 col-md-5">
        <input class="form-control" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Buscar por nombre o correo…">
      </div>

      <div class="col-6 col-md-3">
        <select class="form-select" name="rol">
          <option value="">Todos los roles</option>
          <?php foreach($roles as $r): ?>
            <option value="<?= htmlspecialchars($r) ?>" <?= ($rol ?? '')===$r?'selected':'' ?>>
              <?= htmlspecialchars($r) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <select class="form-select" name="activo">
          <option value="">Todos</option>
          <option value="1" <?= ($act ?? '')==='1'?'selected':'' ?>>Activos</option>
          <option value="0" <?= ($act ?? '')==='0'?'selected':'' ?>>Inactivos</option>
        </select>
      </div>

      <div class="col-12 col-md-2 d-grid">
        <button class="btn btn-outline-secondary">Filtrar</button>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Estado</th>
          <th>Creado</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge text-bg-warning text-dark"><?= htmlspecialchars($u['rol']) ?></span></td>
            <td>
              <?php if((int)$u['activo']===1): ?>
                <span class="badge text-bg-success">Activo</span>
              <?php else: ?>
                <span class="badge text-bg-secondary">Inactivo</span>
              <?php endif; ?>
            </td>
            <td class="text-muted small"><?= htmlspecialchars((string)$u['creado_en']) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-outline-primary btn-sm" href="index.php?c=users&a=edit&id=<?= (int)$u['id'] ?>">Editar</a>

              <form class="d-inline" method="post" action="index.php?c=users&a=toggleActive&id=<?= (int)$u['id'] ?>">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <button class="btn btn-outline-secondary btn-sm">
                  <?= ((int)$u['activo']===1) ? 'Desactivar' : 'Activar' ?>
                </button>
              </form>

              <form class="d-inline" method="post" action="index.php?c=users&a=delete&id=<?= (int)$u['id'] ?>"
                    onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <button class="btn btn-outline-danger btn-sm">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($users)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Sin resultados</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
