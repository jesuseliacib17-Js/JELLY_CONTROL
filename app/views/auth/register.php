<?php $csrf = \Session::csrfToken(); ?>
<div class="d-flex justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Registro</h5>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="post" action="/register" novalidate>
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Correo</label>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Edad</label>
              <input type="number" name="age" min="18" max="90" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Licencia del conductor</label>
              <input type="text" name="driver_license_number" class="form-control" placeholder="Número de licencia">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Rol</label>
              <select name="role_id" class="form-select" required>
                <option value="">Selecciona rol</option>
                <?php foreach ($roles as $r): ?>
                  <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="phone" class="form-control">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Ruta asignada</label>
              <select name="assigned_route_id" class="form-select">
                <option value="">Sin ruta</option>
                <?php foreach ($routes as $r): ?>
                  <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Unidad / vehículo</label>
              <input type="text" name="vehicle_label_text" class="form-control" placeholder="Unidad (número o letra)">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Placa de su unidad</label>
              <input type="text" name="vehicle_plate_text" class="form-control" placeholder="Placa">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Modelo</label>
              <input type="text" name="vehicle_model_text" class="form-control" placeholder="Modelo">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$" title="Mínimo 8 caracteres, sin espacios, usa mayúsculas y minúsculas combinadas">
              <div class="form-text">Mínimo 8 caracteres, sin espacios, usa mayúsculas y minúsculas combinadas</div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Confirmar contraseña</label>
              <input type="password" name="password2" class="form-control" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$" title="Debe coincidir y cumplir la política de contraseña">
              <div class="form-text">Debe coincidir y cumplir la política de contraseña</div>
            </div>
          </div>
          <button class="btn btn-primary w-100" type="submit">Crear cuenta</button>
        </form>
      </div>
    </div>
  </div>
</div>
