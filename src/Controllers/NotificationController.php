<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Models\Notification;

class NotificationController
{
    public function index(): void
    {
        render('notifications/index', ['items' => Notification::forUser((int) Auth::id(), 100)]);
    }
    public function markRead(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);
        Notification::markRead((int) $_POST['id'], (int) Auth::id());
        redirect('index.php?page=notifications');
    }
    public function markAllRead(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);
        Notification::markAllRead((int) Auth::id());
        redirect('index.php?page=notifications');
    }
}