<?php
namespace App\Core;

use App\Core\Database;

class Auth
{
    public static function boot(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function employeeId(): ?int
    {
        $eid = $_SESSION['user']['employee_id'] ?? null;
        return $eid !== null ? (int) $eid : null;
    }

    public static function can(array $roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function login(array $u): void
    {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'          => (int) $u['id'],
            'username'    => $u['username']  ?? '',
            'full_name'   => $u['full_name'] ?? ($u['username'] ?? ''),
            'role'        => $u['role_name'] ?? '',
            'role_id'     => (int) ($u['role_id'] ?? 0),
            'employee_id' => $u['employee_id'] ?? null,
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $p['path'],
                $p['domain'],
                $p['secure'],
                $p['httponly']
            );
        }

        session_destroy();
    }

    // ── Remember-me ─────────────────────────────────────────────

    public static function rememberMe(int $userId): void
    {
        try {
            Database::query("DELETE FROM remember_tokens WHERE user_id = ?", [$userId]);
        } catch (\Throwable $e) {
            return;
        }

        $selector      = bin2hex(random_bytes(12));
        $validator     = bin2hex(random_bytes(32));
        $validatorHash = hash('sha256', $validator);
        $expiresAt     = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);

        try {
            Database::insert('remember_tokens', [
                'user_id'        => $userId,
                'selector'       => $selector,
                'validator_hash' => $validatorHash,
                'expires_at'     => $expiresAt,
            ]);
        } catch (\Throwable $e) {
            return;
        }

        setcookie('morad_remember', $selector . ':' . $validator, [
            'expires'  => time() + 60 * 60 * 24 * 30,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function loginFromCookie(): bool
    {
        $cookie = $_COOKIE['morad_remember'] ?? '';
        if (!$cookie || !str_contains($cookie, ':')) {
            return false;
        }

        [$selector, $validator] = explode(':', $cookie, 2);
        if (strlen($selector) !== 24 || strlen($validator) !== 64) {
            return false;
        }

        try {
            $row = Database::fetch(
                "SELECT rt.*, u.username, u.status, u.role_id, r.name AS role_name
                 FROM remember_tokens rt
                 JOIN users u ON u.id = rt.user_id
                 JOIN roles r ON r.id = u.role_id
                 WHERE rt.selector = ?
                 LIMIT 1",
                [$selector]
            );
        } catch (\Throwable $e) {
            return false;
        }

        if (!$row) return false;
        if (($row['status'] ?? '') !== 'active') return false;

        if (strtotime($row['expires_at']) < time()) {
            try {
                Database::query("DELETE FROM remember_tokens WHERE id = ?", [$row['id']]);
            } catch (\Throwable) {}
            return false;
        }

        if (!hash_equals((string) $row['validator_hash'], hash('sha256', $validator))) {
            try {
                Database::query("DELETE FROM remember_tokens WHERE user_id = ?", [$row['user_id']]);
            } catch (\Throwable) {}
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'          => (int) $row['user_id'],
            'username'    => $row['username']  ?? '',
            'full_name'   => $row['username']  ?? '',
            'role'        => $row['role_name'] ?? '',
            'role_id'     => (int) ($row['role_id'] ?? 0),
            'employee_id' => null,
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        self::rememberMe((int) $row['user_id']);

        return true;
    }

    public static function forgetMe(): void
    {
        $cookie = $_COOKIE['morad_remember'] ?? '';
        if ($cookie && str_contains($cookie, ':')) {
            [$selector] = explode(':', $cookie, 2);
            if ($selector) {
                try {
                    Database::query("DELETE FROM remember_tokens WHERE selector = ?", [$selector]);
                } catch (\Throwable) {}
            }
        }

        setcookie('morad_remember', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}