<?php

declare(strict_types=1);

namespace App\Models;

class AdminCode extends Model
{
    protected string $table = 'admin_codes';

    public function all(): array
    {
        return $this->rows("
            SELECT ac.*, u.username AS used_by_name
            FROM admin_codes ac
            LEFT JOIN users u ON ac.used_by = u.id
            ORDER BY ac.created_at DESC
        ");
    }

    public function find(int $id): ?array
    {
        return $this->row("SELECT * FROM admin_codes WHERE id = :id LIMIT 1", [':id' => $id]);
    }

    public function findByCode(string $code): ?array
    {
        return $this->row("SELECT * FROM admin_codes WHERE code = :code LIMIT 1", [':code' => $code]);
    }

    public function availableCodes(): array
    {
        $now = date('Y-m-d H:i:s');
        return $this->rows("
            SELECT * FROM admin_codes
            WHERE status = 'available' AND expires_at > :now
            ORDER BY created_at DESC
        ", [':now' => $now]);
    }

    public function createCode(string $code, int $ttlMinutes = 60): int
    {
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', strtotime("+$ttlMinutes minutes"));
        return $this->insert(
            "INSERT INTO admin_codes (code, status, created_at, expires_at)
             VALUES (:code, 'available', :now, :expires)",
            [':code' => $code, ':now' => $now, ':expires' => $expires]
        );
    }

    public function markUsed(int $id, int $usedBy): void
    {
        $this->query(
            "UPDATE admin_codes SET status = 'used', used_at = :now, used_by = :ub WHERE id = :id",
            [':now' => date('Y-m-d H:i:s'), ':ub' => $usedBy, ':id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM admin_codes WHERE id = :id", [':id' => $id]);
    }

    public function expireOld(): void
    {
        $now = date('Y-m-d H:i:s');
        $this->query(
            "UPDATE admin_codes SET status = 'expired' WHERE status = 'available' AND expires_at <= :now",
            [':now' => $now]
        );
    }
}
