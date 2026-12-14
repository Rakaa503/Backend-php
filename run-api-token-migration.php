<?php

require __DIR__ . '/vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;

Env::load(__DIR__ . '/.env');

$pdo = Database::connection();

$tableCheck = $pdo->query(
    "SHOW TABLES LIKE 'api_tokens'"
);

if ($tableCheck->fetchColumn()) {
    exit("STOP: api_tokens sudah ada. Tidak ada perubahan.\n");
}

$sqlFile = __DIR__ . '/database/migrations/005_create_api_tokens.sql';

if (!is_file($sqlFile)) {
    exit("ERROR: Migration file tidak ditemukan.\n");
}

$sql = file_get_contents($sqlFile);

if ($sql === false || trim($sql) === '') {
    exit("ERROR: Migration kosong atau gagal dibaca.\n");
}

$pdo->exec($sql);

echo "SUCCESS: api_tokens berhasil dibuat.\n";

$columns = $pdo->query(
    "SHOW COLUMNS FROM api_tokens"
)->fetchAll(PDO::FETCH_COLUMN);

echo "\n=== API TOKENS COLUMNS ===\n";

foreach ($columns as $column) {
    echo "- {$column}\n";
}