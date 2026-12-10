<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', __DIR__);

// Load .env
if (file_exists(BASE_PATH . '/.env')) {
    foreach (file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        putenv(trim($k) . '=' . trim($v, " \t\n\r\0\x0B\"'"));
    }
}

require BASE_PATH . '/config/constants.php';
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/src/Core/Helpers.php';

spl_autoload_register(function (string $class) {
    if (!str_starts_with($class, 'App\\')) return;

    $rel  = str_replace('\\', '/', substr($class, 4));
    $path = BASE_PATH . '/src/' . $rel . '.php';

    if (file_exists($path)) { require $path; return; }

    $parts = explode('/', $rel);
    $dir   = BASE_PATH . '/src';
    $last  = count($parts) - 1;

    foreach ($parts as $i => $part) {
        if (!is_dir($dir)) return;
        $target = ($i === $last) ? $part . '.php' : $part;
        $match  = null;

        foreach (scandir($dir) as $entry) {
            if ($entry === '.' || $entry === '..') continue;
            if (strcasecmp($entry, $target) === 0) { $match = $entry; break; }
        }
        if ($match === null) return;
        $dir .= '/' . $match;
    }

    if (is_file($dir)) require $dir;
});

\App\Core\Auth::boot();

// Auto-login from remember-me cookie
if (!\App\Core\Auth::check() && !empty($_COOKIE['morad_remember'])) {
    \App\Core\Auth::loginFromCookie();
}

// Dispatch HTTP routes only
if (PHP_SAPI !== 'cli') {
    $routes = require BASE_PATH . '/routes/web.php';
    $router = new \App\Core\Router($routes);
    $router->dispatch();
}

if (PHP_SAPI !== 'cli' && ob_get_level() > 0) {
    ob_end_flush();
}
