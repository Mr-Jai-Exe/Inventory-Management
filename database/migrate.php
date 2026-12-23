<?php

declare(strict_types=1);

/**
 * Migration runner: applies database/schema.sql then database/seed.php.
 * Idempotent: safe to run on existing databases.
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

/**
 * Return column names for a table.
 */
function tableColumns(PDO $db, string $table): array
{
    $rows = $db->query("PRAGMA table_info($table)")->fetchAll();
    return array_map(fn($r) => $r['name'], $rows);
}

/**
 * Add a column if it does not already exist.
 */
function addColumnIfMissing(PDO $db, string $table, string $column, string $definition): void
{
    $columns = tableColumns($db, $table);
    if (!in_array($column, $columns, true)) {
        $db->exec("ALTER TABLE $table ADD COLUMN $column $definition");
    }
}

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "schema.sql not found\n");
    exit(1);
}

// Split on semicolons, run each statement (CREATE TABLE IF NOT EXISTS is idempotent).
$statements = array_map('trim', explode(';', $schema));
foreach ($statements as $stmt) {
    if ($stmt === '') {
        continue;
    }
    $db->exec($stmt);
}

// Idempotent ALTER TABLE for existing databases upgraded from earlier versions.
addColumnIfMissing($db, 'department_assets', 'status', "VARCHAR(20) DEFAULT 'assigned' CHECK (status IN ('assigned','disbursed'))");
addColumnIfMissing($db, 'department_assets', 'disbursed_at', 'DATETIME');
addColumnIfMissing($db, 'department_assets', 'disbursed_by', 'INTEGER');

echo "Schema applied.\n";

require __DIR__ . '/seed.php';
echo "Migration complete.\n";
