<?php

declare(strict_types=1);

namespace App\Middleware;

use App\App;

final class Csrf
{
    public function __invoke(App $app): void
    {
        if ($_SERVER['REQUEST_METHOD'] ?? '' === 'GET') {
            return;
        }
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $expected = $_SESSION['csrf_token'] ?? '';
        if ($token === '' || !hash_equals($expected, $token)) {
            http_response_code(403);
            echo '<h1>403 CSRF token invalid</h1>';
            exit;
        }
    }
}
