<?php
namespace App\Models;

use App\Core\Database;

class User
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT u.*, r.name role_name, r.label role_label FROM users u
             JOIN roles r ON r.id=u.role_id ORDER BY u.id DESC");
    }
    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT u.*, r.name role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=?", [$id]);
    }
    public static function findByUsername(string $u): ?array
    {
        return Database::fetch(
            "SELECT u.*, r.name role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username=? LIMIT 1", [$u]);
    }
    public static function create(array $d): int
    {
        return Database::insert('users', [
            'role_id' => (int) $d['role_id'], 'username' => $d['username'],
            'email' => $d['email'] ?? null,
            'password_hash' => password_hash($d['password'], PASSWORD_BCRYPT),
            'full_name' => $d['full_name'], 'phone' => $d['phone'] ?? null,
            'status' => $d['status'] ?? 'active', 'employee_id' => $d['employee_id'] ?? null,
            'created_by' => $d['created_by'] ?? null,
        ]);
    }
    public static function update(int $id, array $d): void
    {
        $f = [];
        foreach (['role_id','username','email','full_name','phone','status','employee_id'] as $c)
            if (array_key_exists($c, $d)) $f[$c] = $d[$c] ?: null;
        if (!empty($d['password'])) $f['password_hash'] = password_hash($d['password'], PASSWORD_BCRYPT);
        if ($f) Database::update('users', $f, 'id = ?', [$id]);
    }
    public static function delete(int $id): void
    {
        Database::query("DELETE FROM users WHERE id=? AND role_id <> (SELECT id FROM roles WHERE name='super_admin')", [$id]);
    }
    public static function roles(): array { return Database::fetchAll("SELECT * FROM roles ORDER BY id"); }
    public static function logLogin(int $uid, string $res, ?string $reason = null): void
    {
        Database::insert('login_history', [
            'user_id' => $uid, 'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
            'result' => $res, 'reason' => $reason,
        ]);
    }
}