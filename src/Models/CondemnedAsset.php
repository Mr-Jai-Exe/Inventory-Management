<?php

declare(strict_types=1);

namespace App\Models;

class CondemnedAsset extends Model
{
    protected string $table = 'condemned_assets';

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO condemned_assets (dept_asset_id, asset_name, serial_number, department_id, room_id, condemn_date, reason, permitted_by, status)
             VALUES (:dept_asset_id, :asset_name, :serial_number, :department_id, :room_id, :condemn_date, :reason, :permitted_by, :status)",
            [
                ':dept_asset_id' => $data['dept_asset_id'] ?? null,
                ':asset_name' => $data['asset_name'] ?? '',
                ':serial_number' => $data['serial_number'] ?? null,
                ':department_id' => $data['department_id'] ?? null,
                ':room_id' => $data['room_id'] ?? null,
                ':condemn_date' => $data['condemn_date'] ?? date('Y-m-d'),
                ':reason' => $data['reason'] ?? null,
                ':permitted_by' => $data['permitted_by'] ?? null,
                ':status' => $data['status'] ?? 'Under Review',
            ]
        );
    }

    public function all(): array
    {
        return $this->rows("SELECT * FROM condemned_assets ORDER BY condemn_date DESC");
    }
}