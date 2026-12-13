<?php
namespace App\Services;

use App\Core\Database;

class NotificationService
{
    /**
     * Send a notification to a single user.
     */
    public static function notify(int $userId, string $type, string $title, ?string $message = null, ?string $link = null): void
    {
        Database::insert('notifications', [
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
            'is_read' => 0,
        ]);
    }

    /**
     * Send a notification to all users with a given role.
     */
    public static function notifyRole(string $roleName, string $type, string $title, ?string $message = null, ?string $link = null): void
    {
        $users = Database::fetchAll(
            "SELECT u.id 
             FROM users u 
             JOIN roles r ON r.id = u.role_id 
             WHERE r.name = :r OR LOWER(REPLACE(r.display_name, ' ', '_')) = :r2",
            [':r' => $roleName, ':r2' => $roleName]
        );

        foreach ($users as $u) {
            self::notify((int) $u['id'], $type, $title, $message, $link);
        }
    }
}
