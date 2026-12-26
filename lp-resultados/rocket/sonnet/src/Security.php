<?php

declare(strict_types=1);

final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name('ri_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(mixed $token): bool
    {
        $expected = $_SESSION['csrf_token'] ?? null;

        return is_string($expected) && $expected !== ''
            && is_string($token) && hash_equals($expected, $token);
    }

    /** Rejects cross-site posts when the browser sends an Origin header. */
    public static function isSameOrigin(array $server): bool
    {
        $origin = (string) ($server['HTTP_ORIGIN'] ?? '');
        if ($origin === '') {
            return true;
        }

        $parts = parse_url($origin);
        if (!is_array($parts) || empty($parts['host'])) {
            return false;
        }

        $authority = $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');

        return strcasecmp($authority, (string) ($server['HTTP_HOST'] ?? '')) === 0;
    }

    /**
     * Keyed hash of the client address, so raw IPs never reach the database.
     * The key is generated once and kept in the private storage volume.
     * X-Forwarded-For is deliberately ignored: there is no proxy in front.
     */
    public static function ipHash(string $ip, string $storageDir): string
    {
        $keyFile = $storageDir . '/app.key';

        if (!is_file($keyFile)) {
            $handle = @fopen($keyFile, 'x');
            if ($handle !== false) {
                fwrite($handle, bin2hex(random_bytes(32)));
                fclose($handle);
                @chmod($keyFile, 0600);
            }
        }

        $key = (string) file_get_contents($keyFile);
        if (strlen($key) < 64) {
            throw new RuntimeException('Application key is missing or truncated.');
        }

        return hash_hmac('sha256', $ip, $key);
    }
}
