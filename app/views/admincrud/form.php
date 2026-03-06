<?php
require_once __DIR__ . '/../../models/AdminCrudModel.php';
require_once __DIR__ . '/../../core/Csrf.php';

function pretty($t){ return ucwords(str_replace('_',' ', $t)); }
$isEdit = ($mode ?? 'create') === 'edit';
$title = $isEdit ? 'Editar' : 'Nuevo';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-0"><?= htmlspecialchars($title) ?> • <?= htmlspecialchars(pretty($table)) ?></h4>
    <div class="text-muted small">
      <?php if($table==='usuarios'): ?>
        Si escribes una contraseña en <code>password_hash</code> (sin $2y$), se encripta automáticamente.
      <?php else: ?>
        Formulario genérico basado en el esquema de la tabla.
      <?php endif; ?>
    </div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?c=admincrud&a=index&t=<?= htmlspecialchars($table) ?>">Volver</a>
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
        <?php foreach($columns as $c): 
          $name = $c['COLUMN_NAME'];
          $type = $c['DATA_TYPE'];
          $extra = (string)($c['EXTRA'] ?? '');
          $isPk = ($name === $pk);
          if(($mode==='create') && $isPk && str_contains($extra,'auto_increment')) continue;
          if(($mode==='edit') && $isPk) continue;

          $val = $values[$name] ?? '';
          $nullable = (($c['IS_NULLABLE'] ?? 'NO') === 'YES');

          $enum = AdminCrudModel::enumOptions($c);
          $fk = $fks[$name] ?? null;
        ?>
          <div class="col-12 col-md-6">
            <label class="form-label"><?= htmlspecialchars($name) ?><?= $nullable ? ' (opcional)' : '' ?></label>

            <?php if($fk): ?>
              <?php
                $opts = AdminCrudModel::refOptions($fk['table'], $fk['column']);
              ?>
              <select class="form-select" name="<?= htmlspecialchars($name) ?>" <?= $nullable ? '' : 'required' ?>>
                <?php if($nullable): ?><option value="">-- Seleccione --</option><?php endif; ?>
                <?php foreach($opts as $o): ?>
                  <option value="<?= htmlspecialchars((string)$o['id']) ?>"
                    <?= ((string)$val === (string)$o['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars((string)$o['label']) ?>
                  </option>
                <?php endforeach; ?>
              </select>

            <?php elseif($name === 'activo'): ?>
              <div class="d-flex gap-3 mt-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="activo" value="1" <?= ((string)$val === '1') ? 'checked' : '' ?>>
                  <label class="form-check-label">Activo</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="activo" value="0" <?= ((string)$val === '0') ? 'checked' : '' ?>>
                  <label class="form-check-label">Inactivo</label>
                </div>
              </div>
            <?php elseif($enum): ?>
              <select class="form-select" name="<?= htmlspecialchars($name) ?>" <?= $nullable ? '' : 'required' ?>>
                <?php if($nullable): ?><option value="">-- Seleccione --</option><?php endif; ?>
                <?php foreach($enum as $opt): ?>
                  <option value="<?= htmlspecialchars($opt) ?>" <?= ((string)$val === (string)$opt) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($opt) ?>
                  </option>
                <?php endforeach; ?>
              </select>

            <?php else: ?>
              <?php
                $inputType = 'text';
                if (in_array($type, ['int','tinyint','smallint','mediumint','bigint'], true)) $inputType='number';
                if (in_array($type, ['decimal','float','double'], true)) $inputType='number';
                if ($type === 'date') $inputType='date';
                if ($type === 'datetime' || $type === 'timestamp') $inputType='datetime-local';
                if (str_contains($name, 'email')) $inputType='email';
                if ($name === 'password_hash') $inputType='password';
                $isLong = in_array($type, ['text','longtext','mediumtext'], true);
              ?>

              <?php if($isLong): ?>
                <textarea class="form-control" name="<?= htmlspecialchars($name) ?>" rows="3" <?= $nullable ? '' : 'required' ?>><?= htmlspecialchars((string)$val) ?></textarea>
              <?php else: ?>
                <input class="form-control" type="<?= htmlspecialchars($inputType) ?>"
                       step="<?= in_array($type,['decimal','float','double'], true) ? '0.01' : '1' ?>"
                       name="<?= htmlspecialchars($name) ?>"
                       value="<?= htmlspecialchars((string)$val) ?>"
                       <?= $nullable ? '' : 'required' ?>>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-unisimon">Guardar</button>
        <a class="btn btn-outline-secondary" href="index.php?c=admincrud&a=index&t=<?= htmlspecialchars($table) ?>">Cancelar</a>
      </div>
    </form>
  </div>
</div>
