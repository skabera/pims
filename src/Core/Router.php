<?php

namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve() {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        // Normalize base path handling for subdirectory deployment
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        $scriptDir = str_replace('\\', '/', $scriptDir); // Normalize slashes for Windows

        // Strip base path from request URI if present
        if ($scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
        }
        
        // Remove query string from path
        $position = strpos($path, '?');
        if ($position !== false) {
            $path = substr($path, 0, $position);
        }

        // Ensure path is valid for routing
        if ($path === '' || $path === false) {
            $path = '/';
        }
        if (strpos($path, '/') !== 0) {
            $path = '/' . $path;
        }

        // Simple matching
        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            // 404
            http_response_code(404);
            echo "Not Found";
            return;
        }

        if (is_string($callback)) {
            // "Controller@action" format
            $parts = explode('@', $callback);
            $controllerName = "App\\Controllers\\" . $parts[0];
            $action = $parts[1];
            
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $action)) {
                    call_user_func([$controller, $action]);
                } else {
                    echo "Method $action not found in controller $controllerName";
                }
            } else {
                echo "Controller $controllerName not found";
            }
        } else {
            call_user_func($callback);
        }
    }
}
