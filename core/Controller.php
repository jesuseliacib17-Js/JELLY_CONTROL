<?php
class Controller {
  protected function render(string $view, array $params = []): void {
    extract($params);
    $viewFile = __DIR__ . '/../app/views/' . $view . '.php';
    $layout = __DIR__ . '/../app/views/layouts/main.php';
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require $layout;
  }
  protected function redirect(string $to): void {
    header('Location: ' . $to);
    exit;
  }
  protected function input(string $key, mixed $default = null): mixed {
    return $_POST[$key] ?? $_GET[$key] ?? $default;
  }
  protected function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
  }
}
