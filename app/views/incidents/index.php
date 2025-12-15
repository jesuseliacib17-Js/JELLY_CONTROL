<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Mis incidencias</h5>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th><th>Fecha</th><th>Unidad</th><th>Ruta</th><th>Estado</th><th>Lugar</th><th>Evidencias</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= (int)$it['id'] ?></td>
            <td><?= htmlspecialchars($it['date_time'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['unit_label'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['route_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['status'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['location'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int)($it['photo_count'] ?? 0) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer">
    <a href="/incidents/new" class="btn btn-primary">Reportar nueva incidencia</a>
  </div>
</div>
