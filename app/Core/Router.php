<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(
        string $method,
        string $path,
        callable $handler
    ): void {
        $path = '/' . trim($path, '/');
        $key = strtoupper($method) . ' ' . $path;

        if (isset($this->routes[$key])) {
            throw new \LogicException('Route duplikat: ' . $key);
        }

        $this->routes[$key] = $handler;
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);

        if (!is_string($path)) {
            Response::json([
                'success' => false,
                'message' => 'Invalid request path'
            ], 400);
            return;
        }

        $path = '/' . trim($path, '/');
        $key = $method . ' ' . $path;

        if (isset($this->routes[$key])) {
            ($this->routes[$key])();
            return;
        }

        foreach ($this->routes as $routeKey => $_handler) {
            [, $routePath] = explode(' ', $routeKey, 2);

            if ($routePath === $path) {
                header('Allow: ' . $this->allowedMethods($path));

                Response::json([
                    'success' => false,
                    'message' => 'Method not allowed'
                ], 405);

                return;
            }
        }

        Response::json([
            'success' => false,
            'message' => 'Endpoint not found'
        ], 404);
    }

    private function allowedMethods(string $path): string
    {
        $methods = [];

        foreach (array_keys($this->routes) as $routeKey) {
            [$method, $routePath] = explode(' ', $routeKey, 2);

            if ($routePath === $path) {
                $methods[] = $method;
            }
        }

        return implode(', ', $methods);
    }
}