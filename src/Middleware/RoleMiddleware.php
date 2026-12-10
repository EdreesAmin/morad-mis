<?php
namespace App\Middleware;

use App\Core\Auth;

class RoleMiddleware
{
    public static function handle(array $roles): void
    {
        if (!Auth::check()) redirect('index.php?page=login');
        if (!Auth::can($roles)) { http_response_code(403); exit('Forbidden: insufficient role'); }
    }
}