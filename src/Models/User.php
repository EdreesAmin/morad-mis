<?php
namespace App\Models;

use App\Core\Database;

class User
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT u.*, r.display_name AS role_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             ORDER BY u.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT u.*, r.display_name AS role_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id", [':id' => $id]);
    }

    public static function findByUsername(string $username): ?array
    {
        return Database::fetch(
            "SELECT u.*, r.display_name AS role_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             WHERE u.username = :u LIMIT 1", [':u' => $username]);
    }

    public static function roles(): array
    {
        return Database::fetchAll("SELECT id, name, display_name FROM roles ORDER BY id");
    }

    public static function create(array $d): int
    {
        return Database::insert('users', $d);
    }

    public static function update(int $id, array $d): void
    {
        Database::update('users', $d, 'id = :id', [':id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::delete('users', 'id = :id', [':id' => $id]);
    }
}
