<?php $csrf = \Session::csrfToken(); ?>
<div class="row">
  <div class="col-lg-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h5 class="card-title">Nuevo reporte (Administrador)</h5>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="/admin/incidents/new" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="mb-3">
            <label class="form-label">Licencia del conductor</label>
            <input type="text" name="conductor_license_text" class="form-control" placeholder="Licencia del conductor">
          </div>
          <div class="mb-3">
            <label class="form-label">Conductor</label>
            <select name="reporter_user_id" class="form-select" required>
              <option value="">Selecciona conductor</option>
              <?php foreach ($users as $u): ?>
                <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php include __DIR__ . '/../incidents/_form_fields.php'; ?>
        </form>
      </div>
    </div>
  </div>
</div>
