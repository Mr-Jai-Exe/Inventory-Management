<?php

declare(strict_types=1);

namespace App\Models;

class TransactionHistory extends Model
{
    protected string $table = 'transaction_history';

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO transaction_history (inv_id, item_name, serial_number, action_type, quantity, action_date, notes, user_id)
             VALUES (:inv_id, :item_name, :serial_number, :action_type, :quantity, :action_date, :notes, :user_id)",
            [
                ':inv_id' => $data['inv_id'] ?? null,
                ':item_name' => $data['item_name'] ?? '',
                ':serial_number' => $data['serial_number'] ?? null,
                ':action_type' => $data['action_type'] ?? '',
                ':quantity' => $data['quantity'] ?? 1,
                ':action_date' => $data['action_date'] ?? date('Y-m-d H:i:s'),
                ':notes' => $data['notes'] ?? null,
                ':user_id' => $data['user_id'] ?? null,
            ]
        );
    }

    public function all(?string $actionType = null): array
    {
        $sql = "SELECT t.*, u.username
                FROM transaction_history t
                LEFT JOIN users u ON t.user_id = u.id";
        $params = [];
        if ($actionType !== null) {
            $sql .= " WHERE t.action_type = :t";
            $params[':t'] = $actionType;
        }
        $sql .= " ORDER BY t.action_date DESC";
        return $this->rows($sql, $params);
    }

    public function recent(int $limit = 10): array
    {
        return $this->rows("
            SELECT t.*, u.username
            FROM transaction_history t
            LEFT JOIN users u ON t.user_id = u.id
            ORDER BY t.action_date DESC
            LIMIT :limit", [':limit' => $limit]
        );
    }
}