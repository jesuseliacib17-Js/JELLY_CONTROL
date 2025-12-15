<?php $csrf = \Session::csrfToken(); ?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title"><?= !empty($item) ? 'Editar conductor' : 'Nuevo conductor' ?></h5>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="<?= !empty($item) ? '/admin/users/update' : '/admin/users/create' ?>">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <?php if (!empty($item)): ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><?php endif; ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($item['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Correo</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($item['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Edad</label>
              <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($item['age'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Licencia</label>
              <input type="text" name="driver_license_number" class="form-control" value="<?= htmlspecialchars($item['driver_license_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($item['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4 mb-3 form-check mt-4">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" <?= !empty($item['is_active']) ? 'checked' : '' ?>>
              <label for="is_active" class="form-check-label">Activo</label>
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
              <label class="form-label">Unidad / vehículo</label>
              <select name="vehicle_id" class="form-select">
                <option value="">Sin unidad</option>
                <?php foreach ($vehicles as $v): ?>
                  <option value="<?= (int)$v['id'] ?>" <?= !empty($item['vehicle_id']) && (int)$item['vehicle_id']===(int)$v['id'] ? 'selected' : '' ?>><?= htmlspecialchars($v['unit_label'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Placa de su unidad</label>
              <input type="text" name="vehicle_plate_text" class="form-control" value="<?= htmlspecialchars($item['vehicle_plate_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Modelo</label>
              <input type="text" name="vehicle_model_text" class="form-control" value="<?= htmlspecialchars($item['vehicle_model_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>
          <?php if (empty($item)): ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$" title="Mínimo 8 caracteres, sin espacios, usa mayúsculas y minúsculas combinadas">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Confirmar contraseña</label>
              <input type="password" name="password2" class="form-control" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$" title="Debe coincidir y cumplir la política de contraseña">
            </div>
          </div>
          <?php else: ?>
          <div class="mb-3">
            <label class="form-label">Nueva contraseña (opcional)</label>
            <input type="password" name="password" class="form-control" minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$">
          </div>
          <?php endif; ?>
          <button class="btn btn-primary" type="submit"><?= !empty($item) ? 'Guardar cambios' : 'Crear conductor' ?></button>
        </form>
      </div>
    </div>
  </div>
</div>
