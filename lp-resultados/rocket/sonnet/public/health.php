<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');

try {
    Database::connect()->query('SELECT 1')->fetchColumn();
    echo 'ok';
} catch (Throwable $e) {
    app_log('health_failed', ['message' => $e->getMessage()]);
    http_response_code(503);
    echo 'unavailable';
}
