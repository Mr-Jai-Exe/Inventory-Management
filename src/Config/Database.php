<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;
    private static ?array $referenceDataCache = [];
    private static bool $cacheEnabled = true;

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

        // Resolve a relative DB_PATH against the project root (this file lives at
        // src/Config/Database.php, so two levels up is the project root) so the
        // app works no matter what the current working directory is.
        $isAbsolute = (strlen($path) >= 2 && ctype_alpha($path[0]) && $path[1] === ':')
            || $path[0] === '/' || $path[0] === '\\';
        if (!$isAbsolute) {
            $root = dirname(__DIR__, 2);
            $path = $root . '/' . $path;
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

        try {
            self::$pdo = new PDO($dsn, null, null, $options);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        } catch (\Throwable $e) {
            error_log("DB OPEN FAILED path=$path error=" . $e->getMessage(), 3, __DIR__ . '/dbg.log');
            throw $e;
        }

        return self::$pdo;
    }

    public static function getReferenceData(string $cacheKey, string $sql, array $params = []): array
    {
        if (!self::$cacheEnabled) {
            return self::rows($sql, $params);
        }

        // Check cache
        if (isset(self::$referenceDataCache[$cacheKey])) {
            return self::$referenceDataCache[$cacheKey];
        }

        $result = self::rows($sql, $params);
        self::$referenceDataCache[$cacheKey] = $result;
        return $result;
    }

    public static function clearReferenceDataCache(): void
    {
        self::$referenceDataCache = [];
    }

    public static function rows(string $sql, array $params = []): array
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function row(string $sql, array $params = []): ?array
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}