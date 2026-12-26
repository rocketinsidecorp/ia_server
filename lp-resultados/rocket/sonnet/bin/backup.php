<?php

declare(strict_types=1);

// Writes a consistent copy of the database to standard output.
if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../src/bootstrap.php';

$target = sys_get_temp_dir() . '/backup-' . bin2hex(random_bytes(8)) . '.sqlite';

try {
    $pdo = Database::connect();
    $pdo->exec('VACUUM INTO ' . $pdo->quote($target));
    readfile($target);
} finally {
    if (is_file($target)) {
        unlink($target);
    }
}
