<?php

declare(strict_types=1);

namespace App\Models;

class Building extends Model
{
    protected string $table = 'buildings';

    public function all(): array
    {
        return $this->rows("SELECT * FROM buildings ORDER BY building_name");
    }

    public function create(string $name): int
    {
        return $this->insert("INSERT INTO buildings (building_name) VALUES (:name)", [':name' => $name]);
    }

    public function delete(int $id): void
    {
        $this->query("DELETE FROM buildings WHERE building_id = :id", [':id' => $id]);
    }
}
