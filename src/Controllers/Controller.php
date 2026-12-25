<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;

abstract class Controller
{
    protected App $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    protected function view(string $name, array $data = [], string $layout = 'layout'): void
    {
        extract($data);
        ob_start();
        require $this->app->basePath . '/src/views/' . $name . '.php';
        $content = ob_get_clean();
        require $this->app->basePath . '/src/views/' . $layout . '.php';
    }

    protected function db(): \PDO
    {
        return $this->app->db();
    }

    protected function redirect(string $url): void
    {
        $this->app->redirect($url);
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $this->app->input($key, $default);
    }

    protected function post(string $key, mixed $default = null): mixed
    {
        return $this->app->postData($key, $default);
    }

    protected function csrfToken(): string
    {
        return $this->app->csrfToken();
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            $this->redirect('/dashboard');
        }
    }

    protected function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    protected function username(): string
    {
        return $_SESSION['username'] ?? '';
    }

    protected function flash(string $key, string $message): void
    {
        $_SESSION['flash'][$key] = $message;
    }

    protected function flashMessage(string $key): ?string
    {
        return $_SESSION['flash'][$key] ?? null;
    }

    protected function clearFlash(string $key): void
    {
        unset($_SESSION['flash'][$key]);
    }
}
