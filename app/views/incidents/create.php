<?php $csrf = \Session::csrfToken(); ?>
<div class="row">
  <div class="col-lg-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h5 class="card-title">Reporte de incidencia/accidente</h5>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="post" action="/incidents/new" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="mb-3">
            <label class="form-label">Licencia del conductor</label>
            <input type="text" name="conductor_license_text" class="form-control" placeholder="Licencia del conductor">
          </div>
          <?php include __DIR__ . '/_form_fields.php'; ?>
        </form>
      </div>
    </div>
  </div>
</div>
