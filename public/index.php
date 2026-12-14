<?php

declare(strict_types=1);

use App\Core\Env;
use App\Core\Response;
use App\Core\Router;

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';

try {
    Env::load(ROOT_PATH . '/.env');

    date_default_timezone_set(
        Env::get('APP_TIMEZONE', 'Asia/Jakarta')
    );

    $router = new Router();

    require ROOT_PATH . '/routes/api.php';

    $router->dispatch();
} catch (Throwable $exception) {
    error_log($exception->__toString());

    Response::json([
        'success' => false,
        'message' => 'Internal server error'
    ], 500);
}