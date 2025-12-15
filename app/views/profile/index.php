<?php $csrf = \Session::csrfToken(); ?>
<div class="row">
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <img src="<?= htmlspecialchars($item['profile_photo_path'] ?? '/assets/img/logo.png', ENT_QUOTES, 'UTF-8') ?>" alt="Foto" class="img-thumbnail mb-2" style="max-height:180px">
        <form method="post" action="/profile/photo" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <input type="file" name="photo" class="form-control mb-2" accept="image/*" required>
          <button class="btn btn-primary btn-sm" type="submit">Actualizar foto</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Mi perfil</h5>
        <?php if (!empty($msgPwd)): ?><div class="alert alert-success"><?= htmlspecialchars($msgPwd, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if (!empty($errorPwd)): ?><div class="alert alert-danger"><?= htmlspecialchars($errorPwd, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="/profile/update">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($item['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($item['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-3 mb-3">
              <label class="form-label">Edad</label>
              <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($item['age'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-9 mb-3">
              <label class="form-label">Licencia</label>
              <input type="text" name="driver_license_number" class="form-control" value="<?= htmlspecialchars($item['driver_license_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Ruta asignada</label>
              <select name="assigned_route_id" class="form-select">
                <option value="">Sin ruta</option>
                <?php foreach ($routes as $r): ?>
                  <option value="<?= (int)$r['id'] ?>" <?= !empty($item['assigned_route_id']) && (int)$item['assigned_route_id']===(int)$r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Unidad</label>
              <select name="vehicle_id" class="form-select">
                <option value="">Sin unidad</option>
                <?php foreach ($vehicles as $v): ?>
                  <option value="<?= (int)$v['id'] ?>" <?= !empty($item['vehicle_id']) && (int)$item['vehicle_id']===(int)$v['id'] ? 'selected' : '' ?>><?= htmlspecialchars($v['unit_label'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">O escribe la unidad manual</div>
              <input type="text" name="vehicle_label_text" class="form-control" value="<?= htmlspecialchars($item['vehicle_label_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Unidad (número o letra)">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Placa</label>
              <input type="text" name="vehicle_plate_text" class="form-control" value="<?= htmlspecialchars($item['vehicle_plate_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Modelo</label>
              <input type="text" name="vehicle_model_text" class="form-control" value="<?= htmlspecialchars($item['vehicle_model_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>
          <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <h5 class="card-title">Cambiar contraseña</h5>
        <form method="post" action="/profile/password">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Contraseña actual</label>
              <input type="password" class="form-control" name="current_password" required minlength="8">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Nueva contraseña</label>
              <input type="password" class="form-control" name="password" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Confirmar contraseña</label>
              <input type="password" class="form-control" name="password2" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$">
            </div>
          </div>
          <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">Actualizar contraseña</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
