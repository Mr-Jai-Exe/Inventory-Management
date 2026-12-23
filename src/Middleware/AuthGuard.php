<?php

declare(strict_types=1);

namespace App\Middleware;

use App\App;

final class AuthGuard
{
    public const string LOGIN_ROUTE = '/login';

    public function __invoke(App $app): void
    {
        $public = ['/', '/login', '/register', '/forgot-password', '/logout'];
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $uri = rtrim($uri, '/');

        if (in_array($uri, $public, true)) {
            return;
        }

        if (empty($_SESSION['user_id'])) {
            $app->redirect('/login');
        }
    }
}
