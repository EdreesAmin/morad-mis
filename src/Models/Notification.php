<?php
namespace App\Models;

use App\Core\Database;

class Notification
{
    public static function unreadCount(int $userId): int
    {
        $row = Database::fetch(
            "SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = :uid AND is_read = 0",
            [':uid' => $userId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public static function all(int $userId, int $limit = 50): array
    {
        return Database::fetchAll(
            "SELECT * FROM notifications 
             WHERE user_id = :uid 
             ORDER BY created_at DESC 
             LIMIT " . (int) $limit,
            [':uid' => $userId]
        );
    }

    public static function markRead(int $id, int $userId): void
    {
        Database::query(
            "UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid",
            [':id' => $id, ':uid' => $userId]
        );
    }

    public static function markAllRead(int $userId): void
    {
        Database::query(
            "UPDATE notifications SET is_read = 1 WHERE user_id = :uid AND is_read = 0",
            [':uid' => $userId]
        );
    }
}
