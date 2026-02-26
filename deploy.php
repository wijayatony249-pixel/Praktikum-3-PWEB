<?php

$config = require __DIR__ . '/config.php';

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    $config['db_host'],
    $config['db_port'],
    $config['db_name'],
    $config['charset']
);

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

function runSqlFile(PDO $pdo, string $path): void
{
    if (!is_file($path)) {
        throw new RuntimeException("File SQL tidak ditemukan: {$path}");
    }

    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException("Gagal membaca file SQL: {$path}");
    }

    $pdo->exec($sql);
}

try {
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);

    runSqlFile($pdo, __DIR__ . '/schema_kafe.sql');
    runSqlFile($pdo, __DIR__ . '/seed_kafe.sql');

    echo "Sukses deploy schema + seed ke database {$config['db_name']}" . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, "Deploy gagal: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
