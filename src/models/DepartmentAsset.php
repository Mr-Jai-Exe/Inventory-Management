<?php

declare(strict_types=1);

namespace App\Models;

class DepartmentAsset extends Model
{
    protected string $table = 'department_assets';

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO department_assets (inv_id, asset_name, serial_number, department_id, room_id, date_assigned, category_id)
             VALUES (:inv_id, :asset_name, :serial_number, :department_id, :room_id, :date_assigned, :category_id)",
            [
                ':inv_id' => $data['inv_id'] ?? null,
                ':asset_name' => $data['asset_name'],
                ':serial_number' => $data['serial_number'] ?? null,
                ':department_id' => $data['department_id'] ?? null,
                ':room_id' => $data['room_id'] ?? null,
                ':date_assigned' => $data['date_assigned'] ?? date('Y-m-d'),
                ':category_id' => $data['category_id'] ?? null,
            ]
        );
    }

    public function all(): array
    {
        return $this->rows("
            SELECT da.*, d.department_name, r.room_name
            FROM department_assets da
            LEFT JOIN departments d ON da.department_id = d.department_id
            LEFT JOIN rooms r ON da.room_id = r.room_id
            ORDER BY da.date_assigned DESC
        ");
    }

    public function find(int $id): ?array
    {
        return $this->row("SELECT * FROM department_assets WHERE dept_asset_id = :id LIMIT 1", [':id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM department_assets WHERE dept_asset_id = :id", [':id' => $id]);
    }
}
