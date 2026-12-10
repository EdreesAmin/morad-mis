<?php
namespace App\Models;

use App\Core\Database;

class Customer
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT c.*,
                    p.name AS province_name,
                    d.name AS district_name,
                    (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) AS order_count
             FROM customers c
             LEFT JOIN provinces p ON p.id = c.province_id
             LEFT JOIN districts d ON d.id = c.district_id
             ORDER BY c.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM customers WHERE id = ?", [$id]);
    }

    public static function search(string $q): array
    {
        return Database::fetchAll(
            "SELECT c.*,
                    p.name AS province_name,
                    d.name AS district_name
             FROM customers c
             LEFT JOIN provinces p ON p.id = c.province_id
             LEFT JOIN districts d ON d.id = c.district_id
             WHERE c.full_name LIKE ? OR c.phone LIKE ?
             LIMIT 30", ["%{$q}%", "%{$q}%"]);
    }

    public static function create(array $d): int
    {
        return Database::insert('customers', [
            'full_name'   => $d['full_name'],
            'phone'       => $d['phone'],
            'whatsapp'    => $d['whatsapp'] ?? null,
            'province_id' => !empty($d['province_id']) ? (int) $d['province_id'] : null,
            'district_id' => !empty($d['district_id']) ? (int) $d['district_id'] : null,
            'address'     => $d['address'] ?? null,
            'description' => $d['description'] ?? null,
            'created_by'  => $d['created_by'] ?? auth_id(),
        ]);
    }

    public static function update(int $id, array $d): void
    {
        $fields = ['full_name','phone','whatsapp','province_id','district_id','address','description'];
        $f = array_intersect_key($d, array_flip($fields));
        if ($f) Database::update('customers', $f, 'id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        Database::query("DELETE FROM customers WHERE id = ?", [$id]);
    }
}
