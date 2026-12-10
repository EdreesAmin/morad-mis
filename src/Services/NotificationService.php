<?php
namespace App\Services;

use App\Core\Database;

class NotificationService
{
    public static function notify(int $userId, string $type, string $title, ?string $msg = null, ?string $link = null): void
    {
        Database::insert('notifications', [
            'user_id' => $userId, 'type' => $type, 'title' => $title, 'message' => $msg, 'link' => $link,
        ]);
    }

    public static function notifyRole(string $role, string $type, string $title, ?string $msg = null, ?string $link = null): void
    {
        $users = Database::fetchAll(
            "SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name=? AND u.status='active'", [$role]);
        foreach ($users as $u) self::notify((int) $u['id'], $type, $title, $msg, $link);
    }
}