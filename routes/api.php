<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Controllers\HealthController;
use App\Core\Database;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Repositories\AuthRepository;
use App\Services\AuthService;


/**
 * Admin login page.
 */
$router->get('/admin/login', static function (): void {
    require ROOT_PATH . '/admin/views/login.php';
});

/**
 * Serve admin login image from the private admin assets directory.
 */
$router->get('/admin/assets/lab-login.jpg', static function (): void {
    $imagePath = ROOT_PATH . '/admin/assets/lab-login.jpg';

    if (!is_file($imagePath)) {
        http_response_code(404);
        exit;
    }

    header('Content-Type: image/jpeg');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=86400');

    readfile($imagePath);
});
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

// Dashboard admin.
$router->get('/admin/dashboard', static function (): void {
    require ROOT_PATH . '/admin/views/dashboard.php';
});

$router->get('/api/v1/admin/dashboard', static function () use (
    $buildAuthDependencies
): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new DashboardController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller): void {
            $controller->summary($user);
        }
    );
});

// API produk admin: seluruh data berasal dari database backend.
$router->get('/api/v1/admin/products', static function () use (
    $buildAuthDependencies
): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new ProductController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller): void {
            $controller->index();
        }
    );
});

$router->post('/api/v1/admin/products', static function () use (
    $buildAuthDependencies
): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new ProductController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller): void {
            $controller->store();
        }
    );
});
$router->get('/api/v1/admin/products/{id}', static function (
    array $params
) use ($buildAuthDependencies): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new ProductController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller, $params): void {
            $controller->show($params);
        }
    );
});

$router->put('/api/v1/admin/products/{id}', static function (
    array $params
) use ($buildAuthDependencies): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new ProductController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller, $params): void {
            $controller->update($params);
        }
    );
});

$router->delete('/api/v1/admin/products/{id}', static function (
    array $params
) use ($buildAuthDependencies): void {
    [, $middleware] = $buildAuthDependencies();
    $controller = new ProductController(Database::connection());

    $middleware->handle(
        static function (array $user) use ($controller, $params): void {
            $controller->destroy($params);
        }
    );
});