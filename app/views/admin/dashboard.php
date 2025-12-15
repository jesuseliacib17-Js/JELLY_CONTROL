<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <h6>Incidencias Semanales</h6>
        <div class="display-6"><?= (int)$stats['weekly'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <h6>Incidencias Mensuales</h6>
        <div class="display-6"><?= (int)$stats['monthly'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <h6>Incidencias Anuales</h6>
        <div class="display-6"><?= (int)$stats['yearly'] ?></div>
      </div>
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-body">
    <h5 class="card-title">Incidencias por mes</h5>
    <canvas id="chartByMonth" height="90"></canvas>
  </div>
</div>
<div class="card mt-3">
  <div class="card-body">
    <h5 class="card-title">Incidencias por ruta</h5>
    <canvas id="chartByRoute" height="110"></canvas>
  </div>
  <div class="card-footer">
    <small>Rutas disponibles: <?= count($statsRoutes) ?></small>
  </div>
</div>
<div class="card mt-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Diario (semana actual) y corte mensual</h5>
      <form class="d-flex align-items-center" method="get" action="/admin/dashboard">
        <input type="month" class="form-control form-control-sm me-2" name="month" value="<?= htmlspecialchars($stats['monthRef'], ENT_QUOTES, 'UTF-8') ?>">
        <button class="btn btn-sm btn-primary" type="submit">Aplicar</button>
      </form>
    </div>
    <div class="row mt-3">
      <div class="col-md-6"><canvas id="chartDailyWeek" height="90"></canvas></div>
      <div class="col-md-6"><canvas id="chartMonthlyDays" height="90"></canvas></div>
    </div>
  </div>
  <div class="card-footer">
    <small>Mes seleccionado: <?= htmlspecialchars($stats['monthRef'], ENT_QUOTES, 'UTF-8') ?></small>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  const labels = <?= json_encode(array_map(fn($x) => $x['m'], $stats['byMonth'])) ?>;
  const data = <?= json_encode(array_map(fn($x) => (int)$x['c'], $stats['byMonth'])) ?>;
  const ctx = document.getElementById('chartByMonth');
  new Chart(ctx, { type: 'bar', data: { labels, datasets: [{ label: 'Incidencias', data, backgroundColor: '#0d6efd' }] }, options: { responsive: true, interaction: { mode: 'nearest', intersect: false }, scales: { y: { beginAtZero: true }}}});
  const rLabels = <?= json_encode(array_map(fn($x) => $x['route'] ?? 'Sin ruta', $statsRoutes)) ?>;
  const rData = <?= json_encode(array_map(fn($x) => (int)$x['c'], $statsRoutes)) ?>;
  const ctx2 = document.getElementById('chartByRoute');
  new Chart(ctx2, { type: 'bar', data: { labels: rLabels, datasets: [{ label: 'Por ruta', data: rData, backgroundColor: '#113455' }] }, options: { indexAxis: 'y', responsive: true, interaction: { mode: 'nearest', intersect: false }, scales: { x: { beginAtZero: true }}}});
  const dLabels = <?= json_encode(array_map(fn($x) => $x['d'], $stats['dailyWeek'])) ?>;
  const dData = <?= json_encode(array_map(fn($x) => (int)$x['c'], $stats['dailyWeek'])) ?>;
  new Chart(document.getElementById('chartDailyWeek'), { type: 'line', data: { labels: dLabels, datasets: [{ label: 'Diario semana', data: dData, borderColor: '#0d6efd', tension: .3 }] }, options: { responsive: true, interaction: { mode: 'nearest', intersect: false } }});
  const mLabels = <?= json_encode(array_map(fn($x) => $x['d'], $stats['monthlyDays'])) ?>;
  const mData = <?= json_encode(array_map(fn($x) => (int)$x['c'], $stats['monthlyDays'])) ?>;
  new Chart(document.getElementById('chartMonthlyDays'), { type: 'line', data: { labels: mLabels, datasets: [{ label: 'Corte mensual', data: mData, borderColor: '#113455', tension: .3 }] }, options: { responsive: true, interaction: { mode: 'nearest', intersect: false } }});
</script>
