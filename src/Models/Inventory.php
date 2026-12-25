<?php

declare(strict_types=1);

namespace App\Models;

class Inventory extends Model
{
    protected string $table = 'inventory';

    public function all(?string $type = null, ?string $search = null): array
    {
        $sql = "SELECT i.*, c.category_name, c.item_type
                FROM inventory i
                JOIN category c ON i.category_id = c.category_id
                WHERE 1=1";
        $params = [];
        if ($type !== null) {
            $sql .= " AND c.item_type = :type";
            $params[':type'] = $type;
        }
        if ($search !== null && $search !== '') {
            $sql .= " AND (i.name LIKE :search OR i.serial_number LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        $sql .= " ORDER BY i.name";
        return $this->rows($sql, $params);
    }

    public function find(int $id): ?array
    {
        return $this->row(
            "SELECT i.*, c.category_name, c.item_type
             FROM inventory i JOIN category c ON i.category_id = c.category_id
             WHERE i.inv_id = :id LIMIT 1",
            [':id' => $id]
        );
    }

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO inventory (name, category_id, quantity, serial_number, acquisition_date, item_condition, description)
             VALUES (:name, :category_id, :quantity, :serial_number, :acquisition_date, :item_condition, :description)",
            [
                ':name' => $data['name'] ?? '',
                ':category_id' => $data['category_id'] ?? 0,
                ':quantity' => $data['quantity'] ?? 1,
                ':serial_number' => $data['serial_number'] ?? null,
                ':acquisition_date' => $data['acquisition_date'] ?? date('Y-m-d'),
                ':item_condition' => $data['item_condition'] ?? 'Good',
                ':description' => $data['description'] ?? null,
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
            "UPDATE inventory SET " . implode(', ', $sets) . " WHERE inv_id = :id",
            $params
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM inventory WHERE inv_id = :id", [':id' => $id]);
    }

    public function countByType(string $itemType): int
    {
        if ($itemType === 'Consumable') {
            $row = $this->row("SELECT SUM(quantity) AS total FROM inventory i
                               JOIN category c ON i.category_id = c.category_id
                               WHERE c.item_type = :t", [':t' => $itemType]);
            return (int) ($row['total'] ?? 0);
        }
        return (int) $this->row("SELECT COUNT(*) AS total FROM inventory i
                                JOIN category c ON i.category_id = c.category_id
                                WHERE c.item_type = :t", [':t' => $itemType])['total'];
    }

    public function lowStock(): array
    {
        return $this->rows("
            SELECT c.category_id, c.category_name, c.min_threshold, i.name, i.quantity
            FROM category c
            JOIN inventory i ON i.category_id = c.category_id
            WHERE c.item_type = 'Consumable'
            GROUP BY c.category_id
            HAVING SUM(i.quantity) <= c.min_threshold
            ORDER BY c.category_name
        ");
    }
}