<?php
class Database {
    private static ?PDO $pdo = null;
    public static function pdo(): PDO {
        if (self::$pdo === null) {
            $host = getenv('DB_HOST') ?: 'db';
            $name = getenv('DB_NAME') ?: 'myflow';
            $user = getenv('DB_USER') ?: 'myflow';
            $pass = getenv('DB_PASSWORD') ?: '';
            $dsn  = "mysql:host=$host;dbname=$name;charset=utf8mb4";
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
    public static function q(string $sql, array $args = []): array {
        $st = self::pdo()->prepare($sql); $st->execute($args); return $st->fetchAll();
    }
    public static function one(string $sql, array $args = []): ?array {
        $st = self::pdo()->prepare($sql); $st->execute($args);
        $row = $st->fetch(); return $row ?: null;
    }
    public static function exec(string $sql, array $args = []): int {
        $st = self::pdo()->prepare($sql); $st->execute($args);
        return (int) self::pdo()->lastInsertId();
    }
}
