<?php
namespace App\Models;

use App\Core\Database;

class Notification
{
    public static function forUser(int $uid, int $limit = 30): array
    {
        return Database::fetchAll(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY id DESC LIMIT ?", [$uid, $limit]);
    }

    public static function unreadCount(int $uid): int
    {
        return (int) (Database::fetch(
            "SELECT COUNT(*) c FROM notifications WHERE user_id = ? AND is_read = 0",
            [$uid])['c'] ?? 0);
    }

    public static function markRead(int $id, int $uid): void
    {
        Database::query(
            "UPDATE notifications SET is_read = 1, read_at = NOW()
             WHERE id = ? AND user_id = ?", [$id, $uid]);
    }

    public static function markAllRead(int $uid): void
    {
        Database::query(
            "UPDATE notifications SET is_read = 1, read_at = NOW()
             WHERE user_id = ? AND is_read = 0", [$uid]);
    }
}
