<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Response;

final class RoleMiddleware
{
    /**
     * Memastikan user memiliki salah satu role yang diizinkan.
     */
    public function handle(
        array $user,
        array $allowedRoles,
        callable $next
    ): void {
        $role = $user['role'] ?? null;

        if (
            !is_string($role) ||
            !in_array($role, $allowedRoles, true)
        ) {
            Response::json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);

            return;
        }

        $next($user);
    }
}