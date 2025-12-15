<?php
class Router {
  private array $routes = ['GET' => [], 'POST' => []];
  public function get(string $path, callable $handler): void {
    $this->routes['GET'][$path] = $handler;
  }
  public function post(string $path, callable $handler): void {
    $this->routes['POST'][$path] = $handler;
  }
  public function dispatch(string $baseUrl = '/'): void {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    if ($baseUrl !== '/' && str_starts_with($uri, $baseUrl)) $uri = substr($uri, strlen($baseUrl));
    $path = strtok($uri, '?') ?: '/';
    $handler = $this->routes[$method][$path] ?? null;
    if (!$handler) {
      http_response_code(404);
      echo '404';
      return;
    }
    $handler();
  }
}
