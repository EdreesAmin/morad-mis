<?php
namespace App\Core;

class Auth
{
    /**
     * Boot the auth system (start session, check remember me, etc.)
     */
    public static function boot(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        self::loginFromCookie();
    }

    /**
     * Auto-login via remember-me cookie
     */
    public static function loginFromCookie(): void
    {
        if (empty($_SESSION['user']) && !empty($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            try {
                $row = Database::fetch(
                    "SELECT u.*, r.display_name AS role_name 
                     FROM remember_tokens rt
                     JOIN users u ON u.id = rt.user_id
                     LEFT JOIN roles r ON r.id = u.role_id
                     WHERE rt.token = :t AND rt.expires_at > NOW() LIMIT 1",
                    [':t' => $token]
                );
                if ($row) {
                    self::login($row);
                }
            } catch (\Throwable $e) {
                // Ignore if remember_tokens table is missing
            }
        }
    }

    public static function login(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $roleName = $user['role_name'] ?? null;
        if (!$roleName && !empty($user['role_id'])) {
            $r = Database::fetch("SELECT display_name FROM roles WHERE id = :id", [':id' => $user['role_id']]);
            $roleName = $r['display_name'] ?? 'employee';
        }

        $roleSlug = strtolower(str_replace(' ', '_', (string)$roleName));

        $_SESSION['user'] = [
            'id'        => $user['id'],
            'username'  => $user['username'],
            'email'     => $user['email'] ?? null,
            'photo'     => $user['photo'] ?? null,
            'role_id'   => $user['role_id'] ?? null,
            'role'      => $roleName,       // "Super Admin"
            'role_slug' => $roleSlug,       // "super_admin"
            'role_name' => $roleName,
        ];
    }

    public static function rememberMe(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+30 days'));

        try {
            Database::insert('remember_tokens', [
                'user_id'    => $userId,
                'token'      => $token,
                'expires_at' => $expires,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            setcookie('remember_token', $token, [
                'expires'  => strtotime('+30 days'),
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } catch (\Throwable $e) {
            // ignore
        }
    }

    public static function forgetMe(): void
    {
        if (!empty($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            try {
                Database::query("DELETE FROM remember_tokens WHERE token = ?", [$token]);
            } catch (\Throwable $e) {
                // Ignore if table doesn't exist
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }

    public static function logout(): void
    {
        self::forgetMe();

        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return (int) ($_SESSION['user']['id'] ?? 0) ?: null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function roleSlug(): ?string
    {
        return $_SESSION['user']['role_slug'] ?? null;
    }

    public static function employeeId(): ?int
    {
        if (!self::check()) return null;
        $u = Database::fetch("SELECT id FROM employees WHERE user_id = :uid LIMIT 1", [':uid' => self::id()]);
        return $u['id'] ? (int) $u['id'] : null;
    }

    public static function is($role): bool
    {
        if (is_array($role)) {
            return in_array(self::role(), $role, true) || in_array(self::roleSlug(), $role, true);
        }
        return self::role() === $role || self::roleSlug() === $role;
    }

    public static function can(array $roles): bool
    {
        $currentRole = self::role();
        $currentSlug = self::roleSlug();
        
        foreach ($roles as $allowed) {
            $allowedSlug = strtolower(str_replace(' ', '_', $allowed));
            $allowedName = ucwords(str_replace('_', ' ', $allowed));
            
            if ($currentRole === $allowed || $currentSlug === $allowed 
                || $currentRole === $allowedName || $currentSlug === $allowedSlug) {
                return true;
            }
        }
        return false;
    }
}
