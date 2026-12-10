<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = \TaskTrack\Database::connection();
    $pdo->query('SELECT 1');

    http_response_code(200);

    echo json_encode([
        'status' => 'ok',
        'database' => 'connected',
        'application' => 'TaskTrack'
    ]);

} catch (Throwable $error) {

    http_response_code(503);

    echo json_encode([
        'status' => 'error',
        'message' => 'Application health check failed'
    ]);
}
