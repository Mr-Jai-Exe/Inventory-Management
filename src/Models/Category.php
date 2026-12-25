<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOStatement;

class Category extends Model
{
    protected string $table = 'category';

    public function all(): array
    {
        return $this->rows("SELECT * FROM category ORDER BY category_name");
    }

    public function find(int $id): ?array
    {
        return $this->row("SELECT * FROM category WHERE category_id = :id LIMIT 1", [':id' => $id]);
    }

    public function byItemType(string $itemType): array
    {
        return $this->rows("SELECT * FROM category WHERE item_type = :t ORDER BY category_name", [':t' => $itemType]);
    }

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO category (item_type, category_name, min_threshold)
             VALUES (:item_type, :category_name, :min_threshold)",
            [
                ':item_type' => $data['item_type'] ?? 'Others',
                ':category_name' => $data['category_name'] ?? '',
                ':min_threshold' => $data['min_threshold'] ?? 0,
            ]
        );
    }

    public function update(int $id, array $data): void
    {
        $sets = [];
        $params = [':id' => $id];
        foreach ($data as $key => $value) {
            $sets[] = $key . ' = :' . $key;
            $params[':' . $key] = $value;
        }
        if (empty($sets)) {
            return;
        }
        $this->query(
            "UPDATE category SET " . implode(', ', $sets) . " WHERE category_id = :id",
            $params
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM category WHERE category_id = :id", [':id' => $id]);
    }
}