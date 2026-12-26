<?php

declare(strict_types=1);

// Dependency-free tests. Uses a throwaway database in the temp directory.
$root = is_dir(__DIR__ . '/../src') ? dirname(__DIR__) : '/var/www/app';
require $root . '/src/bootstrap.php';

$passed = 0;
$failed = 0;
$check = static function (string $name, bool $condition) use (&$passed, &$failed): void {
    $condition ? $passed++ : $failed++;
    echo ($condition ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
};

$services = ['software', 'ia', 'outro'];
$valid = [
    'name' => 'Pessoa de Teste',
    'email' => 'teste@example.test',
    'phone' => '(11) 90000-0000',
    'company' => 'Empresa Fictícia',
    'service' => 'ia',
    'message' => 'Mensagem sintética usada em teste.',
    'consent' => '1',
];
$errorsFor = static fn (array $change): array => Validator::contact(array_merge($valid, $change), $services)['errors'];

$check('valid input has no errors', $errorsFor([]) === []);
$check('optional fields may be empty', $errorsFor(['phone' => '', 'company' => '']) === []);
$check('all empty fields are rejected', array_keys(Validator::contact([], $services)['errors']) === ['name', 'email', 'service', 'message', 'consent']);
$check('invalid e-mail is rejected', isset($errorsFor(['email' => 'nao-e-email'])['email']));
$check('header injection in e-mail is rejected', isset($errorsFor(['email' => "a@example.test\nBcc: b@example.test"])['email']));
$check('unknown service is rejected', isset($errorsFor(['service' => 'xyz'])['service']));
$check('array value is rejected', isset($errorsFor(['name' => ['x']])['name']));
$check('short message is rejected', isset($errorsFor(['message' => 'oi'])['message']));
$check('long message is rejected', isset($errorsFor(['message' => str_repeat('a', 2001)])['message']));
$check('invalid UTF-8 is rejected', isset($errorsFor(['message' => "texto inválido \xC3\x28 aqui"])['message']));
$check('missing consent is rejected', isset($errorsFor(['consent' => ''])['consent']));
$check('HTML is escaped on output', e('<script>"x"</script>') === '&lt;script&gt;&quot;x&quot;&lt;/script&gt;');

$_SESSION = [];
$check('CSRF fails without a session token', !Security::verifyCsrf('abc'));
$token = Security::csrfToken();
$check('CSRF accepts the right token', Security::verifyCsrf($token));
$check('CSRF rejects a wrong token', !Security::verifyCsrf(str_repeat('0', 64)));
$check('CSRF rejects a non-string token', !Security::verifyCsrf([$token]));
$check('same origin accepted', Security::isSameOrigin(['HTTP_ORIGIN' => 'http://10.0.0.1:8090', 'HTTP_HOST' => '10.0.0.1:8090']));
$check('foreign origin rejected', !Security::isSameOrigin(['HTTP_ORIGIN' => 'http://evil.test', 'HTTP_HOST' => '10.0.0.1:8090']));

$dir = sys_get_temp_dir() . '/ri-test-' . bin2hex(random_bytes(6));
mkdir($dir, 0700);
try {
    $pdo = Database::connect($dir . '/test.sqlite');
    $limiter = new RateLimiter($pdo);
    $service = new ContactService($pdo, $limiter, $services, ['max' => 2, 'attempts' => 10, 'window' => 60]);
    $count = static fn (): int => (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    $key = Security::ipHash('10.0.0.2', $dir);

    $check('IP is not stored in clear text', strlen($key) === 64 && !str_contains($key, '10.0.0.2'));
    $check('valid submission is saved', $service->submit($valid, $key)['status'] === 200 && $count() === 1);
    $check('honeypot stores nothing', $service->submit($valid + ['ri_hp' => 'bot'], $key)['ok'] && $count() === 1);

    $sql = "Robert'); DROP TABLE contacts;--";
    $service->submit(array_merge($valid, ['company' => $sql]), $key);
    $check('SQL metacharacters are stored literally', $count() === 2
        && $pdo->query('SELECT company FROM contacts ORDER BY id DESC LIMIT 1')->fetchColumn() === $sql);

    $limited = $service->submit($valid, $key);
    $check('submission limit returns 429', $limited['status'] === 429 && $limited['retry_after'] > 0 && $count() === 2);
    $check('another client is not limited', $service->submit($valid, Security::ipHash('10.0.0.3', $dir))['status'] === 200);
} finally {
    array_map('unlink', glob($dir . '/*') ?: []);
    rmdir($dir);
}

echo PHP_EOL . "Passed: $passed  Failed: $failed" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
