<?php
class Incident {
  private PDO $db;
  public function __construct(PDO $db) { $this->db = $db; }
  public function create(array $data): int {
    $st = $this->db->prepare('INSERT INTO incidents (reporter_user_id,conductor_license_text,date_time,vehicle_id,vehicle_label_text,route_id,other_vehicle_plate,other_vehicle_driver_name,other_vehicle_model,other_vehicle_phone,other_vehicle_insurer_id,other_vehicle_insurer_name,other_vehicle_policy_number,facts,location,injured_details,clinic_transfer_name,dispatched_vehicle_text,quoted_at_text,vehicle_responsible_name,injured_count,damages_details,workshop_id,workshop_name_text,insurance_intervention,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())');
    $st->execute([
      $data['reporter_user_id'],
      $data['conductor_license_text'] ?? null,
      $data['date_time'],
      $data['vehicle_id'] ?? null,
      $data['vehicle_label_text'] ?? null,
      $data['route_id'] ?? null,
      $data['other_vehicle_plate'] ?? null,
      $data['other_vehicle_driver_name'] ?? null,
      $data['other_vehicle_model'] ?? null,
      $data['other_vehicle_phone'] ?? null,
      $data['other_vehicle_insurer_id'] ?? null,
      $data['other_vehicle_insurer_name'] ?? null,
      $data['other_vehicle_policy_number'] ?? null,
      $data['facts'],
      $data['location'] ?? null,
      $data['injured_details'] ?? null,
      $data['clinic_transfer_name'] ?? null,
      $data['dispatched_vehicle_text'] ?? null,
      $data['quoted_at_text'] ?? null,
      $data['vehicle_responsible_name'] ?? null,
      $data['injured_count'] ?? 0,
      $data['damages_details'] ?? null,
      $data['workshop_id'] ?? null,
      $data['workshop_name_text'] ?? null,
      $data['insurance_intervention'] ?? 0,
      'submitted',
    ]);
    return (int)$this->db->lastInsertId();
  }
  public function listPhotos(int $incidentId): array {
    $st = $this->db->prepare('SELECT file_path FROM incident_photos WHERE incident_id=? ORDER BY id ASC');
    $st->execute([$incidentId]);
    return $st->fetchAll();
  }
  public function statsByRoute(): array {
    $sql = 'SELECT r.name as route, COUNT(*) as c FROM incidents i LEFT JOIN routes r ON r.id=i.route_id GROUP BY r.name ORDER BY c DESC';
    return $this->db->query($sql)->fetchAll();
  }
  public function addPhoto(int $incidentId, int $userId, string $path): void {
    $st = $this->db->prepare('INSERT INTO incident_photos (incident_id,file_path,uploaded_by_user_id,created_at) VALUES (?,?,?,NOW())');
    $st->execute([$incidentId, $path, $userId]);
  }
  public function listByReporter(int $userId, int $limit = 50): array {
    $st = $this->db->prepare('SELECT i.*, v.unit_label, r.name as route_name, (SELECT COUNT(*) FROM incident_photos p WHERE p.incident_id=i.id) AS photo_count FROM incidents i LEFT JOIN vehicles v ON v.id=i.vehicle_id LEFT JOIN routes r ON r.id=i.route_id WHERE i.reporter_user_id=? ORDER BY i.created_at DESC LIMIT ?');
    $st->execute([$userId, $limit]);
    return $st->fetchAll();
  }
  public function listAll(array $filters = [], int $limit = 100): array {
    $sql = 'SELECT i.*, u.full_name as reporter_name, v.unit_label, r.name as route_name, (SELECT COUNT(*) FROM incident_photos p WHERE p.incident_id=i.id) AS photo_count FROM incidents i LEFT JOIN users u ON u.id=i.reporter_user_id LEFT JOIN vehicles v ON v.id=i.vehicle_id LEFT JOIN routes r ON r.id=i.route_id WHERE 1=1';
    $params = [];
    if (!empty($filters['reporter_user_id'])) { $sql .= ' AND i.reporter_user_id=?'; $params[] = (int)$filters['reporter_user_id']; }
    if (!empty($filters['route_id'])) { $sql .= ' AND i.route_id=?'; $params[] = (int)$filters['route_id']; }
    if (!empty($filters['vehicle_id'])) { $sql .= ' AND i.vehicle_id=?'; $params[] = (int)$filters['vehicle_id']; }
    if (!empty($filters['vehicle_label_text'])) { $sql .= ' AND i.vehicle_label_text LIKE ?'; $params[] = '%' . $filters['vehicle_label_text'] . '%'; }
    if (!empty($filters['from'])) { $sql .= ' AND i.date_time>=?'; $params[] = $filters['from']; }
    if (!empty($filters['to'])) { $sql .= ' AND i.date_time<=?'; $params[] = $filters['to']; }
    $sql .= ' ORDER BY i.date_time DESC LIMIT ?';
    $params[] = $limit;
    $st = $this->db->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }
  public function get(int $id): ?array {
    $st = $this->db->prepare('SELECT i.*, u.full_name as reporter_name, v.unit_label, r.name as route_name, w.name as workshop_name FROM incidents i LEFT JOIN users u ON u.id=i.reporter_user_id LEFT JOIN vehicles v ON v.id=i.vehicle_id LEFT JOIN routes r ON r.id=i.route_id LEFT JOIN workshops w ON w.id=i.workshop_id WHERE i.id=? LIMIT 1');
    $st->execute([$id]);
    $row = $st->fetch();
    return $row ?: null;
  }
  public function delete(int $id): void {
    $st = $this->db->prepare('DELETE FROM incidents WHERE id=?');
    $st->execute([$id]);
  }
  public function statsSummary(string $month = null): array {
    $weekly = $this->db->query('SELECT COUNT(*) AS c FROM incidents WHERE YEARWEEK(date_time,1)=YEARWEEK(CURDATE(),1)')->fetch()['c'];
    $monthly = $this->db->query('SELECT COUNT(*) AS c FROM incidents WHERE YEAR(date_time)=YEAR(CURDATE()) AND MONTH(date_time)=MONTH(CURDATE())')->fetch()['c'];
    $yearly = $this->db->query('SELECT COUNT(*) AS c FROM incidents WHERE YEAR(date_time)=YEAR(CURDATE())')->fetch()['c'];
    $byMonth = $this->db->query('SELECT DATE_FORMAT(date_time, "%Y-%m") AS m, COUNT(*) AS c FROM incidents WHERE date_time>=DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY m ORDER BY m ASC')->fetchAll();
    $dailyWeek = $this->db->query('SELECT DATE(date_time) AS d, COUNT(*) AS c FROM incidents WHERE YEARWEEK(date_time,1)=YEARWEEK(CURDATE(),1) GROUP BY d ORDER BY d ASC')->fetchAll();
    $monthRef = $month ?: date('Y-m');
    $monthlyDays = $this->db->prepare('SELECT DATE(date_time) AS d, COUNT(*) AS c FROM incidents WHERE DATE_FORMAT(date_time, "%Y-%m")=? GROUP BY d ORDER BY d ASC');
    $monthlyDays->execute([$monthRef]);
    $monthlyDays = $monthlyDays->fetchAll();
    return ['weekly' => (int)$weekly, 'monthly' => (int)$monthly, 'yearly' => (int)$yearly, 'byMonth' => $byMonth, 'dailyWeek' => $dailyWeek, 'monthlyDays' => $monthlyDays, 'monthRef' => $monthRef];
  }
}
