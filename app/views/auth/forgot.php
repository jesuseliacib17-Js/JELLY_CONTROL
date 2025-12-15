<?php $csrf = \Session::csrfToken(); ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Recuperar contraseña</h5>
        <?php if (!empty($msg)): ?><div class="alert alert-info"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="/password/forgot">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Generar código provisional</button>
          <div class="mt-2 text-center">
            <a href="/password/reset">Ir a Restablecer contraseña</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
