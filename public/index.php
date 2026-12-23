<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\App;

$app = new App(__DIR__ . '/..');

require __DIR__ . '/../routes/web.php';

$app->run();
