<?php
namespace App\Models;

use App\Core\Database;

class Product
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT p.*, c.name AS category_name,
                    COALESCE(p.quantity, 0) AS quantity_on_hand
             FROM products p
             LEFT JOIN product_categories c ON c.id = p.category_id
             ORDER BY p.id DESC");
    }

    public static function active(): array
    {
        return Database::fetchAll(
            "SELECT p.*, COALESCE(p.quantity, 0) AS quantity_on_hand
             FROM products p
             WHERE p.status = 'active'
             ORDER BY p.name");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM products WHERE id = :id", [':id' => $id]);
    }

    public static function create(array $d): int
    {
        return Database::insert('products', [
            'sku'                => $d['sku'],
            'name'               => $d['name'],
            'name_fa'            => $d['name_fa'] ?? null,
            'name_ps'            => $d['name_ps'] ?? null,
            'image_path'         => $d['image_path'] ?? null,
            'category_id'        => !empty($d['category_id']) ? (int) $d['category_id'] : null,
            'product_type'       => $d['product_type'] ?? null,
            'real_price'         => $d['real_price'] ?? 0,
            'sale_price'         => $d['sale_price'] ?? 0,
            'limit_price'        => $d['limit_price'] ?? 0, // NEW
            'currency_code'      => $d['currency_code'] ?? 'AFN',
            'quantity'           => $d['quantity'] ?? 0,
            'size_weight'        => $d['size_weight'] ?? null,
            'stock_alert_amount' => $d['stock_alert_amount'] ?? 0,
            'description'        => $d['description'] ?? null,
            'introduction'       => $d['introduction'] ?? null,
            'use_for'            => $d['use_for'] ?? null,
            'status'             => $d['status'] ?? 'active',
            'created_by'         => $d['created_by'] ?? auth_id(),
        ]);
    }

    public static function update(int $id, array $d): void
    {
        $fields = [
            'sku', 'name', 'name_fa', 'name_ps', 'image_path', 'category_id', 'product_type',
            'real_price', 'sale_price', 'limit_price', 'currency_code', 'quantity',
            'size_weight', 'stock_alert_amount', 'description', 'introduction', 'use_for', 'status',
        ];
        $f = array_intersect_key($d, array_flip($fields));
        if ($f) {
            $f['updated_by'] = auth_id();
            Database::update('products', $f, 'id = :id', [':id' => $id]);
        }
    }

    public static function delete(int $id): void
    {
        Database::query("DELETE FROM products WHERE id = :id", [':id' => $id]);
    }

    public static function categories(): array
    {
        return Database::fetchAll(
            "SELECT * FROM product_categories WHERE status = 'active' ORDER BY name");
    }
}
