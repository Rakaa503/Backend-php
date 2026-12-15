<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\HealthController;
use App\Core\Database;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Repositories\AuthRepository;
use App\Services\AuthService;

$health = new HealthController();

$router->get('/api/v1/health', [
    $health,
    'status'
]);

$router->get('/api/v1/health/db', [
    $health,
    'database'
]);

/**
 * Dependency auth dibuat hanya saat endpoint auth dipanggil.
 * Endpoint health tetap bisa berjalan tanpa koneksi database auth.
 */
$buildAuthDependencies = static function (): array {
    $repository = new AuthRepository(
        Database::connection()
    );

    $service = new AuthService($repository);

    return [
        new AuthController($service),
        new AuthMiddleware($service)
    ];
};

$router->post('/api/v1/auth/login', static function () use (
    $buildAuthDependencies
): void {
    [$controller] = $buildAuthDependencies();
    $controller->login();
});

$router->get('/api/v1/auth/me', static function () use (
    $buildAuthDependencies
): void {
    [$controller, $middleware] = $buildAuthDependencies();

    $middleware->handle(
        static function (array $user) use ($controller): void {
            $controller->me($user);
        }
    );
});

$router->post('/api/v1/auth/logout', static function () use (
    $buildAuthDependencies
): void {
    [$controller, $middleware] = $buildAuthDependencies();

    $middleware->handle(
        static function (array $user) use ($controller): void {
            $controller->logout($user);
        }
    );
});