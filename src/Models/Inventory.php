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

    /**
     * Stock listing for humans: identical items (same name + category) are
     * collapsed into one row whose quantity is the total on hand — fixed
     * assets count serialized units, consumables sum their duplicate rows.
     *
     * Returns rows shaped like all(): inv_id (representative row), name,
     * category_name, item_type, quantity (total available), units (rows in
     * the group), serial_number (comma-joined available serials, when items
     * carry serials), unit_ids (comma-joined inv_ids of available rows),
     * plus the usual acquisition_date / item_condition / description columns.
     */
    public function allGrouped(?string $type = null, ?string $search = null): array
    {
        $where = '1=1';
        $params = [];

        if ($type !== null && $type !== '') {
            $where .= ' AND c.item_type = :type';
            $params[':type'] = $type;
        }
        if ($search !== null && $search !== '') {
            $where .= ' AND (i.name LIKE :search OR i.serial_number LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $sql = "SELECT MIN(i.inv_id) AS inv_id,
                       i.name,
                       i.category_id,
                       c.category_name,
                       c.item_type,
                       SUM(i.quantity) AS quantity,
                       COUNT(*) AS units,
                       MIN(i.acquisition_date) AS acquisition_date,
                       MAX(i.item_condition) AS item_condition,
                       MIN(i.description) AS description,
                       GROUP_CONCAT(CASE WHEN i.quantity > 0 THEN i.serial_number END) AS serial_number,
                       GROUP_CONCAT(CASE WHEN i.quantity > 0 THEN i.inv_id END) AS unit_ids
                FROM inventory i
                JOIN category c ON i.category_id = c.category_id
                WHERE $where
                GROUP BY i.name, i.category_id
                ORDER BY i.name";
        return $this->rows($sql, $params);
    }

    /**
     * Total stock on hand for the same-name, same-category group the given
     * row belongs to — consumables may be spread over duplicate rows.
     */
    public function groupAvailable(int $invId): int
    {
        $row = $this->row(
            "SELECT COALESCE(SUM(i.quantity), 0) AS total
             FROM inventory i
             WHERE i.name = (SELECT name FROM inventory WHERE inv_id = :id)
               AND i.category_id = (SELECT category_id FROM inventory WHERE inv_id = :id)",
            [':id' => $invId]
        );
        return (int) ($row['total'] ?? 0);
    }

    /**
     * How to draw $qty units of a grouped item out of the store: rows with
     * stock are drained oldest-first. Returns [[inv_id, take], …] or null
     * when the whole group holds less than $qty.
     */
    public function planDraw(int $invId, int $qty): ?array
    {
        if ($qty < 1) {
            return null;
        }
        $rows = $this->rows(
            "SELECT i.inv_id, i.quantity
             FROM inventory i
             WHERE i.name = (SELECT name FROM inventory WHERE inv_id = :id)
               AND i.category_id = (SELECT category_id FROM inventory WHERE inv_id = :id)
               AND i.quantity > 0
             ORDER BY i.acquisition_date ASC, i.inv_id ASC",
            [':id' => $invId]
        );
        $total = 0;
        foreach ($rows as $r) {
            $total += (int) $r['quantity'];
        }
        if ($total < $qty) {
            return null;
        }
        $plan = [];
        $need = $qty;
        foreach ($rows as $r) {
            if ($need <= 0) {
                break;
            }
            $take = min((int) $r['quantity'], $need);
            $plan[] = ['inv_id' => (int) $r['inv_id'], 'take' => $take];
            $need -= $take;
        }
        return $plan;
    }

    /**
     * Any existing row with this exact name in this category — used to
     * restock the same line instead of creating duplicates.
     */
    public function findRowByNameAndCategory(string $name, int $categoryId): ?array
    {
        return $this->row(
            "SELECT * FROM inventory
             WHERE name = :name COLLATE NOCASE AND category_id = :cat
             ORDER BY inv_id LIMIT 1",
            [':name' => $name, ':cat' => $categoryId]
        );
    }

    /**
     * The individual available units (quantity > 0) that make up the
     * same-name, same-category group as the given inventory row. Used to
     * let users pick exactly which serialized unit to distribute.
     */
    public function findUnits(int $invId): array
    {
        return $this->rows(
            "SELECT u.inv_id, u.serial_number, u.item_condition, u.acquisition_date
             FROM inventory u
             WHERE u.name = (SELECT name FROM inventory WHERE inv_id = :id)
               AND u.category_id = (SELECT category_id FROM inventory WHERE inv_id = :id)
               AND u.quantity > 0
             ORDER BY u.serial_number",
            [':id' => $invId]
        );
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
