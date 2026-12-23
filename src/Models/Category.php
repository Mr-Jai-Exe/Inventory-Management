<?php

declare(strict_types=1);

namespace App\Models;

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
                ':item_type' => $data['item_type'],
                ':category_name' => $data['category_name'],
                ':min_threshold' => $data['min_threshold'] ?? 0,
            ]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            "UPDATE category SET item_type = :item_type, category_name = :category_name, min_threshold = :min_threshold
             WHERE category_id = :id",
            array_merge($data, [':id' => $id])
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM category WHERE category_id = :id", [':id' => $id]);
    }
}
