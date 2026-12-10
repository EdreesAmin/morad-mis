<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;

class SettingController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin']);
        
        $settings = Database::fetchAll("SELECT * FROM system_settings ORDER BY setting_group, setting_key");
        
        render('settings/index', [
            'settings' => $settings
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $data = $_POST['settings'] ?? [];
        
        foreach ($data as $key => $value) {
            Database::query(
                "UPDATE system_settings SET setting_value = :val, updated_by = :uid WHERE setting_key = :key",
                [
                    ':val' => $value,
                    ':uid' => Auth::id(),
                    ':key' => $key
                ]
            );
        }

        flash('success', 'Settings updated successfully.');
        redirect('index.php?page=settings');
    }

    public function profile(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        
        $user = Database::fetch("SELECT * FROM users WHERE id = :id", [':id' => Auth::id()]);
        
        render('settings/profile', [
            'user' => $user
        ]);
    }
}
