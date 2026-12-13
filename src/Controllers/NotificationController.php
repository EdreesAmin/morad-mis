<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Middleware\RoleMiddleware;
use App\Models\Notification;

class NotificationController
{
    public function index(): void
    {
        if (!Auth::check()) redirect('index.php?page=login');
        render('notifications/index', [
            'notifications' => Notification::all((int) Auth::id()),
        ]);
    }

    public function markRead(): void
    {
        if (!Auth::check()) redirect('index.php?page=login');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id) Notification::markRead($id, (int) Auth::id());

        redirect('index.php?page=notifications');
    }

    public function markAllRead(): void
    {
        if (!Auth::check()) redirect('index.php?page=login');
        Csrf::verify($_POST['csrf_token'] ?? null);

        Notification::markAllRead((int) Auth::id());
        flash('success', 'All notifications marked as read.');
        redirect('index.php?page=notifications');
    }
}
