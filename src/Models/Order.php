<?php
namespace App\Models;

use App\Core\Database;

class Order
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT o.*,
                    c.full_name AS customer_name,
                    c.phone AS customer_phone,
                    c.address AS customer_address,
                    e.full_name AS seller_name,
                    p.name AS province_name,
                    d.name AS district_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             LEFT JOIN employees e ON e.id = o.employee_id
             LEFT JOIN provinces p ON p.id = c.province_id
             LEFT JOIN districts d ON d.id = c.district_id
             ORDER BY o.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT o.*,
                    c.full_name AS customer_name,
                    c.phone AS customer_phone,
                    c.address AS customer_address,
                    e.full_name AS seller_name,
                    p.name AS province_name,
                    d.name AS district_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             LEFT JOIN employees e ON e.id = o.employee_id
             LEFT JOIN provinces p ON p.id = c.province_id
             LEFT JOIN districts d ON d.id = c.district_id
             WHERE o.id = :id", [':id' => $id]);
    }

    public static function items(int $orderId): array
    {
        return Database::fetchAll(
            "SELECT oi.*, p.name AS product_name, p.sku, p.image_path
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :oid", [':oid' => $orderId]);
    }

    public static function statusHistory(int $orderId): array
    {
        return Database::fetchAll(
            "SELECT h.*, u.username AS changed_by_name
             FROM order_status_history h
             LEFT JOIN users u ON u.id = h.changed_by
             WHERE h.order_id = :oid
             ORDER BY h.id DESC", [':oid' => $orderId]);
    }

    public static function create(array $o, array $items): int
    {
        return Database::transaction(function () use ($o, $items) {
            $empId = $o['employee_id'] ?? null;
            if (!$empId) {
                $u = Database::fetch(
                    "SELECT id FROM employees WHERE user_id = :uid LIMIT 1",
                    [':uid' => auth_id()]
                );
                $empId = $u['id'] ?? null;
            }

            $oid = Database::insert('orders', [
                'order_number'             => $o['order_number'],
                'customer_id'              => (int) $o['customer_id'],
                'employee_id'              => $empId ? (int) $empId : null,
                'order_date'               => now(),
                'status'                   => 'pending_review',
                'subtotal'                 => $o['subtotal'],
                'discount_amount'          => $o['discount_amount'] ?? 0,
                'total_amount'             => $o['total_amount'],
                'currency_code'            => 'AFN',
                'delivery_cost'            => $o['delivery_cost'] ?? 0,
                'delivery_customer_charge' => $o['delivery_customer_charge'] ?? 0,
                'delivery_payer'           => $o['delivery_payer'] ?? 'customer',
                'notes'                    => $o['notes'] ?? null,
                'created_by'               => auth_id(),
            ]);

            foreach ($items as $it) {
                Database::insert('order_items', [
                    'order_id'        => $oid,
                    'product_id'      => (int) $it['product_id'],
                    'product_name'    => $it['product_name'] ?? '',
                    'sku'             => $it['sku'] ?? '',
                    'quantity'        => $it['quantity'],
                    'unit_price'      => $it['unit_price'],
                    'unit_cost'       => $it['unit_cost'],
                    'discount_amount' => $it['discount_amount'] ?? 0,
                    'line_total'      => ($it['quantity'] * $it['unit_price']) - ($it['discount_amount'] ?? 0),
                ]);
            }

            Database::insert('order_status_history', [
                'order_id'   => $oid,
                'old_status' => null,
                'new_status' => 'pending_review',
                'changed_by' => auth_id(),
            ]);

            return $oid;
        });
    }

    public static function updateStatus(int $id, string $new, ?string $note = null): void
    {
        $cur = self::find($id);
        if (!$cur) throw new \RuntimeException('Order not found');

        $upd = ['status' => $new];
        if ($new === 'confirmed') $upd['confirmed_at'] = now();
        if ($new === 'completed') $upd['completed_at'] = now();
        if ($new === 'cancelled') $upd['cancelled_at'] = now();

        Database::update('orders', $upd, 'id = :id', [':id' => $id]);

        Database::insert('order_status_history', [
            'order_id'   => $id,
            'old_status' => $cur['status'],
            'new_status' => $new,
            'notes'      => $note,
            'changed_by' => auth_id(),
        ]);
    }
}
