<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class AuthRepository
{
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    /**
     * Mencari user berdasarkan username atau email.
     */
    public function findUserByIdentifier(string $identifier): ?array
    {
        $sql = '
            SELECT
                id,
                name,
                username,
                email,
                password,
                role,
                is_active,
                created_at,
                updated_at
            FROM users
            WHERE username = :username
               OR email = :email
            LIMIT 1
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'username' => $identifier,
            'email' => $identifier
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user !== false ? $user : null;
    }

    /**
     * Menyimpan hash token, bukan token aslinya.
     */
    public function createToken(
        int $userId,
        string $tokenName,
        string $tokenHash,
        string $expiresAt
    ): int {
        $sql = '
            INSERT INTO api_tokens (
                user_id,
                token_name,
                token_hash,
                expires_at
            ) VALUES (
                :user_id,
                :token_name,
                :token_hash,
                :expires_at
            )
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'user_id' => $userId,
            'token_name' => $tokenName,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Mencari token aktif sekaligus data pemiliknya.
     */
    public function findActiveTokenByHash(string $tokenHash): ?array
    {
        $sql = '
            SELECT
                t.id AS token_id,
                t.user_id,
                t.token_name,
                t.expires_at,
                u.name,
                u.username,
                u.email,
                u.role,
                u.is_active
            FROM api_tokens t
            INNER JOIN users u ON u.id = t.user_id
            WHERE t.token_hash = :token_hash
              AND t.revoked_at IS NULL
              AND t.expires_at > CURRENT_TIMESTAMP
              AND u.is_active = 1
            LIMIT 1
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'token_hash' => $tokenHash
        ]);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result !== false ? $result : null;
    }

    /**
     * Memperbarui waktu penggunaan token.
     */
    public function updateTokenLastUsed(int $tokenId): void
    {
        $sql = '
            UPDATE api_tokens
            SET last_used_at = CURRENT_TIMESTAMP
            WHERE id = :token_id
              AND revoked_at IS NULL
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'token_id' => $tokenId
        ]);
    }

    /**
     * Mencabut token milik user tertentu.
     */
    public function revokeToken(
        int $tokenId,
        int $userId
    ): bool {
        $sql = '
            UPDATE api_tokens
            SET revoked_at = CURRENT_TIMESTAMP
            WHERE id = :token_id
              AND user_id = :user_id
              AND revoked_at IS NULL
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'token_id' => $tokenId,
            'user_id' => $userId
        ]);

        return $statement->rowCount() > 0;
    }
    /**
     * Memperbarui password hash setelah rehash.
     */
    public function updatePasswordHash(
        int $userId,
        string $passwordHash
    ): void {
        $sql = '
            UPDATE users
            SET password = :password
            WHERE id = :user_id
        ';

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'password' => $passwordHash,
            'user_id' => $userId
        ]);
    }
}