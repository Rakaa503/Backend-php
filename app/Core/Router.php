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

    public function put(string $path, callable $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    public function patch(string $path, callable $handler): void
    {
        $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, callable $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    private function add(
        string $method,
        string $path,
        callable $handler
    ): void {
        $path = '/' . trim($path, '/');

        if ($path !== '/') {
            $segments = explode('/', trim($path, '/'));

            foreach ($segments as $segment) {
                if (str_contains($segment, '{') || str_contains($segment, '}')) {
                    if (!preg_match(
                        '/^\{[A-Za-z_][A-Za-z0-9_]*\}$/D',
                        $segment
                    )) {
                        throw new \InvalidArgumentException(
                            'Parameter route tidak valid: ' . $segment
                        );
                    }
                }
            }
        }

        $method = strtoupper($method);
        $key = $method . ' ' . $path;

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
        $allowedMethods = [];

        foreach ($this->routes as $routeKey => $handler) {
            [$routeMethod, $routePath] = explode(' ', $routeKey, 2);

            $params = $this->matchPath($routePath, $path);

            if ($params === null) {
                continue;
            }

            $allowedMethods[] = $routeMethod;

            if ($routeMethod === $method) {
                $handler($params);
                return;
            }
        }

        if ($allowedMethods !== []) {
            $allowedMethods = array_values(
                array_unique($allowedMethods)
            );

            sort($allowedMethods);

            header('Allow: ' . implode(', ', $allowedMethods));

            Response::json([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);

            return;
        }

        Response::json([
            'success' => false,
            'message' => 'Endpoint not found'
        ], 404);
    }

    private function matchPath(
        string $routePath,
        string $requestPath
    ): ?array {
        $routeSegments = $routePath === '/'
            ? []
            : explode('/', trim($routePath, '/'));

        $requestSegments = $requestPath === '/'
            ? []
            : explode('/', trim($requestPath, '/'));

        if (count($routeSegments) !== count($requestSegments)) {
            return null;
        }

        $params = [];

        foreach ($routeSegments as $index => $routeSegment) {
            $requestSegment = $requestSegments[$index];

            if (preg_match(
                '/^\{([A-Za-z_][A-Za-z0-9_]*)\}$/D',
                $routeSegment,
                $matches
            )) {
                if ($requestSegment === '') {
                    return null;
                }

                $params[$matches[1]] = rawurldecode($requestSegment);
                continue;
            }

            if ($routeSegment !== $requestSegment) {
                return null;
            }
        }

        return $params;
    }
}