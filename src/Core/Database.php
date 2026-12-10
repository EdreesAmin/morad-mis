<?php
namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $cfg = require BASE_PATH . '/config/database.php';
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']};charset={$cfg['charset']}";
            self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * Insert a row. All keys become named parameters (:col).
     */
    public static function insert(string $table, array $data): int
    {
        $cols  = array_keys($data);
        $place = array_map(fn($c) => ':' . $c, $cols);
        $sql   = "INSERT INTO {$table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $place) . ")";

        // Prefix all named parameters with : to match the SQL
        $params = [];
        foreach ($data as $k => $v) {
            $params[':' . $k] = $v;
        }

        self::query($sql, $params);
        return (int) self::pdo()->lastInsertId();
    }

    /**
     * Update a row. All keys become named parameters (:col).
     * $where must use named placeholders, e.g. "id = :where_id".
     * $whereParams must use the same keys (with : prefix), e.g. [':where_id' => 5].
     */
    public static function update(string $table, array $data, string $where, array $whereParams = []): void
    {
        $set = implode(', ', array_map(fn($c) => "{$c} = :{$c}", array_keys($data)));
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";

        // Prefix all named parameters with :
        $params = [];
        foreach ($data as $k => $v) {
            $params[':' . $k] = $v;
        }
        foreach ($whereParams as $k => $v) {
            $params[':' . ltrim($k, ':')] = $v;
        }

        self::query($sql, $params);
    }

    /**
     * Delete a row.
     */
    public static function delete(string $table, string $where, array $params = []): void
    {
        self::query("DELETE FROM {$table} WHERE {$where}", $params);
    }

    public static function transaction(callable $cb)
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $cb($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
