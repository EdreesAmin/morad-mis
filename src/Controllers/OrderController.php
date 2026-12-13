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
            'companies' => DeliveryCompany::active(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        // Force new customer creation
        $nc = $_POST['new_customer'] ?? [];
        if (empty($nc['full_name']) || empty($nc['phone'])) {
            flash('error', 'Customer name and phone are required.');
            redirect('index.php?page=orders&action=create');
        }

        // No duplicate check — just create the customer
        $customerId = Customer::create([
            'full_name'   => trim($nc['full_name']),
            'phone'       => trim($nc['phone']),
            'whatsapp'    => trim($nc['whatsapp'] ?? '') ?: null,
            'province_id' => !empty($nc['province_id']) ? (int) $nc['province_id'] : null,
            'district_id' => !empty($nc['district_id']) ? (int) $nc['district_id'] : null,
            'address'     => trim($nc['address'] ?? '') ?: null,
            'created_by'  => Auth::id(),
        ]);

        // ---- Items ----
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
            $pid = (int) $pid;
            if (!$pid) continue;

            $p = Product::find($pid);
            if (!$p) continue;

            $q = (float) ($qty[$i] ?? 0);
            if ($q <= 0) continue;

            $pr = (float) ($price[$i] ?? $p['sale_price']);
            $dc = (float) ($disc[$i] ?? 0);

            $lineTotal = ($q * $pr) - $dc;
            $subtotal += $lineTotal;

            $items[] = [
                'product_id'      => $pid,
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

        // ---- Totals ----
        $orderDisc = (float) ($_POST['discount_amount'] ?? 0);
        $total     = $subtotal - $orderDisc;

        // ---- Employee (nullable) ----
        $empId = Auth::employeeId();
        if (!$empId) {
            $u = Database::fetch("SELECT id FROM employees WHERE user_id = :uid LIMIT 1", [':uid' => Auth::id()]);
            $empId = $u['id'] ?? null;
        }

        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $oid = Order::create([
            'order_number'             => $orderNumber,
            'customer_id'              => $customerId,
            'employee_id'              => $empId,
            'subtotal'                 => $subtotal,
            'discount_amount'          => $orderDisc,
            'total_amount'             => $total,
            'delivery_cost'            => 0,
            'delivery_customer_charge' => 0,
            'delivery_payer'           => 'customer',
            'notes'                    => $_POST['notes'] ?? null,
        ], $items);

        try {
            NotificationService::notifyRole('admin', 'order', 'New order placed', 'Order #' . $orderNumber, url('orders', ['action' => 'show', 'id' => $oid]));
        } catch (\Throwable $e) {
            error_log('Notification failed: ' . $e->getMessage());
        }

        flash('success', 'Order created successfully.');
        redirect(url('orders', ['action' => 'show', 'id' => $oid]));
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        $id = (int) ($_GET['id'] ?? 0);
        $o = Order::find($id);
        if (!$o) {
            flash('error', 'Order not found.');
            redirect('index.php?page=orders');
        }
        render('orders/show', [
            'order'   => $o,
            'items'   => Order::items($id),
            'history' => Order::statusHistory($id),
        ]);
    }

    public function updateStatus(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $note = $_POST['note'] ?? null;

        if ($id && $status) {
            Order::updateStatus($id, $status, $note);
            flash('success', 'Order status updated to ' . str_replace('_', ' ', $status));
        } else {
            flash('error', 'Invalid status update request.');
        }

        redirect('index.php?page=orders&action=show&id=' . $id);
    }

    public function invoice(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        $id = (int) ($_GET['id'] ?? 0);
        $o = Order::find($id);
        if (!$o) {
            flash('error', 'Order not found.');
            redirect('index.php?page=orders');
        }
        render('orders/invoice', [
            'order' => $o,
            'items' => Order::items($id),
        ]);
    }
}
