<?php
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

// Ensure the SQLite database exists for the test suite.
if (!is_file(__DIR__ . '/../database/inventory.sqlite')) {
    require __DIR__ . '/../database/migrate.php';
}
