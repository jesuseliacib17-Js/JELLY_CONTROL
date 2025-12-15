<?php $csrf = \Session::csrfToken(); ?>
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <img src="<?= htmlspecialchars($item['profile_photo_path'] ?? '/assets/img/logo.png', ENT_QUOTES, 'UTF-8') ?>" alt="Foto" class="img-thumbnail mb-2" style="max-height:180px">
        <h5><?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?></h5>
        <p class="text-muted"><?= htmlspecialchars($item['email'], ENT_QUOTES, 'UTF-8') ?></p>
        <form method="post" action="/admin/drivers/photo" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <input type="file" name="photo" class="form-control mb-2" accept="image/*" required>
          <button class="btn btn-primary btn-sm" type="submit">Actualizar foto</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-3">Edad</dt><dd class="col-sm-9"><?= htmlspecialchars($item['age'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Licencia</dt><dd class="col-sm-9"><?= htmlspecialchars($item['driver_license_number'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Teléfono</dt><dd class="col-sm-9"><?= htmlspecialchars($item['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Ruta asignada</dt><dd class="col-sm-9"><?= htmlspecialchars($item['route_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Unidad</dt><dd class="col-sm-9"><?= htmlspecialchars($item['unit_label'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Placa</dt><dd class="col-sm-9"><?= htmlspecialchars($item['vehicle_plate_text'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Modelo</dt><dd class="col-sm-9"><?= htmlspecialchars($item['vehicle_model_text'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
          <dt class="col-sm-3">Estado</dt><dd class="col-sm-9"><?= !empty($item['is_active']) ? 'Activo' : 'Inactivo' ?></dd>
        </dl>
      </div>
    </div>
  </div>
</div>
