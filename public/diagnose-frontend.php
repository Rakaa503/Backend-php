<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$remote = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 10,
        'ignore_errors' => true,
        'header' => "Accept: text/html\r\n"
    ]
]);

$body = @file_get_contents(
    'http://localhost:8081/',
    false,
    $context
);

$status = 0;

foreach ($http_response_header ?? [] as $header) {
    if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $matches)) {
        $status = (int) $matches[1];
    }
}

if ($body === false) {
    http_response_code(502);

    echo json_encode([
        'success' => false,
        'target' => 'http://localhost:8081/',
        'message' => 'Backend gagal menghubungi frontend.'
    ]);

    exit;
}

echo json_encode([
    'success' => $status >= 200 && $status < 400,
    'source' => 'BackendPHP :8082',
    'target' => 'LabStock Frontend :8081',
    'frontend_http_status' => $status,
    'response_bytes' => strlen($body)
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);