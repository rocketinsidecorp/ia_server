<?php

declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

require __DIR__ . '/helpers.php';
require __DIR__ . '/Security.php';
require __DIR__ . '/Database.php';
require __DIR__ . '/RateLimiter.php';
require __DIR__ . '/Validator.php';
require __DIR__ . '/ContactService.php';

if (PHP_SAPI !== 'cli') {
    set_exception_handler(static function (Throwable $e): void {
        app_log('unhandled_error', ['type' => $e::class, 'message' => $e->getMessage()]);
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=UTF-8');
        }
        echo 'Ocorreu um erro inesperado. Tente novamente em instantes.';
    });
}
