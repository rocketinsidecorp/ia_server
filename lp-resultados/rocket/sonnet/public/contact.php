<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

$respond = static function (array $result, array $extra = []) use ($wantsJson): never {
    header('Cache-Control: no-store');

    if ($result['retry_after'] > 0) {
        header('Retry-After: ' . $result['retry_after']);
    }

    if ($wantsJson) {
        http_response_code($result['status']);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'ok'      => $result['ok'],
            'message' => $result['message'],
            'errors'  => (object) $result['errors'],
        ] + $extra, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    // Without JavaScript: keep the result for one page load and redirect (PRG).
    $old = [];
    if (!$result['ok']) {
        foreach (Validator::FIELDS as $field) {
            $value = $_POST[$field] ?? '';
            $old[$field] = is_string($value) ? mb_substr($value, 0, 2000) : '';
        }
    }
    Security::startSession();
    $_SESSION['flash'] = [
        'ok'      => $result['ok'],
        'message' => $result['message'],
        'errors'  => $result['errors'],
        'old'     => $old,
    ];
    header('Location: /#contato', true, 303);
    exit;
};

$failure = static fn (int $status, string $message): array
    => ['status' => $status, 'ok' => false, 'message' => $message, 'errors' => [], 'retry_after' => 0];

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    header('Content-Type: text/plain; charset=UTF-8');
    http_response_code(405);
    exit('Método não permitido.');
}

if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 32768) {
    $respond($failure(413, 'O conteúdo enviado é grande demais.'));
}

Security::startSession();

if (!Security::isSameOrigin($_SERVER) || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
    app_log('contact_csrf_rejected');
    $respond(
        $failure(403, 'Sua sessão expirou. Envie o formulário novamente.'),
        ['csrf_token' => Security::csrfToken()]
    );
}

try {
    $pdo = Database::connect();
    $service = new ContactService(
        $pdo,
        new RateLimiter($pdo),
        [...array_keys(content()['services']), 'outro'],
        [
            'max'      => max(1, (int) (getenv('RATE_LIMIT_MAX') ?: 5)),
            'attempts' => max(1, (int) (getenv('RATE_LIMIT_ATTEMPTS') ?: 30)),
            'window'   => max(1, (int) (getenv('RATE_LIMIT_WINDOW') ?: 600)),
        ]
    );
    $result = $service->submit(
        $_POST,
        Security::ipHash((string) ($_SERVER['REMOTE_ADDR'] ?? ''), Database::storageDir())
    );
} catch (Throwable $e) {
    app_log('contact_error', ['type' => $e::class, 'message' => $e->getMessage()]);
    $result = $failure(500, 'Não foi possível enviar agora. Tente novamente em instantes.');
}

$respond($result);
