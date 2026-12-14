<?php

require __DIR__ . '/vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;

Env::load(__DIR__ . '/.env');

$pdo = Database::connection();

echo "=== DATABASE TABLES ===" . PHP_EOL;

$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {
    echo "- " . $table . PHP_EOL;
}

echo PHP_EOL . "Total: " . count($tables) . " tables" . PHP_EOL;