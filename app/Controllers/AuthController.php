<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Services\AuthService;
use InvalidArgumentException;

final class AuthController
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    /**
     * Login menggunakan username atau email.
     */
    public function login(): void
    {
        $payload = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($payload)) {
            Response::json([
                'success' => false,
                'message' => 'Request body harus berupa JSON yang valid.'
            ], 400);
            return;
        }

        $identifier = $payload['identifier'] ?? null;
        $password = $payload['password'] ?? null;
        $tokenName = $payload['token_name'] ?? 'LabStock API Client';

        if (
            !is_string($identifier) ||
            !is_string($password) ||
            !is_string($tokenName)
        ) {
            Response::json([
                'success' => false,
                'message' => 'Format kredensial tidak valid.'
            ], 422);
            return;
        }

        try {
            $result = $this->authService->login(
                $identifier,
                $password,
                $tokenName
            );
        } catch (InvalidArgumentException $exception) {
            Response::json([
                'success' => false,
                'message' => $exception->getMessage()
            ], 422);
            return;
        }

        if ($result === null) {
            Response::json([
                'success' => false,
                'message' => 'Username/email atau password salah.'
            ], 401);
            return;
        }

        Response::json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => $result
        ]);
    }

    /**
     * Menampilkan identitas user dari token aktif.
     */
    public function me(array $user): void
    {
        Response::json([
            'success' => true,
            'data' => [
                'id' => $user['user_id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    }

    /**
     * Mencabut token yang sedang digunakan.
     */
    public function logout(array $user): void
    {
        $this->authService->logout(
            (int) $user['token_id'],
            (int) $user['user_id']
        );

        Response::json([
            'success' => true,
            'message' => 'Logout berhasil. Token telah dicabut.'
        ]);
    }
}