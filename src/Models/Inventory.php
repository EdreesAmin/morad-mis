<?php
namespace App\Models;

use App\Core\Database;

class Inventory
{
    /**
     * All product stock balances.
     * Uses the schema's actual column names:
     *   inventory_balances.quantity  (not quantity_on_hand)
     */
    public static function balances(): array
    {
        return Database::fetchAll(
            "SELECT p.id AS product_id, p.sku, p.name,
                    COALESCE(p.stock_alert_amount, 0) AS stock_alert_amount,
                    COALESCE(ib.quantity, 0) AS quantity_on_hand
             FROM products p
             LEFT JOIN inventory_balances ib ON ib.product_id = p.id
             ORDER BY p.name");
    }

    /**
     * Products whose stock has hit or fallen below the alert threshold.
     */
    public static function lowStock(): array
    {
        return Database::fetchAll(
            "SELECT p.id, p.sku, p.name,
                    COALESCE(p.stock_alert_amount, 0) AS stock_alert_amount,
                    COALESCE(ib.quantity, 0) AS quantity_on_hand
             FROM products p
             LEFT JOIN inventory_balances ib ON ib.product_id = p.id
             WHERE p.status = 'active'
               AND COALESCE(ib.quantity, 0) <= COALESCE(p.stock_alert_amount, 0)
             ORDER BY quantity_on_hand ASC");
    }

    /**
     * Recent stock transactions (audit trail).
     */
    public static function transactions(?int $pid = null): array
    {
        $sql = "SELECT st.*, p.name AS product_name, u.username AS user_name
                FROM stock_transactions st
                JOIN products p ON p.id = st.product_id
                LEFT JOIN users u ON u.id = st.user_id";
        $params = [];
        if ($pid) {
            $sql .= " WHERE st.product_id = ?";
            $params[] = $pid;
        }
        $sql .= " ORDER BY st.id DESC LIMIT 200";
        return Database::fetchAll($sql, $params);
    }

    /**
     * Get current on-hand quantity for a single product.
     */
    public static function onHand(int $productId): float
    {
        $row = Database::fetch(
            "SELECT COALESCE(quantity, 0) AS q FROM inventory_balances WHERE product_id = ?",
            [$productId]
        );
        return (float) ($row['q'] ?? 0);
    }
}