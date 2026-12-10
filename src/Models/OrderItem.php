<?php
namespace App\Models;

use App\Core\Database;

class OrderItem
{
    public static function forOrder(int $oid): array
    {
        return Database::fetchAll("SELECT * FROM order_items WHERE order_id=?", [$oid]);
    }
    public static function create(array $d): int
    {
        return Database::insert('order_items', $d);
    }
}