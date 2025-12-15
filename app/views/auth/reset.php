<?php $csrf = \Session::csrfToken(); ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Restablecer contraseña</h5>
        <?php if (!empty($error)): ?><div class="alert alert-info"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="/password/reset">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Código provisional</label>
            <input type="text" class="form-control" name="code" required pattern="^[0-9]{6}$" title="Código de 6 dígitos">
          </div>
          <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" class="form-control" name="password" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$">
          </div>
          <div class="mb-3">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" class="form-control" name="password2" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])\S{8,}$">
          </div>
          <button class="btn btn-primary w-100" type="submit">Actualizar</button>
        </form>
      </div>
    </div>
  </div>
</div>
