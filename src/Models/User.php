<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOStatement;

class User extends Model
{
    protected string $table = 'users';

    public function findByUsername(string $username): ?array
    {
        return $this->row("SELECT * FROM users WHERE username = :username LIMIT 1", [':username' => $username]);
    }

    public function findById(int $id): ?array
    {
        return $this->row("SELECT * FROM users WHERE id = :id LIMIT 1", [':id' => $id]);
    }

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO users (fullname, email, username, password, role)
             VALUES (:fullname, :email, :username, :password, :role)",
            [
                ':fullname' => $data['fullname'] ?? '',
                ':email' => $data['email'] ?? '',
                ':username' => $data['username'],
                ':password' => $data['password'],
                ':role' => $data['role'] ?? 'user',
            ]
        );
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->query("UPDATE users SET password = :hash WHERE id = :id", [':hash' => $hash, ':id' => $id]);
    }

    public function all(): array
    {
        return $this->rows("SELECT id, fullname, email, username, role, created_at FROM users ORDER BY id DESC");
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM users WHERE id = :id", [':id' => $id]);
    }

    public function usernameExists(string $username): bool
    {
        return $this->row("SELECT 1 FROM users WHERE username = :username LIMIT 1", [':username' => $username]) !== null;
    }
}