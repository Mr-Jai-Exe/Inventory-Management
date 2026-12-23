<?php

declare(strict_types=1);

namespace App;

use App\Config\Database;
use App\Config\Env;
use PDO;

final class App
{
    private array $routes = [];
    private array $middleware = [];

    public function __construct(public string $basePath)
    {
        Env::load($this->basePath . '/.env');
        $this->ensureDatabase();
        session_start();
    }

    private function ensureDatabase(): void
    {
        $path = $this->basePath . '/' . Env::get('DB_PATH', 'database/inventory.sqlite');
        if (is_file($path)) {
            return;
        }
        $migrate = $this->basePath . '/database/migrate.php';
        if (is_file($migrate)) {
            require $migrate;
        }
    }

    public function get(string $path, $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function middleware(callable $mw): void
    {
        $this->middleware[] = $mw;
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->middleware as $mw) {
            $mw();
        }

        $handlers = $this->routes[$method] ?? [];
        $handler = $handlers[$uri] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '<h1>404 Not Found</h1>';
            return;
        }

        try {
            if (is_array($handler)) {
                [$controller, $method] = $handler;
                $instance = new $controller($this);
                $instance->$method($this);
            } else {
                $handler($this);
            }
        } catch (\Throwable $e) {
            http_response_code(500);
            echo '<h1>500 Internal Server Error</h1>';
            if (Env::getBool('APP_DEBUG', false)) {
                echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES) . '</pre>';
            }
        }
    }

    public function db(): PDO
    {
        return Database::connection();
    }

    public function view(string $name, array $data = []): void
    {
        $file = $this->basePath . '/src/views/' . $name . '.php';
        extract($data);
        if (is_file($file)) {
            require $file;
        } else {
            http_response_code(404);
            echo '<h1>View not found: ' . htmlspecialchars($name, ENT_QUOTES) . '</h1>';
        }
    }

    public function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $_REQUEST[$key] ?? $default;
    }

    public function postData(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    public function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
