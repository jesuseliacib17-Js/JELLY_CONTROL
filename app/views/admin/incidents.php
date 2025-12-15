<div class="card shadow-sm mb-3">
  <div class="card-body">
    <h5 class="card-title">Incidencias</h5>
    <form class="row g-3 mb-3" method="get" action="/admin/incidents">
      <div class="col-md-3">
        <label class="form-label">Conductor</label>
        <select name="reporter_user_id" class="form-select">
          <option value="">Todos</option>
          <?php foreach ($users as $u): ?>
            <option value="<?= (int)$u['id'] ?>" <?= !empty($filters['reporter_user_id']) && (int)$filters['reporter_user_id']===(int)$u['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Ruta</label>
        <select name="route_id" class="form-select">
          <option value="">Todas</option>
          <?php foreach ($routes as $r): ?>
            <option value="<?= (int)$r['id'] ?>" <?= !empty($filters['route_id']) && (int)$filters['route_id']===(int)$r['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Unidad</label>
        <select name="vehicle_id" class="form-select">
          <option value="">Todas</option>
          <?php foreach ($vehicles as $v): ?>
            <option value="<?= (int)$v['id'] ?>" <?= !empty($filters['vehicle_id']) && (int)$filters['vehicle_id']===(int)$v['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($v['unit_label'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">O filtra por unidad manual</div>
        <input type="text" class="form-control" name="vehicle_label_text" value="<?= htmlspecialchars($filters['vehicle_label_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Texto unidad">
      </div>
      <div class="col-md-3">
        <label class="form-label">Rango fechas</label>
        <div class="d-flex gap-2">
          <input type="date" class="form-control" name="from" value="<?= htmlspecialchars($filters['from'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
          <input type="date" class="form-control" name="to" value="<?= htmlspecialchars($filters['to'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
      </div>
      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Filtrar</button>
        <a class="btn btn-outline-secondary" href="/admin/reports/csv?<?= http_build_query($filters) ?>">Exportar CSV</a>
        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#exportModal">Exportar PDF</button>
        <a class="btn btn-primary ms-auto" href="/admin/incidents/new">Nuevo reporte</a>
      </div>
    </form>
    <table class="table table-striped">
      <thead><tr><th>ID</th><th>Fecha</th><th>Conductor</th><th>Unidad</th><th>Ruta</th><th>Lugar</th><th>Lesionados</th><th>Seguro</th><th>Evidencias</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= (int)$it['id'] ?></td>
            <td><?= htmlspecialchars($it['date_time'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['reporter_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['unit_label'] ?? ($it['vehicle_label_text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['route_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($it['location'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int)($it['injured_count'] ?? 0) ?></td>
            <td><?= !empty($it['insurance_intervention']) ? 'Sí' : 'No' ?></td>
            <td><?= (int)($it['photo_count'] ?? 0) ?></td>
            <td class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-secondary" href="/admin/incidents/print?id=<?= (int)$it['id'] ?>">Imprimir</a>
              <form method="post" action="/admin/incidents/delete" onsubmit="return confirm('¿Eliminar reporte #<?= (int)$it['id'] ?>?');">
                <input type="hidden" name="_csrf" value="<?= \Session::csrfToken() ?>">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="modal fade" id="exportModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header"><h5 class="modal-title">Exportar PDF</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="form-check"><input class="form-check-input" type="checkbox" id="exPhotos"><label class="form-check-label" for="exPhotos">Incluir miniaturas de fotos</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" id="exLesionados" checked><label class="form-check-label" for="exLesionados">Columna de lesionados</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" id="exDanos" checked><label class="form-check-label" for="exDanos">Columna de daños</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" id="exTaller" checked><label class="form-check-label" for="exTaller">Taller asignado</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" id="exAseguradora" checked><label class="form-check-label" for="exAseguradora">Aseguradora</label></div>
            <div class="form-text">El PDF se abrirá con el cuadro de impresión del navegador</div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button class="btn btn-primary" id="btnExportPdf">Exportar</button>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.getElementById('btnExportPdf').addEventListener('click', function(){
        const params = new URLSearchParams(<?= json_encode($filters) ?>);
        if (document.getElementById('exPhotos').checked) params.set('include_photos','1');
        params.set('include_lesionados', document.getElementById('exLesionados').checked ? '1':'0');
        params.set('include_danos', document.getElementById('exDanos').checked ? '1':'0');
        params.set('include_taller', document.getElementById('exTaller').checked ? '1':'0');
        params.set('include_aseguradora', document.getElementById('exAseguradora').checked ? '1':'0');
        params.set('auto','1');
        const url = '/admin/reports/print?' + params.toString();
        window.open(url, '_blank');
        const modal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
        modal.hide();
      });
    </script>
  </div>
</div>
