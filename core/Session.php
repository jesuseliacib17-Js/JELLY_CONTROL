<?php
class Session {
  public static function start(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  }
  public static function set(string $key, mixed $value): void {
    $_SESSION[$key] = $value;
  }
  public static function get(string $key, mixed $default = null): mixed {
    return $_SESSION[$key] ?? $default;
  }
  public static function remove(string $key): void {
    unset($_SESSION[$key]);
  }
  public static function regenerate(): void {
    session_regenerate_id(true);
  }
  public static function csrfToken(): string {
    self::start();
    if (!isset($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
  }
  public static function verifyCsrf(string $token): bool {
    self::start();
    return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
  }
}
