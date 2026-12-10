<?php
namespace App\Core;

class Logger
{
    public static function log(string $level, string $msg, array $ctx = []): void
    {
        $dir = STORAGE_DIR . '/logs';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $line = sprintf(
            "[%s] %s: %s %s\n",
            date('Y-m-d H:i:s'), strtoupper($level), $msg, $ctx ? json_encode($ctx) : ''
        );
        @file_put_contents($dir . '/' . date('Y-m-d') . '.log', $line, FILE_APPEND);
    }
    public static function info(string $m, array $c = []): void  { self::log('info', $m, $c); }
    public static function error(string $m, array $c = []): void { self::log('error', $m, $c); }
    public static function audit(int $uid, string $action, ?string $entity = null, ?int $eid = null, array $old = [], array $new = []): void
    {
        try {
            Database::insert('audit_logs', [
                'user_id'     => $uid,
                'action'      => $action,
                'entity_type' => $entity,
                'entity_id'   => $eid,
                'old_values'  => $old ? json_encode($old) : null,
                'new_values'  => $new ? json_encode($new) : null,
                'ip_address'  => Request::ip(),
            ]);
        } catch (\Throwable $e) { self::error('audit fail: ' . $e->getMessage()); }
    }
}