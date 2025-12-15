<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/User.php';

class PasswordResetController extends Controller {
  public function showRequest(): void {
    $this->render('auth/forgot', []);
  }
  public function request(): void {
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $email = trim((string)$this->input('email',''));
    if (!$email) { $this->render('auth/forgot', ['msg' => 'Ingresa tu correo']); return; }
    $db = Database::getConnection();
    $userModel = new User($db);
    $user = $userModel->findByEmail($email);
    if (!$user) { $this->render('auth/forgot', ['msg' => 'Si el correo existe, se enviará una clave provisional']); return; }
    $token = $this->generateCode();
    $db->prepare('INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 30 MINUTE))')->execute([(int)$user['id'], $token]);
    $this->render('auth/forgot', ['msg' => 'Tu código provisional es: ' . $token . '. Úsalo en Restablecer contraseña dentro de 30 minutos.']);
  }
  public function showReset(): void {
    $this->render('auth/reset', []);
  }
  public function reset(): void {
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $email = trim((string)$this->input('email',''));
    $code = trim((string)$this->input('code',''));
    $password = (string)$this->input('password','');
    $password2 = (string)$this->input('password2','');
    $valid = strlen($password) >= 8 && preg_match('/[A-Z]/',$password) && preg_match('/[a-z]/',$password) && strpos($password,' ')===false;
    if ($password !== $password2 || !$valid) { $this->render('auth/reset', ['error' => 'Contraseña inválida']); return; }
    $db = Database::getConnection();
    $user = (new User($db))->findByEmail($email);
    if (!$user) { $this->render('auth/reset', ['error' => 'Correo no encontrado']); return; }
    $st = $db->prepare('SELECT * FROM password_reset_tokens WHERE user_id=? AND token=? AND expires_at>NOW() LIMIT 1');
    $st->execute([(int)$user['id'], $code]);
    $tok = $st->fetch();
    if (!$tok) { $this->render('auth/reset', ['error' => 'Código inválido o expirado']); return; }
    $db->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?')->execute([password_hash($password, PASSWORD_DEFAULT), (int)$user['id']]);
    $db->prepare('DELETE FROM password_reset_tokens WHERE user_id=?')->execute([(int)$user['id']]);
    $this->render('auth/reset', ['error' => 'Contraseña actualizada']);
  }
  private function generateCode(): string {
    $code = '';
    for ($i=0; $i<6; $i++) $code .= (string)random_int(0,9);
    return $code;
  }
}
