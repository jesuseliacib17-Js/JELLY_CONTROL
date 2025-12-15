<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Conductores</h5>
    <table class="table table-striped">
      <thead><tr><th>Nombre</th><th>Correo</th><th>Ruta</th><th>Teléfono</th><th>Activo</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= htmlspecialchars($it['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['route_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $it['is_active'] ? 'Sí' : 'No' ?></td>
            <td>
              <a class="btn btn-sm btn-outline-secondary me-1" href="/admin/drivers/view?id=<?= (int)$it['id'] ?>">Ver perfil</a>
              <form method="post" action="/admin/drivers/toggle" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= \Session::csrfToken() ?>">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-primary" type="submit"><?= $it['is_active'] ? 'Desactivar' : 'Activar' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
