<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
  private ?PDO $db = null;
  public function __construct() {
    Session::start();
  }
  public function showLogin(): void {
    if (Session::get('user_id')) $this->redirect('/'); 
    $this->render('auth/login', []);
  }
  public function login(): void {
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $identity = trim((string)$this->input('email',''));
    $password = (string)$this->input('password','');
    try {
      $db = $this->db ?? Database::getConnection();
      $userModel = new User($db);
      $user = $userModel->findByIdentity($identity);
    } catch (Throwable $e) {
      $error = 'Servicio de base de datos no disponible';
      $this->render('auth/login', ['error' => $error]);
      return;
    }
    if (!$user || !password_verify($password, $user['password_hash']) || !$user['is_active']) {
      $error = 'Credenciales inválidas';
      $this->render('auth/login', ['error' => $error]);
      return;
    }
    Session::regenerate();
    Session::set('user_id', $user['id']);
    Session::set('role_id', $user['role_id']);
    $this->redirect('/');
  }
  public function showRegister(): void {
    if (Session::get('user_id')) $this->redirect('/'); 
    try {
      $db = $this->db ?? Database::getConnection();
      $roles = $db->query('SELECT id,name FROM roles ORDER BY id ASC')->fetchAll();
      $routes = $db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    } catch (Throwable $e) {
      $this->render('auth/login', ['error' => 'Servicio de base de datos no disponible']);
      return;
    }
    $this->render('auth/register', ['roles' => $roles, 'routes' => $routes]);
  }
  public function register(): void {
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $email = trim((string)$this->input('email',''));
    $full_name = trim((string)$this->input('full_name',''));
    $username = $full_name;
    $age = (int)$this->input('age',0);
    $driver_license_number = trim((string)$this->input('driver_license_number','')) ?: null;
    $role_id = (int)$this->input('role_id',0);
    $route_id = $this->input('assigned_route_id') ? (int)$this->input('assigned_route_id') : null;
    $vehicle_id = null;
    $vehicle_label_text = trim((string)$this->input('vehicle_label_text','')) ?: null;
    $phone = trim((string)$this->input('phone',''));
    $vehicle_plate_text = trim((string)$this->input('vehicle_plate_text','')) ?: null;
    $vehicle_model_text = trim((string)$this->input('vehicle_model_text','')) ?: null;
    $password = (string)$this->input('password','');
    $password2 = (string)$this->input('password2','');
    $validPw = strlen($password) >= 8 && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && strpos($password, ' ') === false;
    if ($password !== $password2 || !$validPw || !$email || !$full_name || !$role_id) {
      $error = 'Datos inválidos: contraseña mínima 8, sin espacios, con mayúsculas y minúsculas';
      $db = $this->db ?? Database::getConnection();
      $roles = $db->query('SELECT id,name FROM roles ORDER BY id ASC')->fetchAll();
      $routes = $db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
      $this->render('auth/register', ['error' => $error, 'roles' => $roles, 'routes' => $routes]);
      return;
    }
    $db = $this->db ?? Database::getConnection();
    $userModel = new User($db);
    if ($userModel->findByIdentity($email) || $userModel->findByIdentity($username)) {
      $error = 'Correo o usuario ya registrado';
      $roles = $db->query('SELECT id,name FROM roles ORDER BY id ASC')->fetchAll();
      $routes = $db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
      $this->render('auth/register', ['error' => $error, 'roles' => $roles, 'routes' => $routes]);
      return;
    }
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $userId = $userModel->create([
      'role_id' => $role_id,
      'email' => $email,
      'username' => $username,
      'password_hash' => $password_hash,
      'full_name' => $full_name,
      'age' => $age ?: null,
      'driver_license_number' => $driver_license_number,
      'assigned_route_id' => $route_id,
      'vehicle_id' => $vehicle_id,
      'vehicle_label_text' => $vehicle_label_text,
      'vehicle_plate_text' => $vehicle_plate_text,
      'vehicle_model_text' => $vehicle_model_text,
      'phone' => $phone ?: null,
      'profile_photo_path' => null,
    ]);
    Session::regenerate();
    Session::set('user_id', $userId);
    Session::set('role_id', $role_id);
    $this->redirect('/');
  }
  public function logout(): void {
    Session::start();
    $_SESSION = [];
    Session::regenerate();
    $this->redirect('/login');
  }
}
