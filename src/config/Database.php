<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $driver = Env::get('DB_DRIVER', 'sqlite');
        $path = Env::get('DB_PATH', 'database/inventory.sqlite');

        if ($driver !== 'sqlite') {
            throw new RuntimeException(sprintf('Unsupported DB_DRIVER: %s', $driver));
        }

        // PHP 8.6 moved SQLite constants into the Pdo\Sqlite namespace.
        $openFlags = defined('Pdo\Sqlite::OPEN_READWRITE')
            ? Pdo\Sqlite::OPEN_READWRITE | Pdo\Sqlite::OPEN_CREATE
            : SQLITE_OPEN_READWRITE | SQLITE_OPEN_CREATE;
        $openFlagsAttr = defined('Pdo\Sqlite::ATTR_OPEN_FLAGS')
            ? Pdo\Sqlite::ATTR_OPEN_FLAGS
            : PDO::SQLITE_ATTR_OPEN_FLAGS;

        $dsn = sprintf('sqlite:%s', $path);
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            $openFlagsAttr => $openFlags,
        ];

        self::$pdo = new PDO($dsn, null, null, $options);
        self::$pdo->exec('PRAGMA foreign_keys = ON');

        return self::$pdo;
    }

    private function __construct() {}
    private function __clone() {}
}
