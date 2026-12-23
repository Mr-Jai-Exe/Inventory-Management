<?php

declare(strict_types=1);

/**
 * Migration runner: applies database/schema.sql then database/seed.php.
 * Usage: php database/migrate.php
 */

require __DIR__ . '/../vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Config\Database;

$db = Database::connection();

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "schema.sql not found\n");
    exit(1);
}

// Split on semicolons, run each statement
$statements = array_map('trim', explode(';', $schema));
foreach ($statements as $stmt) {
    if ($stmt === '') {
        continue;
    }
    $db->exec($stmt);
}

echo "Schema applied.\n";

require __DIR__ . '/seed.php';
echo "Migration complete.\n";
