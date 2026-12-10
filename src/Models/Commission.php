<?php
namespace App\Models;

use App\Core\Database;

class Commission
{
    public static function forEmployee(int $eid): array
    {
        return Database::fetchAll(
            "SELECT cr.*, o.order_number FROM commission_records cr
             LEFT JOIN orders o ON o.id=cr.order_id WHERE cr.employee_id=? ORDER BY cr.id DESC", [$eid]);
    }
}