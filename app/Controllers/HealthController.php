<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Response;
use Throwable;

final class HealthController
{
    public function status(): void
    {
        Response::json([
            'success' => true,
            'application' => 'LabStock Backend',
            'status' => 'running',
            'timestamp' => date(DATE_ATOM)
        ]);
    }

    public function database(): void
    {
        try {
            $pdo = Database::connection();

            $statement = $pdo->query('SELECT DATABASE()');
            $database = $statement->fetchColumn();

            Response::json([
                'success' => true,
                'database' => [
                    'status' => 'connected',
                    'name' => $database
                ]
            ]);
        } catch (Throwable $exception) {
            error_log($exception->__toString());

            Response::json([
                'success' => false,
                'database' => [
                    'status' => 'disconnected'
                ],
                'message' => 'Database connection failed'
            ], 503);
        }
    }
}