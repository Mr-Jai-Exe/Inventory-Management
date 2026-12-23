<?php

declare(strict_types=1);

namespace App\Models;

class Department extends Model
{
    protected string $table = 'departments';

    public function all(): array
    {
        return $this->rows("SELECT * FROM departments ORDER BY department_name");
    }

    public function find(int $id): ?array
    {
        return $this->row("SELECT * FROM departments WHERE department_id = :id LIMIT 1", [':id' => $id]);
    }

    public function create(string $name): int
    {
        return $this->insert("INSERT INTO departments (department_name) VALUES (:name)", [':name' => $name]);
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM departments WHERE department_id = :id", [':id' => $id]);
    }
}
