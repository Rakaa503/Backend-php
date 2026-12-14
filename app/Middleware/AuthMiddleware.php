<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Response;
use App\Services\AuthService;

final class AuthMiddleware
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    /**
     * Mengambil Bearer Token dari Authorization header.
     */
    private function extractToken(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if ($header === '' && function_exists('getallheaders')) {
            $headers = getallheaders();

            $header = $headers['Authorization']
                ?? $headers['authorization']
                ?? '';
        }

        if (!preg_match(
            '/^Bearer\s+([a-fA-F0-9]{64})$/i',
            trim($header),
            $matches
        )) {
            return null;
        }

        return $matches[1];
    }

    /**
     * Memvalidasi token dan meneruskan identitas user.
     */
    public function handle(callable $next): void
    {
        $token = $this->extractToken();

        if ($token === null) {
            Response::json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);

            return;
        }

        $user = $this->authService->authenticate($token);

        if ($user === null) {
            Response::json([
                'success' => false,
                'message' => 'Invalid or expired token'
            ], 401);

            return;
        }

        $next($user);
    }
}