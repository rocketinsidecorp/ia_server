<?php

declare(strict_types=1);

// Command line only; this folder is outside the web root.
if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../src/bootstrap.php';

$command = $argv[1] ?? 'list';
$email = $argv[2] ?? '';
$pdo = Database::connect();

// Strips control characters so stored text cannot drive the terminal.
$clean = static fn (string $v): string => (string) preg_replace('/[\x00-\x1F\x7F]+|\xC2[\x80-\x9F]/', ' ', $v);

switch ($command) {
    case 'list':
        $rows = $pdo->query('SELECT id, created_at, name, email, phone, company, service, message FROM contacts ORDER BY id DESC LIMIT 100');
        foreach ($rows as $row) {
            echo implode(' | ', array_map(static fn ($v): string => $clean((string) $v), $row)), PHP_EOL;
        }
        break;

    case 'count':
        if ($email === '') {
            echo (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn(), PHP_EOL;
            break;
        }
        $statement = $pdo->prepare('SELECT COUNT(*) FROM contacts WHERE email = ?');
        $statement->execute([$email]);
        echo (int) $statement->fetchColumn(), PHP_EOL;
        break;

    case 'delete':
        if ($email === '') {
            fwrite(STDERR, "Usage: contacts.php delete <email>\n");
            exit(2);
        }
        $statement = $pdo->prepare('DELETE FROM contacts WHERE email = ?');
        $statement->execute([$email]);
        echo $statement->rowCount(), PHP_EOL;
        break;

    default:
        fwrite(STDERR, "Usage: contacts.php [list|count [email]|delete <email>]\n");
        exit(2);
}
