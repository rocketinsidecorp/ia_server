<?php

declare(strict_types=1);

final class Database
{
    /** Private directory, outside the public web root. */
    public static function storageDir(): string
    {
        return getenv('APP_STORAGE') ?: APP_ROOT . '/storage';
    }

    public static function connect(?string $path = null): PDO
    {
        $path ??= self::storageDir() . '/contacts.sqlite';

        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 5,
        ]);
        $pdo->exec('PRAGMA journal_mode = WAL');
        self::migrate($pdo);

        return $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS contacts (
                id             INTEGER PRIMARY KEY AUTOINCREMENT,
                created_at     TEXT    NOT NULL,
                name           TEXT    NOT NULL,
                email          TEXT    NOT NULL,
                phone          TEXT    NOT NULL DEFAULT \'\',
                company        TEXT    NOT NULL DEFAULT \'\',
                service        TEXT    NOT NULL,
                message        TEXT    NOT NULL,
                consent        INTEGER NOT NULL CHECK (consent = 1),
                policy_version TEXT    NOT NULL,
                ip_hash        TEXT    NOT NULL
            )'
        );
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS rate_limits (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                bucket     TEXT    NOT NULL,
                client_key TEXT    NOT NULL,
                created_at INTEGER NOT NULL
            )'
        );
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_rate_limits ON rate_limits (bucket, client_key, created_at)');
    }
}
