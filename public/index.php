<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// Fallback autoloader (composer PSR-4 is case-sensitive; src/ dirs are lowercase)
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

use App\App;

$app = new App(__DIR__ . '/..');

require __DIR__ . '/../routes/web.php';

$app->run();
