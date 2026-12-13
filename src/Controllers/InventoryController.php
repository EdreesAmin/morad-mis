<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\Product;
use App\Services\StockService;

class InventoryController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);

        // 1. Get all products with their current quantity
        $balances = Database::fetchAll(
            "SELECT p.id AS product_id, p.sku, p.name, 
                    COALESCE(p.quantity, 0) AS quantity_on_hand,
                    COALESCE(p.stock_alert_amount, 0) AS stock_alert_amount
             FROM products p 
             ORDER BY p.name");

        // 2. Get low stock products
        $lowStock = Database::fetchAll(
            "SELECT p.id, p.sku, p.name,
                    COALESCE(p.quantity, 0) AS quantity_on_hand,
                    COALESCE(p.stock_alert_amount, 0) AS stock_alert_amount
             FROM products p
             WHERE p.status = 'active'
               AND COALESCE(p.quantity, 0) <= COALESCE(p.stock_alert_amount, 0)
             ORDER BY p.quantity ASC");

        // 3. Get recent stock transactions
        $history = Database::fetchAll(
            "SELECT st.*, p.name AS product_name, u.username AS user_name
             FROM stock_transactions st
             LEFT JOIN products p ON p.id = st.product_id
             LEFT JOIN users u ON u.id = st.created_by
             ORDER BY st.id DESC LIMIT 100");

        \render('inventory/index', [
            'balances' => $balances,
            'history'  => $history,
            'lowStock' => $lowStock,
            'products' => Product::active(),
        ]);
    }

    public function adjust(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty       = (float) ($_POST['quantity'] ?? 0);
        $type      = $_POST['transaction_type'] ?? 'adjustment';
        $note      = $_POST['notes'] ?? null;

        if (!$productId) {
            flash('error', 'Please select a product.');
            redirect('index.php?page=inventory');
        }

        try {
            StockService::adjust($productId, $qty, $type, $note);
            flash('success', 'Stock adjusted successfully.');
        } catch (\Throwable $e) {
            flash('error', 'Failed to adjust stock: ' . $e->getMessage());
        }

        redirect('index.php?page=inventory');
    }
}
