<?php

declare(strict_types=1);

/** Sliding-window limiter stored in SQLite. */
final class RateLimiter
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Registers one hit. Returns 0 when allowed, otherwise the number of
     * seconds until a new attempt is accepted.
     */
    public function hit(string $bucket, string $clientKey, int $max, int $window): int
    {
        $now = time();

        // IMMEDIATE takes the write lock first, so concurrent requests cannot
        // both pass the count check.
        $this->pdo->exec('BEGIN IMMEDIATE');
        try {
            $purge = $this->pdo->prepare('DELETE FROM rate_limits WHERE bucket = ? AND created_at <= ?');
            $purge->execute([$bucket, $now - $window]);

            $select = $this->pdo->prepare(
                'SELECT COUNT(*) AS total, MIN(created_at) AS oldest FROM rate_limits WHERE bucket = ? AND client_key = ?'
            );
            $select->execute([$bucket, $clientKey]);
            $row = $select->fetch();
            $select->closeCursor();

            $retryAfter = 0;
            if ((int) $row['total'] >= $max) {
                $retryAfter = max(1, (int) $row['oldest'] + $window - $now);
            } else {
                $insert = $this->pdo->prepare('INSERT INTO rate_limits (bucket, client_key, created_at) VALUES (?, ?, ?)');
                $insert->execute([$bucket, $clientKey, $now]);
            }

            $this->pdo->exec('COMMIT');

            return $retryAfter;
        } catch (Throwable $e) {
            $this->pdo->exec('ROLLBACK');
            throw $e;
        }
    }
}
