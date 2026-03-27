<?php
/**
 * Router class for handling HTTP requests
 */

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function put($path, $callback) {
        $this->routes['PUT'][$path] = $callback;
    }

    public function delete($path, $callback) {
        $this->routes['DELETE'][$path] = $callback;
    }

    public function dispatch($method, $uri) {
        // Parse URI
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Check for exact match first
        if (isset($this->routes[$method][$path])) {
            call_user_func($this->routes[$method][$path]);
            return;
        }

        // Check for parameterized routes
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            if ($this->matchRoute($route, $path, $params)) {
                call_user_func_array($callback, $params);
                return;
            }
        }

        // Not found
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Route not found'
        ]);
    }

    private function matchRoute($route, $path, &$params) {
        $pattern = preg_replace('/:(\w+)/', '(?P<$1>[^/]+)', $route);
        $pattern = "#^{$pattern}$#";

        if (preg_match($pattern, $path, $matches)) {
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return true;
        }

        return false;
    }
}
?>
