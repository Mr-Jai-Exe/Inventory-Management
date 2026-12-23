<?php

declare(strict_types=1);

/**
 * Seeds a default admin account so the app is usable immediately.
 * Password is hashed at runtime with password_hash() (never stored plaintext).
 * Default: admin / admin123  (change on first login).
 */

require __DIR__ . '/../vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Config\Database;

$db = Database::connection();

// Default admin seed (idempotent)
$existing = $db->prepare('SELECT id FROM users WHERE username = :username');
$existing->execute([':username' => 'admin']);
if ($existing->fetch() === false) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO users (fullname, email, username, password, role)
                  VALUES (:fullname, :email, :username, :password, 'admin')")
        ->execute([
            ':fullname' => 'System Administrator',
            ':email' => 'admin@example.local',
            ':username' => 'admin',
            ':password' => $hash,
        ]);
    echo "Seeded default admin: admin / admin123\n";
} else {
    echo "Default admin already exists.\n";
}

// Minimal reference data (idempotent)
$seed = function (string $table, string $column, array $values) use ($db): void {
    foreach ($values as $value) {
        $exists = $db->prepare("SELECT 1 FROM $table WHERE $column = :v LIMIT 1");
        $exists->execute([':v' => $value]);
        if ($exists->fetch() === false) {
            $db->prepare("INSERT INTO $table ($column) VALUES (:v)")
                ->execute([':v' => $value]);
        }
    }
};

$seed('departments', 'department_name', ['Information Technology', 'Human Resources', 'Finance']);
$seed('buildings', 'building_name', ['Main Building', 'Annex']);

$seedRooms = function (string $roomName, string $buildingName) use ($db): void {
    $b = $db->prepare('SELECT building_id FROM buildings WHERE building_name = :b LIMIT 1');
    $b->execute([':b' => $buildingName]);
    $building = $b->fetch();
    if ($building === false) {
        return;
    }
    $r = $db->prepare('SELECT 1 FROM rooms WHERE room_name = :r AND building_id = :b LIMIT 1');
    $r->execute([':r' => $roomName, ':b' => $building['building_id']]);
    if ($r->fetch() === false) {
        $db->prepare('INSERT INTO rooms (building_id, floor, room_name) VALUES (:b, :f, :r)')
            ->execute([':b' => $building['building_id'], ':f' => 1, ':r' => $roomName]);
    }
};

$seedRooms('101', 'Main Building');
$seedRooms('102', 'Main Building');
$seedRooms('201', 'Annex');

$seedCategories = [
    ['Fixed Asset', 'Laptop'],
    ['Fixed Asset', 'Desktop'],
    ['Consumable', 'Paper'],
    ['Consumable', 'Toner'],
    ['Others', 'Other'],
];
foreach ($seedCategories as [$itemType, $categoryName]) {
    $exists = $db->prepare('SELECT 1 FROM category WHERE category_name = :cn LIMIT 1');
    $exists->execute([':cn' => $categoryName]);
    if ($exists->fetch() === false) {
        $db->prepare('INSERT INTO category (item_type, category_name, min_threshold) VALUES (:it, :cn, 0)')
            ->execute([':it' => $itemType, ':cn' => $categoryName]);
    }
}

// Seed a few default admin codes (idempotent by code).
$adminId = (int) $db->query("SELECT id FROM users WHERE role = 'admin' ORDER BY id LIMIT 1")->fetchColumn() ?? 0;
$defaultCodes = ['ADMIN001', 'ADMIN002', 'ADMIN003'];
$expiresAt = date('Y-m-d H:i:s', time() + 3600);
foreach ($defaultCodes as $code) {
    $exists = $db->prepare('SELECT 1 FROM admin_codes WHERE code = :c LIMIT 1');
    $exists->execute([':c' => $code]);
    if ($exists->fetch() === false) {
        $db->prepare('INSERT INTO admin_codes (code, status, created_at, expires_at, used_by)
                      VALUES (:c, :s, :ca, :ea, :ub)')
            ->execute([
                ':c' => $code,
                ':s' => 'available',
                ':ca' => date('Y-m-d H:i:s'),
                ':ea' => $expiresAt,
                ':ub' => $adminId > 0 ? $adminId : null,
            ]);
    }
}

echo "Seed complete.\n";
