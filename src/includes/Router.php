<?php
namespace Includes;

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH); // Remove query strings

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $path => $callback) {
            // Simple dynamic param matching: /tickets/edit/{id}
            $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_\-]+)', $path);
            if (preg_match("#^$pattern$#", $uri, $matches)) {
                array_shift($matches); // remove full match
                if (is_array($callback)) {
                    call_user_func_array($callback, $matches);
                } else {
                    call_user_func_array($callback, $matches);
                }
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
