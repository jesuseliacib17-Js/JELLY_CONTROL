<?php $item = $item ?? []; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Reporte <?= (int)$item['id'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {.no-print{display:none}}
    .header { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
    .header img { height:48px }
  </style>
</head>
<body class="p-4">
  <div class="header">
    <img src="/assets/img/logo.png" alt="Logo">
    <div>
      <h5 class="mb-0">Transportes Chacalapa - JELLY CONTROL</h5>
      <small>Fecha de generación: <?= date('Y-m-d H:i') ?></small>
    </div>
  </div>
  <h6 class="mb-3">Reporte #<?= (int)$item['id'] ?></h6>
  <table class="table table-sm">
    <tr><th>Fecha y hora</th><td><?= htmlspecialchars($item['date_time'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Licencia del conductor</th><td><?= htmlspecialchars($item['conductor_license_text'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Conductor</th><td><?= htmlspecialchars($item['reporter_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Ruta</th><td><?= htmlspecialchars($item['route_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Unidad</th><td><?= htmlspecialchars($item['unit_label'] ?? ($item['vehicle_label_text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Lugar</th><td><?= htmlspecialchars($item['location'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Hechos</th><td><?= nl2br(htmlspecialchars($item['facts'], ENT_QUOTES, 'UTF-8')) ?></td></tr>
    <tr><th>Lesionados</th><td><?= (int)($item['injured_count'] ?? 0) ?> <?= htmlspecialchars($item['injured_details'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Clínica de traslado</th><td><?= htmlspecialchars($item['clinic_transfer_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Vehículo que se envió</th><td><?= htmlspecialchars($item['dispatched_vehicle_text'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Cotizado en</th><td><?= htmlspecialchars($item['quoted_at_text'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Responsable del vehículo</th><td><?= htmlspecialchars($item['vehicle_responsible_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Daños</th><td><?= nl2br(htmlspecialchars($item['damages_details'] ?? '', ENT_QUOTES, 'UTF-8')) ?></td></tr>
    <tr><th>Taller</th><td><?= htmlspecialchars($item['workshop_name_text'] ?? ($item['workshop_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Seguro</th><td><?= !empty($item['insurance_intervention']) ? 'Sí' : 'No' ?></td></tr>
  </table>
  <?php if (!empty($item['digital_signature_path'])): ?>
    <div class="mb-3">
      <div><strong>Firma del conductor</strong></div>
      <img src="<?= htmlspecialchars($item['digital_signature_path'], ENT_QUOTES, 'UTF-8') ?>" alt="Firma" style="max-height:120px">
    </div>
  <?php endif; ?>
  <?php if (!empty($photos)): ?>
    <div class="mb-3">
      <div><strong>Evidencias fotográficas</strong></div>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($photos as $p): ?>
          <img src="<?= htmlspecialchars($p['file_path'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto" style="height:90px">
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
  <button class="btn btn-primary no-print" onclick="window.print()">Imprimir</button>
</body>
</html>
