<?php

require __DIR__ . '/vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;

Env::load(__DIR__ . '/.env');

$pdo = Database::connection();

$tables = ['users', 'audit_logs', 'email_otps', 'oauth_accounts'];

foreach ($tables as $table) {
    echo PHP_EOL . "=== {$table} ===" . PHP_EOL;

    $statement = $pdo->query("SHOW CREATE TABLE `{$table}`");
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    echo $result['Create Table'] . PHP_EOL;
}