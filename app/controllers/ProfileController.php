<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Auth.php';
class ProfileController extends Controller {
  private PDO $db;
  public function __construct() { Session::start(); $this->db = Database::getConnection(); }
  public function show(): void {
    Auth::requireLogin();
    $id = (int)Session::get('user_id');
    $st = $this->db->prepare('SELECT u.*, r.name as route_name, v.unit_label FROM users u LEFT JOIN routes r ON r.id=u.assigned_route_id LEFT JOIN vehicles v ON v.id=u.vehicle_id WHERE u.id=? LIMIT 1');
    $st->execute([$id]);
    $item = $st->fetch();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $this->render('profile/index', ['item' => $item, 'routes' => $routes, 'vehicles' => $vehicles]);
  }
  public function update(): void {
    Auth::requireLogin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)Session::get('user_id');
    $full_name = trim((string)$this->input('full_name',''));
    $phone = trim((string)$this->input('phone',''));
    $age = $this->input('age') ? (int)$this->input('age') : null;
    $driver_license_number = trim((string)$this->input('driver_license_number','')) ?: null;
    $assigned_route_id = $this->input('assigned_route_id') ? (int)$this->input('assigned_route_id') : null;
    $vehicle_id = $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null;
    $vehicle_label_text = trim((string)$this->input('vehicle_label_text','')) ?: null;
    $vehicle_plate_text = trim((string)$this->input('vehicle_plate_text','')) ?: null;
    $vehicle_model_text = trim((string)$this->input('vehicle_model_text','')) ?: null;
    $this->db->prepare('UPDATE users SET full_name=?, phone=?, age=?, driver_license_number=?, assigned_route_id=?, vehicle_id=?, vehicle_label_text=?, vehicle_plate_text=?, vehicle_model_text=?, updated_at=NOW() WHERE id=?')->execute([$full_name,$phone,$age,$driver_license_number,$assigned_route_id,$vehicle_id,$vehicle_label_text,$vehicle_plate_text,$vehicle_model_text,$id]);
    $this->redirect('/profile');
  }
  public function photo(): void {
    Auth::requireLogin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)Session::get('user_id');
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
      if (!is_dir(__DIR__ . '/../../public/uploads')) { @mkdir(__DIR__ . '/../../public/uploads', 0775, true); }
      $tmp = $_FILES['photo']['tmp_name'];
      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
      $safe = 'profile_' . $id . '_' . uniqid() . '.' . $ext;
      $dest = __DIR__ . '/../../public/uploads/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        Database::getConnection()->prepare('UPDATE users SET profile_photo_path=?, updated_at=NOW() WHERE id=?')->execute(['/uploads/' . $safe, $id]);
      }
    }
    $this->redirect('/profile');
  }
  public function password(): void {
    Auth::requireLogin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)Session::get('user_id');
    $current = (string)$this->input('current_password','');
    $password = (string)$this->input('password','');
    $password2 = (string)$this->input('password2','');
    $valid = strlen($password) >= 8 && preg_match('/[A-Z]/',$password) && preg_match('/[a-z]/',$password) && strpos($password,' ')===false;
    $st = $this->db->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
    $st->execute([$id]);
    $user = $st->fetch();
    if (!$user || !password_verify($current, $user['password_hash'])) {
      $errorPwd = 'La contraseña actual es incorrecta';
    } elseif ($password !== $password2 || !$valid) {
      $errorPwd = 'La nueva contraseña no cumple la política o no coincide';
    } else {
      $this->db->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?')->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
      $msgPwd = 'Contraseña actualizada';
    }
    $st = $this->db->prepare('SELECT u.*, r.name as route_name, v.unit_label FROM users u LEFT JOIN routes r ON r.id=u.assigned_route_id LEFT JOIN vehicles v ON v.id=u.vehicle_id WHERE u.id=? LIMIT 1');
    $st->execute([$id]);
    $item = $st->fetch();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $this->render('profile/index', ['item' => $item, 'routes' => $routes, 'vehicles' => $vehicles, 'errorPwd' => $errorPwd ?? null, 'msgPwd' => $msgPwd ?? null]);
  }
}
