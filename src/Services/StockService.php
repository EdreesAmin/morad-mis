cat > src/Services/StockService.php << 'PHPEOF'
<?php
namespace App\Services;

use App\Core\Database;

class StockService
{
    public static function confirmOrder(int $orderId): void
    {
        Database::transaction(function () use ($orderId) {
            $order = Database::fetch("SELECT * FROM orders WHERE id = ? FOR UPDATE", [$orderId]);
            if (!$order) throw new \RuntimeException('Order not found');
            if (!in_array($order['status'], ['pending_review','confirmed'], true)) {
                throw new \RuntimeException("Cannot confirm order in status '{$order['status']}'");
            }

            $already = Database::fetch(
                "SELECT 1 x FROM stock_transactions
                 WHERE reference_type = 'order' AND reference_id = ? AND transaction_type = 'sale' LIMIT 1",
                [$orderId]);
            if ($already) return;

            $items = Database::fetchAll("SELECT * FROM order_items WHERE order_id = ?", [$orderId]);

            foreach ($items as $it) {
                $p = Database::fetch("SELECT quantity FROM products WHERE id = ? FOR UPDATE", [$it['product_id']]);
                if (!$p || (float) $p['quantity'] < (float) $it['quantity']) {
                    throw new \RuntimeException("Insufficient stock for product #{$it['product_id']}");
                }
            }

            foreach ($items as $it) {
                Database::query(
                    "UPDATE products SET quantity = quantity - ? WHERE id = ?",
                    [$it['quantity'], $it['product_id']]);
                Database::insert('stock_transactions', [
                    'warehouse_id'     => 1,
                    'product_id'       => $it['product_id'],
                    'transaction_type' => 'sale',
                    'quantity'         => -1 * (float) $it['quantity'],
                    'reference_type'   => 'order',
                    'reference_id'     => $orderId,
                    'created_by'       => auth_id(),
                ]);
            }
        });
    }

    public static function reverseOrder(int $orderId, string $type = 'sale_reversal'): void
    {
        Database::transaction(function () use ($orderId, $type) {
            $items = Database::fetchAll("SELECT * FROM order_items WHERE order_id = ?", [$orderId]);
            foreach ($items as $it) {
                Database::query(
                    "UPDATE products SET quantity = quantity + ? WHERE id = ?",
                    [$it['quantity'], $it['product_id']]);
                Database::insert('stock_transactions', [
                    'warehouse_id'     => 1,
                    'product_id'       => $it['product_id'],
                    'transaction_type' => $type,
                    'quantity'         => (float) $it['quantity'],
                    'reference_type'   => 'order',
                    'reference_id'     => $orderId,
                    'created_by'       => auth_id(),
                ]);
            }
        });
    }

    public static function adjust(int $productId, float $qty, string $type, ?string $note = null): void
    {
        Database::transaction(function () use ($productId, $qty, $type, $note) {
            Database::query(
                "UPDATE products SET quantity = quantity + ? WHERE id = ?",
                [$qty, $productId]);
            Database::insert('stock_transactions', [
                'warehouse_id'     => 1,
                'product_id'       => $productId,
                'transaction_type' => $type,
                'quantity'         => $qty,
                'reference_type'   => 'manual',
                'notes'            => $note,
                'created_by'       => auth_id(),
            ]);
        });
    }
}