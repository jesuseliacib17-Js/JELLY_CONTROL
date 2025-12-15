<div class="p-5 hero shadow-sm">
  <div class="d-flex align-items-center mb-3">
    <img src="/assets/img/logo.png" alt="Transportes Chacalapa" class="brand-logo me-2">
    <h2 class="m-0">JELLY CONTROL</h2>
  </div>
  <p class="mb-4">Gestión de incidencias de Transportes Chacalapa</p>
  <?php if (\Session::get('user_id')): ?>
    <a class="btn btn-primary" href="/logout">Cerrar sesión</a>
  <?php else: ?>
    <a class="btn btn-primary me-2" href="/login">Entrar</a>
    <a class="btn btn-outline-light" href="/register">Registro</a>
  <?php endif; ?>
</div>
