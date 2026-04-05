<?php

namespace App\Core;

class Router implements RoutingInterface
{
    private array $routes = [];

    public function get(string $path, callable|array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, callable|array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Normalize path (handle trailing slashes)
        $path = rtrim($path, '/') ?: '/';

        if (isset($this->routes[$method][$path])) {
            $action = $this->routes[$method][$path];

            if (is_callable($action)) {
                call_user_func($action);
            } elseif (is_array($action)) {
                [$controllerName, $methodName] = $action;
                $controller = new $controllerName();
                $controller->$methodName();
            }
        } else {
            // 404
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            echo "<p>Path: {$path}</p>";
        }
    }
}
