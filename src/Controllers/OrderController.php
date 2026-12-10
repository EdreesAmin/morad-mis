<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\Customer;
use App\Models\DeliveryCompany;
use App\Models\Order;
use App\Models\Product;
use App\Services\LocationService;
use App\Services\NotificationService;

class OrderController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        render('orders/index', ['orders' => Order::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        render('orders/create', [
            'products'  => Product::active(),
            'customers' => Customer::all(),
            'provinces' => LocationService::provinces(),
            'companies' => DeliveryCompany::active(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $pids  = $_POST['product_id'] ?? [];
        $qty   = $_POST['quantity'] ?? [];
        $price = $_POST['unit_price'] ?? [];
        $disc  = $_POST['discount_amount'] ?? [];

        if (empty($pids)) {
            flash('error', 'At least one product is required.');
            redirect('index.php?page=orders&action=create');
        }

        $items = []; 
        $subtotal = 0.0;

        foreach ($pids as $i => $pid) {
            $p = Product::find((int) $pid);
            if (!$p) continue;

            $q = (float) ($qty[$i] ?? 0);
            if ($q <= 0) continue;

            $pr = (float) ($price[$i] ?? $p['sale_price']);
            $dc = (float) ($disc[$i] ?? 0);
            
            $lineTotal = ($q * $pr) - $dc;
            $subtotal += $lineTotal;

            $items[] = [
                'product_id'      => (int) $pid,
                'product_name'    => $p['name'],
                'sku'             => $p['sku'],
                'quantity'        => $q,
                'unit_price'      => $pr,
                'unit_cost'       => (float) ($p['real_price'] ?? 0),
                'discount_amount' => $dc,
                'line_total'      => $lineTotal,
            ];
        }

        if (empty($items)) {
            flash('error', 'No valid items found.');
            redirect('index.php?page=orders&action=create');
        }

        $orderDisc  = (float) ($_POST['discount_amount'] ?? 0);
        $custCharge = (float) ($_POST['delivery_customer_charge'] ?? 0);
        $delivCost  = (float) ($_POST['delivery_cost'] ?? 0);
        $delivPayer = $_POST['delivery_payer'] ?? 'customer';
        $total      = $subtotal - $orderDisc + $custCharge;

        $empId = Auth::employeeId();
        if (!$empId) {
            $u = Database::fetch("SELECT id FROM employees WHERE user_id = :uid LIMIT 1", [':uid' => Auth::id()]);
            $empId = $u['id'] ?? null;
        }

        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $oid = Order::create([
            'order_number'             => $orderNumber,
            'customer_id'              => (int) $_POST['customer_id'],
            'employee_id'              => $empId,
            'subtotal'                 => $subtotal,
            'discount_amount'          => $orderDisc,
            'total_amount'             => $total,
            'delivery_cost'            => $delivCost,
            'delivery_customer_charge' => $custCharge,
            'delivery_payer'           => $delivPayer,
            'notes'                    => $_POST['notes'] ?? null,
        ], $items);

        NotificationService::notifyRole('admin', 'order', 'New order placed', 'Order #' . $orderNumber, url('orders', ['action' => 'show', 'id' => $oid]));

        flash('success', 'Order created successfully.');
        redirect(url('orders', ['action' => 'show', 'id' => $oid]));
    }
}
