<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-title mb-0">Conductores</h5>
      <a class="btn btn-primary" href="/admin/users/new">Agregar conductor</a>
    </div>
    <table class="table table-striped">
      <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Activo</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= htmlspecialchars($it['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $it['is_active'] ? 'Sí' : 'No' ?></td>
            <td class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-secondary" href="/admin/users/edit?id=<?= (int)$it['id'] ?>">Editar</a>
              <form method="post" action="/admin/users/delete" onsubmit="return confirm('¿Eliminar conductor?');">
                <input type="hidden" name="_csrf" value="<?= \Session::csrfToken() ?>">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
              </form>
              <a class="btn btn-sm btn-outline-info" href="/admin/drivers/view?id=<?= (int)$it['id'] ?>">Perfil</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer">
    <small>Gestión de conductores</small>
  </div>
</div>
