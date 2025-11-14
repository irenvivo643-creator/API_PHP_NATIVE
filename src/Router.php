<?php
namespace Src;

class Router {
    private $routes = [];

    public function add(string $method, string $path, callable $callback): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => '/' . trim($path, '/'),
            'callback' => $callback
        ];
    }

    public function run(): void {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Hapus base path (folder project)
        $base = '/iren-api-php-native/public';
        $uri = preg_replace('#^' . preg_quote($base) . '#', '', $uri);
        if ($uri === '') $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                call_user_func($route['callback']);
                return;
            }
        }

        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Route not found', 'uri' => $uri]);
    }
}
