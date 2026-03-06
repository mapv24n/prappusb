<h4 class="mb-3">Dashboard • Administrador</h4>
<a class="btn btn-sm btn-outline-secondary mb-3" href="index.php?c=perfil&a=cambiarPassword">Cambiar contraseña</a>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="fw-bold">Usuarios y roles</div>
        <div class="text-muted small">CRUD de todas las tablas del sistema (incluye usuarios/roles).</div>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <a class="btn btn-sm btn-unisimon" href="index.php?c=users&a=index">Usuarios (rápido)</a>
          <a class="btn btn-sm btn-outline-light"
            style="border-color: var(--unisimon-primary); color: var(--unisimon-primary);"
            href="index.php?c=admincrud&a=index&t=usuarios">Administrar BD</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="fw-bold">Reportes</div>
        <div class="text-muted small">Ver reportes de encuentros (formato institucional).</div>
        <a class="btn btn-sm btn-unisimon mt-3" href="index.php?c=reportes&a=index">Ver reportes</a>
      </div>
    </div>
  </div>
</div>
