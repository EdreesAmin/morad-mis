<?php

if (!function_exists('e')) {
    function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
}

if (!function_exists('url')) {
    function url(string $page, array $params = []): string {
        return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
    }
}

if (!function_exists('redirect')) {
    function redirect(string $u): void { header('Location: ' . $u); exit; }
}

if (!function_exists('flash')) {
    function flash(string $t, string $m): void { $_SESSION['_flash'][] = ['type' => $t, 'msg' => $m]; }
    function flash_all(): array { $f = $_SESSION['_flash'] ?? []; unset($_SESSION['_flash']); return $f; }
}

if (!function_exists('old')) {
    function old(string $k, $d = '') { return $_SESSION['_old'][$k] ?? $d; }
    function remember_old(array $d): void { $_SESSION['_old'] = $d; }
    function clear_old(): void { unset($_SESSION['_old']); }
}

if (!function_exists('errors')) {
    function set_errors(array $e): void { $_SESSION['_errors'] = $e; }
    function get_errors(): array { $e = $_SESSION['_errors'] ?? []; unset($_SESSION['_errors']); return $e; }
    function err(array $e, string $k): string { return e($e[$k] ?? ''); }
}

if (!function_exists('auth')) {
    function auth() { return \App\Core\Auth::user(); }
    function auth_id(): ?int { return \App\Core\Auth::id(); }
    function auth_role(): ?string { return \App\Core\Auth::roleSlug() ?? \App\Core\Auth::role(); }
    function auth_employee_id(): ?int { return \App\Core\Auth::employeeId(); }
}

if (!function_exists('money')) {
    function money($n, string $c = 'AFN'): string { return number_format((float) $n, 2) . ' ' . $c; }
}

if (!function_exists('now')) {
    function now(): string { return date('Y-m-d H:i:s'); }
}

/**
 * Render a view inside the layout.
 * Loads the view into $content, then wraps it in views/layouts/app.php
 */
if (!function_exists('render')) {
    function render(string $view, array $data = []): void {
        $viewFile = BASE_PATH . '/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found: " . e($view);
            return;
        }
        
        extract($data);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        
        $layoutFile = BASE_PATH . '/views/layouts/app.php';
        if (!file_exists($layoutFile)) {
            http_response_code(500);
            echo "Layout not found: views/layouts/app.php";
            return;
        }
        require $layoutFile;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string { return \App\Core\Csrf::field(); }
}

if (!function_exists('generate_code')) {
    function generate_code(string $prefix, string $table, string $col = 'id', int $pad = 5): string {
        $r = \App\Core\Database::fetch("SELECT MAX(id) AS m FROM {$table}");
        $next = ((int) ($r['m'] ?? 0)) + 1;
        return $prefix . '-' . str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('upload_file')) {
    function upload_file(array $file, string $folder): ?string {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
        if ($file['size'] > (defined('UPLOAD_MAX_BYTES') ? UPLOAD_MAX_BYTES : 8388608)) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif','pdf'];
        if (!in_array($ext, $allowed, true)) return null;
        $dir = (defined('UPLOAD_DIR') ? UPLOAD_DIR : BASE_PATH . '/public/uploads') . '/' . $folder;
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) return null;
        return $folder . '/' . $name;
    }
}
