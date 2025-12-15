<?php
class Auth {
  public static function requireLogin(): void {
    Session::start();
    if (!Session::get('user_id')) {
      header('Location: /login');
      exit;
    }
  }
  public static function role(): ?int {
    Session::start();
    $rid = Session::get('role_id');
    return $rid ? (int)$rid : null;
  }
  public static function isAdmin(): bool {
    return self::role() === 1; 
  }
  public static function isConductor(): bool {
    return self::role() === 2;
  }
  public static function requireAdmin(): void {
    self::requireLogin();
    if (!self::isAdmin()) {
      http_response_code(403);
      echo 'Acceso denegado';
      exit;
    }
  }
  public static function requireConductor(): void {
    self::requireLogin();
    if (!self::isConductor()) {
      http_response_code(403);
      echo 'Acceso denegado';
      exit;
    }
  }
}
