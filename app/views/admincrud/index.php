<?php
require_once __DIR__ . '/../../core/Csrf.php';

function colLabel(string $name): string {
  if ($name === 'activo') return 'Estado';
  $name = str_replace('_', ' ', $name);
  $name = trim(preg_replace('/\s+/', ' ', $name));
  return mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
}

function prettyTable(string $t): string {
  $t = str_replace('_',' ', $t);
  $t = trim(preg_replace('/\s+/', ' ', $t));
  return mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
}
?>
<div class="row g-3">
  <div class="col-12 col-lg-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="fw-bold mb-2">Tablas</div>
        <div class="list-group">
          <?php foreach($tables as $t): ?>
            <a class="list-group-item list-group-item-action <?= $t===$table?'active':'' ?>"
               style="<?= $t===$table?'background: var(--unisimon-primary); border-color: var(--unisimon-primary);':'' ?>"
               href="index.php?c=admincrud&a=index&t=<?= htmlspecialchars($t) ?>">
              <?= htmlspecialchars(prettyTable($t)) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-9">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <h4 class="mb-0">Administrar: <?= htmlspecialchars(prettyTable($table)) ?></h4>
        <div class="text-muted small">CRUD genérico (Admin). Límite de 300 registros por vista.</div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-unisimon btn-sm" href="index.php?c=admincrud&a=create&t=<?= htmlspecialchars($table) ?>">+ Nuevo</a>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <?php foreach($columns as $c): ?>
                <th><?= htmlspecialchars(colLabel($c['COLUMN_NAME'])) ?></th>
              <?php endforeach; ?>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <?php foreach($columns as $c): $cn=$c['COLUMN_NAME']; ?>
                  <td>
                    <?php
                      $v = $r[$cn] ?? null;

                      // Mostrar activo como texto
                      if ($cn === 'activo') {
                        $v = ((string)$v === '1') ? 'Activo' : 'Inactivo';
                      }

                      $s = is_null($v) ? '' : (string)$v;
                      if (strlen($s) > 70) $s = substr($s,0,70) . '…';
                      echo htmlspecialchars($s);
                    ?>
                  </td>
                <?php endforeach; ?>
                <td class="text-end text-nowrap">
                  <a class="btn btn-outline-primary btn-sm"
                     href="index.php?c=admincrud&a=edit&t=<?= htmlspecialchars($table) ?>&id=<?= urlencode((string)$r[$pk]) ?>">Editar</a>

                  <form class="d-inline" method="post"
                        action="index.php?c=admincrud&a=delete&t=<?= htmlspecialchars($table) ?>&id=<?= urlencode((string)$r[$pk]) ?>"
                        onsubmit="return confirm('¿Eliminar este registro?');">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>

            <?php if(empty($rows)): ?>
              <tr><td colspan="<?= count($columns)+1 ?>" class="text-center text-muted py-4">Sin registros</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
