<?php

declare(strict_types=1);

namespace App\Models;

class Room extends Model
{
    protected string $table = 'rooms';

    public function all(): array
    {
        return $this->rows("
            SELECT r.*, b.building_name
            FROM rooms r JOIN buildings b ON r.building_id = b.building_id
            ORDER BY b.building_name, r.floor, r.room_name
        ");
    }

    public function byBuilding(int $buildingId): array
    {
        return $this->rows("SELECT * FROM rooms WHERE building_id = :b ORDER BY floor, room_name", [':b' => $buildingId]);
    }

    public function create(array $data): int
    {
        return $this->insert(
            "INSERT INTO rooms (building_id, floor, room_name) VALUES (:building_id, :floor, :room_name)",
            [
                ':building_id' => $data['building_id'],
                ':floor' => $data['floor'],
                ':room_name' => $data['room_name'],
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM rooms WHERE room_id = :id", [':id' => $id]);
    }
}
