<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../models/Incident.php';
require_once __DIR__ . '/../models/User.php';

class AdminController extends Controller {
  private PDO $db;
  public function __construct() { Session::start(); $this->db = Database::getConnection(); }
  public function dashboard(): void {
    Auth::requireAdmin();
    $inc = new Incident($this->db);
    $month = $this->input('month') ?: null;
    $stats = $inc->statsSummary($month);
    $statsRoutes = $inc->statsByRoute();
    $this->render('admin/dashboard', ['stats' => $stats, 'statsRoutes' => $statsRoutes]);
  }
  public function incidents(): void {
    Auth::requireAdmin();
    $filters = [
      'reporter_user_id' => $this->input('reporter_user_id') ? (int)$this->input('reporter_user_id') : null,
      'route_id' => $this->input('route_id') ? (int)$this->input('route_id') : null,
      'vehicle_id' => $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null,
      'vehicle_label_text' => $this->input('vehicle_label_text') ?: null,
      'from' => $this->input('from') ?: null,
      'to' => $this->input('to') ?: null,
    ];
    $inc = new Incident($this->db);
    $items = $inc->listAll($filters, 200);
    $users = $this->db->query('SELECT id,full_name FROM users WHERE role_id=2 ORDER BY full_name ASC')->fetchAll();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $this->render('admin/incidents', compact('items','users','routes','vehicles','filters'));
  }
  public function incidentDelete(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)$this->input('id',0);
    if ($id) {
      (new Incident($this->db))->delete($id);
    }
    $this->redirect('/admin/incidents');
  }
  public function drivers(): void {
    Auth::requireAdmin();
    $items = $this->db->query('SELECT u.id, u.full_name, u.email, u.phone, u.is_active, r.name AS route_name FROM users u LEFT JOIN routes r ON r.id=u.assigned_route_id WHERE u.role_id=2 ORDER BY u.full_name ASC')->fetchAll();
    $this->render('admin/drivers', ['items' => $items]);
  }
  public function driverView(): void {
    Auth::requireAdmin();
    $id = (int)$this->input('id',0);
    $st = $this->db->prepare('SELECT u.*, r.name as route_name, v.unit_label FROM users u LEFT JOIN routes r ON r.id=u.assigned_route_id LEFT JOIN vehicles v ON v.id=u.vehicle_id WHERE u.id=? LIMIT 1');
    $st->execute([$id]);
    $item = $st->fetch();
    if (!$item) { http_response_code(404); echo 'No encontrado'; return; }
    $this->render('admin/driver_profile', ['item' => $item]);
  }
  public function driverPhoto(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)$this->input('id',0);
    if ($id && isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
      if (!is_dir(__DIR__ . '/../../public/uploads')) { @mkdir(__DIR__ . '/../../public/uploads', 0775, true); }
      $tmp = $_FILES['photo']['tmp_name'];
      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
      $safe = 'profile_' . $id . '_' . uniqid() . '.' . $ext;
      $dest = __DIR__ . '/../../public/uploads/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $this->db->prepare('UPDATE users SET profile_photo_path=?, updated_at=NOW() WHERE id=?')->execute(['/uploads/' . $safe, $id]);
      }
    }
    $this->redirect('/admin/drivers/view?id=' . $id);
  }
  public function driverToggle(): void {
    Auth::requireAdmin();
    $id = (int)$this->input('id',0);
    if ($id) {
      $this->db->prepare('UPDATE users SET is_active = IF(is_active=1,0,1), updated_at=NOW() WHERE id=?')->execute([$id]);
    }
    $this->redirect('/admin/drivers');
  }
  public function usersIndex(): void {
    Auth::requireAdmin();
    $items = $this->db->query('SELECT id,full_name,email,phone,is_active FROM users WHERE role_id=2 ORDER BY full_name ASC')->fetchAll();
    $this->render('admin/users_index', ['items' => $items]);
  }
  public function usersNew(): void {
    Auth::requireAdmin();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $this->render('admin/users_form', ['routes' => $routes, 'vehicles' => $vehicles]);
  }
  public function usersCreate(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $full_name = trim((string)$this->input('full_name',''));
    $email = trim((string)$this->input('email',''));
    $age = $this->input('age') ? (int)$this->input('age') : null;
    $phone = trim((string)$this->input('phone',''));
    $assigned_route_id = $this->input('assigned_route_id') ? (int)$this->input('assigned_route_id') : null;
    $vehicle_id = $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null;
    $is_active = $this->input('is_active') ? 1 : 0;
    $driver_license_number = trim((string)$this->input('driver_license_number','')) ?: null;
    $vehicle_plate_text = trim((string)$this->input('vehicle_plate_text','')) ?: null;
    $vehicle_model_text = trim((string)$this->input('vehicle_model_text','')) ?: null;
    $pwd = (string)$this->input('password','');
    $pwd2 = (string)$this->input('password2','');
    $valid = strlen($pwd) >= 8 && preg_match('/[A-Z]/',$pwd) && preg_match('/[a-z]/',$pwd) && strpos($pwd,' ')===false;
    if (!$full_name || !$email || !$valid || $pwd !== $pwd2) {
      $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
      $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
      $this->render('admin/users_form', ['error' => 'Datos inválidos', 'routes' => $routes, 'vehicles' => $vehicles]);
      return;
    }
    $userModel = new User($this->db);
    if ($userModel->findByIdentity($email) || $userModel->findByIdentity($full_name)) {
      $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
      $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
      $this->render('admin/users_form', ['error' => 'Correo o usuario ya registrado', 'routes' => $routes, 'vehicles' => $vehicles]);
      return;
    }
    $id = $userModel->create([
      'role_id' => 2,
      'email' => $email,
      'username' => $full_name,
      'password_hash' => password_hash($pwd, PASSWORD_DEFAULT),
      'full_name' => $full_name,
      'age' => $age,
      'driver_license_number' => $driver_license_number,
      'assigned_route_id' => $assigned_route_id,
      'vehicle_id' => $vehicle_id,
      'vehicle_plate_text' => $vehicle_plate_text,
      'vehicle_model_text' => $vehicle_model_text,
      'phone' => $phone,
      'profile_photo_path' => null,
    ]);
    $this->db->prepare('UPDATE users SET is_active=? WHERE id=?')->execute([$is_active,$id]);
    $this->redirect('/admin/users');
  }
  public function usersEdit(): void {
    Auth::requireAdmin();
    $id = (int)$this->input('id',0);
    $st = $this->db->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
    $st->execute([$id]);
    $item = $st->fetch();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $this->render('admin/users_form', ['item' => $item, 'routes' => $routes, 'vehicles' => $vehicles]);
  }
  public function usersUpdate(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)$this->input('id',0);
    $full_name = trim((string)$this->input('full_name',''));
    $email = trim((string)$this->input('email',''));
    $age = $this->input('age') ? (int)$this->input('age') : null;
    $phone = trim((string)$this->input('phone',''));
    $assigned_route_id = $this->input('assigned_route_id') ? (int)$this->input('assigned_route_id') : null;
    $vehicle_id = $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null;
    $is_active = $this->input('is_active') ? 1 : 0;
    $driver_license_number = trim((string)$this->input('driver_license_number','')) ?: null;
    $vehicle_plate_text = trim((string)$this->input('vehicle_plate_text','')) ?: null;
    $vehicle_model_text = trim((string)$this->input('vehicle_model_text','')) ?: null;
    $pwd = (string)$this->input('password','');
    $this->db->prepare('UPDATE users SET full_name=?, email=?, age=?, driver_license_number=?, phone=?, assigned_route_id=?, vehicle_id=?, vehicle_plate_text=?, vehicle_model_text=?, is_active=?, updated_at=NOW() WHERE id=?')->execute([$full_name,$email,$age,$driver_license_number,$phone,$assigned_route_id,$vehicle_id,$vehicle_plate_text,$vehicle_model_text,$is_active,$id]);
    if ($pwd) $this->db->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?')->execute([password_hash($pwd, PASSWORD_DEFAULT), $id]);
    $this->redirect('/admin/users');
  }
  public function usersDelete(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $id = (int)$this->input('id',0);
    if ($id) {
      try {
        $this->db->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
      } catch (Throwable $e) {
        $this->db->prepare('UPDATE users SET is_active=0 WHERE id=?')->execute([$id]);
      }
    }
    $this->redirect('/admin/users');
  }
  public function seedDrivers(): void {
    Auth::requireAdmin();
    $names = [
      'ADRIAN VILLASECA SANCHEZ','ALEJANDRO ALEMAN MARTINEZ','ALEJANDRO CARLO NAVEDO RODRIGUEZ','ALEX URBANO VARGAS','ALBERTO POCEROS POZOZ','ANGEL DEL PINO TINOCO','ANTONIO BERNAL GARCIA','ANTONIO VICENTE VAZQUEZ','CONRADO DIAZ LEON','CRISTHIAN DE JESUS LUNA MORALES','DANIEL GONZALEZ REYES','DAVID TORRES NUÑEZ','EDEL GILBERT CRUZ','EDUARDO ACEVEDO MENDEZ','FERNANDO RAUL ALOR CARRASCO','FERNANDO SANTOS REYES','ISRAEL ANTONIO GALMICH','JACINTO MARTINEZ BARREIRO','JAIR GARCIA ASCENCIO','JAIRO DE JESUS LURIA MARTINEZ','JAVIER GARCIA CORTES','JESUS MANUEL AVILA PEÑA','JONATHAN URIEL ESCOBAR ROSAS','JOSE DE JESUS DUNGLADA ESTUDILLO','JOSE LUIS HERNANDEZ DOMINGUEZ','JUAN JAVIER ALOR','JUAN ROBERTO ANTONIO CORTES','LAURA BARAJAS MARTINEZ','LUIS ALBERTO MARES BALCAZAR','LUIS ALBERTO TORRES GONZALEZ','LUIS EFREN HERNANDEZ LUNA','LUIS FRANCISCO GONZALEZ HERNANDEZ','MIGUEL DE LA CRUZ LARA','MOISES ZAPET MEZO','OMAR REYES MATEO','PEDRO RAMOS HERNANDEZ','RAFAEL ADAN LOPEZ BAILON','RAFAEL ALBERTO HERNANDEZ HERNANDEZ','RAUL ROSALES MATA','ROBERTO JAUREGUI CAGAL','RODRIGO SANTIAGO GONZALEZ','RUBEN MATEO TORRES','SAMUEL ROSENDO JIMENEZ ESCOBAR','VICTOR MANUEL RODRIGUEZ TRIANA','WILLIAM SANDOVAL MATEO','WILLIAMS CASTELLANOS GUTIERREZ'
    ];
    $routeCount = (int)$this->db->query('SELECT COUNT(*) AS c FROM routes')->fetch()['c'];
    $userModel = new User($this->db);
    $created = 0;
    foreach ($names as $i => $full) {
      $num = $i + 1;
      $slug = strtolower(trim(preg_replace('/\\s+/', '.', iconv('UTF-8','ASCII//TRANSLIT',$full))));
      $email = $slug . $num . '@transporteschacalapa.com';
      if ($userModel->findByEmail($email)) { continue; }
      $routeId = ($num % $routeCount);
      if ($routeId === 0) $routeId = $routeCount;
      $id = $userModel->create([
        'role_id' => 2,
        'email' => $email,
        'username' => $full,
        'password_hash' => password_hash('Tc2026Temp!', PASSWORD_DEFAULT),
        'full_name' => $full,
        'age' => null,
        'assigned_route_id' => $routeId,
        'vehicle_id' => null,
        'vehicle_label_text' => null,
        'vehicle_plate_text' => null,
        'vehicle_model_text' => null,
        'phone' => null,
        'profile_photo_path' => null,
      ]);
      $created++;
    }
    echo 'Conductores creados: ' . $created;
  }
}
