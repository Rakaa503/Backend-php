<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AuthRepository;
use InvalidArgumentException;

final class AuthService
{
    private const TOKEN_TTL_HOURS = 24;

    public function __construct(
        private readonly AuthRepository $repository
    ) {
    }

    /**
     * Login menggunakan username atau email.
     */
    public function login(
        string $identifier,
        string $password,
        string $tokenName = 'LabStock API Client'
    ): ?array {
        $identifier = trim($identifier);
        $tokenName = trim($tokenName);

        if (
            $identifier === '' ||
            $password === '' ||
            $tokenName === ''
        ) {
            throw new InvalidArgumentException(
                'Kredensial dan nama perangkat wajib diisi.'
            );
        }

        if (strlen($tokenName) > 100) {
            throw new InvalidArgumentException(
                'Nama perangkat maksimal 100 karakter.'
            );
        }

        $user = $this->repository->findUserByIdentifier(
            $identifier
        );

        if (
            $user === null ||
            (int) $user['is_active'] !== 1 ||
            $user['role'] !== 'admin' ||
            !password_verify($password, $user['password'])
        ) {
            return null;
        }

        // Rehash password jika algoritma atau cost perlu diperbarui.
        if (password_needs_rehash(
            $user['password'],
            PASSWORD_DEFAULT
        )) {
            $newHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $this->repository->updatePasswordHash(
                (int) $user['id'],
                $newHash
            );
        }

        // Token acak 256-bit.
        $token = bin2hex(random_bytes(32));

        // Database hanya menyimpan SHA-256 hash.
        $tokenHash = hash('sha256', $token);

        $expiresAt = (new \DateTimeImmutable(
            '+' . self::TOKEN_TTL_HOURS . ' hours'
        ))->format('Y-m-d H:i:s');

        $this->repository->createToken(
            (int) $user['id'],
            $tokenName,
            $tokenHash,
            $expiresAt
        );

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
    }

    /**
     * Verifikasi token dan ambil identitas pemiliknya.
     */
    public function authenticate(string $token): ?array
    {
        if (
            strlen($token) !== 64 ||
            !ctype_xdigit($token)
        ) {
            return null;
        }

        $tokenHash = hash('sha256', $token);

        $authenticated = $this->repository
            ->findActiveTokenByHash($tokenHash);

        if (
            $authenticated === null ||
            $authenticated['role'] !== 'admin'
        ) {
            return null;
        }

        $this->repository->updateTokenLastUsed(
            (int) $authenticated['token_id']
        );

        return [
            'token_id' => (int) $authenticated['token_id'],
            'user_id' => (int) $authenticated['user_id'],
            'name' => $authenticated['name'],
            'username' => $authenticated['username'],
            'email' => $authenticated['email'],
            'role' => $authenticated['role']
        ];
    }

    /**
     * Logout dan cabut token aktif.
     */
    public function logout(
        int $tokenId,
        int $userId
    ): bool {
        return $this->repository->revokeToken(
            $tokenId,
            $userId
        );
    }
}