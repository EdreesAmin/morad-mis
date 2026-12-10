<?php
namespace App\Core;

class Response
{
    public static function json($data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data); exit;
    }
    public static function redirect(string $url): void { header('Location: ' . $url); exit; }
    public static function back(): void { self::redirect($_SERVER['HTTP_REFERER'] ?? 'index.php'); }
    public static function forbidden(): void { http_response_code(403); exit('Forbidden'); }
    public static function notFound(): void { http_response_code(404); exit('Not Found'); }
}