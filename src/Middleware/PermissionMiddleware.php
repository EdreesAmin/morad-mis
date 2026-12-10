<?php
namespace App\Middleware;

use App\Core\Auth;
use App\Core\Database;

class PermissionMiddleware
{
    public static function handle(string $permission): void
    {
        if (!Auth::check()) redirect('index.php?page=login');
        $uid = Auth::id();

        // Check explicit override first
        $override = Database::fetch(
            "SELECT upo.allow FROM user_permission_overrides upo
             JOIN permissions p ON p.id = upo.permission_id
             WHERE upo.user_id = ? AND p.code = ?", [$uid, $permission]);
        if ($override !== null) {
            if ((int) $override['allow'] === 1) return;
            http_response_code(403); exit('Forbidden: permission denied');
        }

        // Fall back to role-based permission
        $granted = Database::fetch(
            "SELECT 1 AS ok FROM role_permissions rp
             JOIN permissions p ON p.id = rp.permission_id
             JOIN users u ON u.role_id = rp.role_id
             WHERE u.id = ? AND p.code = ?", [$uid, $permission]);
        if (!$granted) { http_response_code(403); exit('Forbidden: permission denied'); }
    }
}