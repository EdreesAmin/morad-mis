<?php
namespace App\Core;

class Request
{
    public static function method(): string { return $_SERVER['REQUEST_METHOD'] ?? 'GET'; }
    public static function input(string $k, $d = null) { return $_POST[$k] ?? $_GET[$k] ?? $d; }
    public static function all(): array { return array_merge($_GET, $_POST); }
    public static function post(string $k, $d = null) { return $_POST[$k] ?? $d; }
    public static function get(string $k, $d = null) { return $_GET[$k] ?? $d; }
    public static function int(string $k, int $d = 0): int { return (int) self::input($k, $d); }
    public static function file(string $k): ?array { return $_FILES[$k] ?? null; }
    public static function ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
    public static function ua(): string { return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250); }
}