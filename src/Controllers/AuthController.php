<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\User;

class AuthController
{
    /**
     * Show the login form.
     */
    public function index(): void
    {
        if (Auth::check()) {
            redirect('index.php?page=dashboard');
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        require BASE_PATH . '/views/layouts/auth.php';
    }

    /**
     * Handle login form POST.
     */
    public function authenticate(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = !empty($_POST['remember_me']);

        $row = User::findByUsername($username);

        if (!$row || ($row['status'] ?? '') !== 'active' || !password_verify($password, $row['password_hash'])) {
            if ($row) {
                try { User::logLogin((int) $row['id'], 'failure', 'bad_credentials'); } catch (\Throwable) {}
            }
            $_SESSION['login_error'] = 'Invalid credentials or inactive account.';
            redirect('index.php?page=login');
        }

        try { User::logLogin((int) $row['id'], 'success'); } catch (\Throwable) {}
        try {
            Database::query("UPDATE users SET last_login_at = NOW() WHERE id = ?", [$row['id']]);
        } catch (\Throwable) {}

        Auth::login($row);

        // Remember-me cookie (30 days)
        if ($remember) {
            Auth::rememberMe((int) $row['id']);
        }

        redirect('index.php?page=dashboard');
    }

    /**
     * Logout — clears session AND remember-me cookie.
     */
    public function logout(): void
    {
        Auth::forgetMe();
        Auth::logout();
        redirect('index.php?page=login');
    }

    /**
     * Forgot password page.
     */
    public function forgot(): void
    {
        \render('auth/forgot', ['title' => 'Forgot Password']);
    }
}