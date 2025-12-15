<?php $base = '/'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>JELLY CONTROL</title>
  <link rel="icon" type="image/png" href="/assets/img/logo.png">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/styles.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="/assets/img/logo.png" alt="Transportes Chacalapa" class="brand-logo me-2">
        JELLY CONTROL
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if (\Auth::isConductor()): ?>
            <li class="nav-item"><a class="nav-link" href="/incidents">Mis incidencias</a></li>
            <li class="nav-item"><a class="nav-link" href="/incidents/new">Reportar</a></li>
          <?php endif; ?>
          <?php if (\Auth::isAdmin()): ?>
            <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/admin/incidents">Incidencias</a></li>
            <li class="nav-item"><a class="nav-link" href="/admin/drivers">Conductores</a></li>
          <?php endif; ?>
        </ul>
      <div class="d-flex">
        <?php if (\Session::get('user_id')): ?>
          <a class="btn btn-outline-light me-2" href="/profile">Mi perfil</a>
          <a class="btn btn-outline-light me-2" href="/logout">Salir</a>
        <?php else: ?>
          <a class="btn btn-outline-light me-2" href="/login">Iniciar sesión</a>
          <a class="btn btn-primary" href="/register">Registro</a>
        <?php endif; ?>
      </div>
      </div>
    </div>
  </nav>
  <section class="hero-banner">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="text">
        <h2 class="mb-1">Transportes Chacalapa</h2>
        <p class="mb-0">LA RUEDA DE LA TRANSFORMACIÓN NO PUEDE PARAR</p>
      </div>
      <img src="/assets/img/logo.png" alt="Logo" class="brand-logo">
    </div>
  </section>
  <main class="container py-4">
    <?= $content ?>
  </main>
  <footer class="border-top py-3 mt-4">
    <div class="container text-center">
      <small>Copyright © 2026 Transportes Chacalapa - JESUS ELIACIB</small>
    </div>
  </footer>
  <div id="loadingOverlay" class="loading-overlay">
    <div class="loading-inner">
      <svg viewBox="0 0 100 100" width="64" height="64" class="gear"><circle cx="50" cy="50" r="20" fill="#0d6efd"></circle></svg>
      <div class="mt-2 text-light">Cargando...</div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      const ov=document.getElementById('loadingOverlay');
      const show=()=>{ ov.classList.add('show'); };
      const hide=()=>{ ov.classList.remove('show'); };
      document.querySelectorAll('form').forEach(f=>f.addEventListener('submit',show));
      document.querySelectorAll('a').forEach(a=>{
        a.addEventListener('click',function(e){
          if (this.getAttribute('href') && !this.getAttribute('href').startsWith('#') && !this.hasAttribute('data-bs-toggle')) show();
        });
      });
      window.addEventListener('pageshow',hide);
    })();
  </script>
</body>
</html>
