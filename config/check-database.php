<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
try {
    require __DIR__ . '/bootstrap.php';
    $config = require __DIR__ . '/database.php';
    $pdo = Database::connect($config);
    $statement = $pdo->prepare('SELECT 1');
    $statement->execute();
    echo "MySQL connection successful.\n";
} catch (PDOException $error) {
    fwrite(STDERR, "MySQL connection failed. Check the host, port, database, credentials and TLS settings.\n");
    exit(1);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
