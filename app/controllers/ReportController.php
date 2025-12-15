<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Auth.php';

class ReportController extends Controller {
  private PDO $db;
  public function __construct() { Session::start(); $this->db = Database::getConnection(); }
  private function buildQuery(array $filters): array {
    $sql = 'SELECT i.id, i.date_time, u.full_name as conductor, v.unit_label as unidad, r.name as ruta, i.facts, i.location, i.injured_count, i.insurance_intervention, i.workshop_name_text, i.other_vehicle_insurer_name, i.damages_details, i.injured_details FROM incidents i LEFT JOIN users u ON u.id=i.reporter_user_id LEFT JOIN vehicles v ON v.id=i.vehicle_id LEFT JOIN routes r ON r.id=i.route_id WHERE 1=1';
    $params = [];
    if (!empty($filters['reporter_user_id'])) { $sql .= ' AND i.reporter_user_id=?'; $params[] = (int)$filters['reporter_user_id']; }
    if (!empty($filters['route_id'])) { $sql .= ' AND i.route_id=?'; $params[] = (int)$filters['route_id']; }
    if (!empty($filters['vehicle_id'])) { $sql .= ' AND i.vehicle_id=?'; $params[] = (int)$filters['vehicle_id']; }
    if (!empty($filters['vehicle_label_text'])) { $sql .= ' OR i.vehicle_label_text LIKE ?'; $params[] = '%' . $filters['vehicle_label_text'] . '%'; }
    if (!empty($filters['from'])) { $sql .= ' AND i.date_time>=?'; $params[] = $filters['from']; }
    if (!empty($filters['to'])) { $sql .= ' AND i.date_time<=?'; $params[] = $filters['to']; }
    $sql .= ' ORDER BY i.date_time DESC';
    return [$sql, $params];
  }
  public function csv(): void {
    Auth::requireAdmin();
    $filters = [
      'reporter_user_id' => $_GET['reporter_user_id'] ?? null,
      'route_id' => $_GET['route_id'] ?? null,
      'vehicle_id' => $_GET['vehicle_id'] ?? null,
      'from' => $_GET['from'] ?? null,
      'to' => $_GET['to'] ?? null,
    ];
    [$sql,$params] = $this->buildQuery($filters);
    $st = $this->db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="incidencias.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Fecha','Conductor','Unidad','Ruta','Hechos','Lugar','Lesionados','Seguro']);
    foreach ($rows as $r) fputcsv($out, [$r['id'],$r['date_time'],$r['conductor'],$r['unidad'],$r['ruta'],$r['facts'],$r['location'],$r['injured_count'],$r['insurance_intervention']?'Sí':'No']);
    fclose($out);
    exit;
  }
  public function doc(): void {
    Auth::requireAdmin();
    $filters = [
      'reporter_user_id' => $_GET['reporter_user_id'] ?? null,
      'route_id' => $_GET['route_id'] ?? null,
      'vehicle_id' => $_GET['vehicle_id'] ?? null,
      'from' => $_GET['from'] ?? null,
      'to' => $_GET['to'] ?? null,
    ];
    [$sql,$params] = $this->buildQuery($filters);
    $st = $this->db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();
    header('Content-Type: application/msword');
    header('Content-Disposition: attachment; filename="incidencias.doc"');
    echo '<html><head><meta charset="utf-8"></head><body>';
    echo '<h2>Transportes Chacalapa - JELLY CONTROL</h2>';
    echo '<p>Fecha de generación: ' . date('Y-m-d H:i') . '</p>';
    echo '<table border="1" cellpadding="5" cellspacing="0"><tr><th>ID</th><th>Fecha</th><th>Conductor</th><th>Unidad</th><th>Ruta</th><th>Hechos</th><th>Lugar</th><th>Lesionados</th><th>Seguro</th></tr>';
    foreach ($rows as $r) {
      echo '<tr><td>'.$r['id'].'</td><td>'.$r['date_time'].'</td><td>'.$this->e($r['conductor']).'</td><td>'.$this->e($r['unidad']).'</td><td>'.$this->e($r['ruta']).'</td><td>'.$this->e($r['facts']).'</td><td>'.$this->e($r['location']).'</td><td>'.$r['injured_count'].'</td><td>'.($r['insurance_intervention']?'Sí':'No').'</td></tr>';
    }
    echo '</table></body></html>';
    exit;
  }
  public function print(): void {
    Auth::requireAdmin();
    $filters = [
      'reporter_user_id' => $_GET['reporter_user_id'] ?? null,
      'route_id' => $_GET['route_id'] ?? null,
      'vehicle_id' => $_GET['vehicle_id'] ?? null,
      'vehicle_label_text' => $_GET['vehicle_label_text'] ?? null,
      'from' => $_GET['from'] ?? null,
      'to' => $_GET['to'] ?? null,
    ];
    [$sql,$params] = $this->buildQuery($filters);
    $st = $this->db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();
    $incPhotos = !empty($_GET['include_photos']);
    $incLes = ($_GET['include_lesionados'] ?? '1') === '1';
    $incDanos = ($_GET['include_danos'] ?? '1') === '1';
    $incTaller = ($_GET['include_taller'] ?? '1') === '1';
    $incAseg = ($_GET['include_aseguradora'] ?? '1') === '1';
    $auto = !empty($_GET['auto']);
    echo '<html><head><meta charset="utf-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>@media print {.no-print{display:none}}</style></head><body class="p-4">';
    echo '<div class="d-flex align-items-center mb-3"><img src="/assets/img/logo.png" style="height:48px" class="me-2"><div><h5 class="mb-0">Transportes Chacalapa - JELLY CONTROL</h5><small>Fecha: ' . date('Y-m-d H:i') . '</small></div></div>';
    echo '<table class="table table-sm"><thead><tr><th>ID</th><th>Fecha</th><th>Conductor</th><th>Unidad</th><th>Ruta</th><th>Lugar</th>' . ($incLes?'<th>Lesionados</th>':'') . ($incAseg?'<th>Aseguradora</th>':'') . ($incTaller?'<th>Taller</th>':'') . ($incDanos?'<th>Daños</th>':'') . '<th>Seguro</th></tr></thead><tbody>';
    foreach ($rows as $r) {
      echo '<tr><td>'.$r['id'].'</td><td>'.$r['date_time'].'</td><td>'.$this->e($r['conductor']).'</td><td>'.$this->e($r['unidad']).'</td><td>'.$this->e($r['ruta']).'</td><td>'.$this->e($r['location']).'</td>';
      if ($incLes) echo '<td>'.$this->e(($r['injured_details'] ?? '')).' ('.$r['injured_count'].')</td>';
      if ($incAseg) echo '<td>'.$this->e(($r['other_vehicle_insurer_name'] ?? '')).'</td>';
      if ($incTaller) echo '<td>'.$this->e(($r['workshop_name_text'] ?? '')).'</td>';
      if ($incDanos) echo '<td>'.$this->e(($r['damages_details'] ?? '')).'</td>';
      echo '<td>'.($r['insurance_intervention']?'Sí':'No').'</td></tr>';
    }
    echo '</tbody></table><button class="btn btn-primary no-print" onclick="window.print()">Imprimir</button></body></html>';
    if ($auto) {
      echo '<script>window.print()</script>';
    }
    exit;
  }
}
