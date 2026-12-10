<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Models\Inventory;

class DashboardController
{
    public function index(): void
    {
        $role = Auth::role();
        $data = ['role' => $role, 'lowStock' => Inventory::lowStock()];
        $data['stats'] = match ($role) {
            'super_admin', 'admin' => $this->adminStats(),
            'manager'              => $this->managerStats(),
            'employee'             => $this->employeeStats(),
            default                => [],
        };
        $view = match ($role) {
            'super_admin' => 'dashboard/super_admin',
            'admin'       => 'dashboard/admin',
            'manager'     => 'dashboard/manager',
            'employee'    => 'dashboard/employee',
            default       => 'dashboard/super_admin',
        };
        render($view, $data);
    }

    private function columns(string $table): array
    {
        try {
            $rows = Database::fetchAll(
                "SELECT COLUMN_NAME FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?",
                [$table]
            );
            return array_column($rows, 'COLUMN_NAME');
        } catch (\Throwable) { return []; }
    }

    private function firstExisting(array $have, array $candidates): ?string
    {
        foreach ($candidates as $c) if (in_array($c, $have, true)) return $c;
        return null;
    }

    private function safeCount(string $sql, array $params = []): int
    {
        try { return (int) (Database::fetch($sql, $params)['c'] ?? 0); }
        catch (\Throwable) { return 0; }
    }

    private function safeSum(string $sql, array $params = []): float
    {
        try { return (float) (Database::fetch($sql, $params)['s'] ?? 0); }
        catch (\Throwable) { return 0.0; }
    }

    private function adminStats(): array
    {
        $orderCols = $this->columns('orders');
        $statusCol = $this->firstExisting($orderCols, ['status', 'order_status', 'order_state', 'state']);
        $dateCol   = $this->firstExisting($orderCols, ['order_date', 'created_at', 'date']);
        $totalCol  = $this->firstExisting($orderCols, ['total_amount', 'total', 'grand_total']);
        $empStatus = $this->firstExisting($this->columns('employees'), ['status', 'is_active']);
        $campStatus= $this->firstExisting($this->columns('campaigns'), ['status', 'is_active']);

        $pendingWhere = $statusCol ? "WHERE {$statusCol} IN ('pending_review','pending')" : '';
        $todayWhere   = $dateCol   ? "WHERE DATE({$dateCol}) = CURDATE()" : '';

        $revenue = 0.0;
        if ($statusCol && $dateCol && $totalCol) {
            $revenue = $this->safeSum(
                "SELECT COALESCE(SUM({$totalCol}),0) s FROM orders
                 WHERE {$statusCol} IN ('completed','delivered')
                   AND MONTH({$dateCol}) = MONTH(CURDATE())
                   AND YEAR({$dateCol})  = YEAR(CURDATE())"
            );
        }

        return [
            'total_orders'     => $this->safeCount("SELECT COUNT(*) c FROM orders"),
            'today_orders'     => $todayWhere  ? $this->safeCount("SELECT COUNT(*) c FROM orders {$todayWhere}")   : 0,
            'pending_orders'   => $pendingWhere? $this->safeCount("SELECT COUNT(*) c FROM orders {$pendingWhere}") : 0,
            'total_customers'  => $this->safeCount("SELECT COUNT(*) c FROM customers"),
            'total_employees'  => $empStatus ? $this->safeCount("SELECT COUNT(*) c FROM employees WHERE {$empStatus} = 'active'") : $this->safeCount("SELECT COUNT(*) c FROM employees"),
            'active_campaigns' => $campStatus? $this->safeCount("SELECT COUNT(*) c FROM campaigns WHERE {$campStatus} = 'active'") : $this->safeCount("SELECT COUNT(*) c FROM campaigns"),
            'revenue_month'    => $revenue,
        ];
    }

    private function managerStats(): array
    {
        $empId = Auth::employeeId() ?? 0;
        $empCols   = $this->columns('employees');
        $mgrCol    = $this->firstExisting($empCols, ['manager_id', 'supervisor_id']);
        $orderCols = $this->columns('orders');
        $respCol   = $this->firstExisting($orderCols, ['employee_id', 'responsible_employee_id', 'responsible_user_id', 'user_id']);
        $statusCol = $this->firstExisting($orderCols, ['status', 'order_status']);

        return [
            'my_employees' => $mgrCol ? $this->safeCount("SELECT COUNT(*) c FROM employees WHERE {$mgrCol} = ?", [$empId]) : 0,
            'my_orders'    => $respCol? $this->safeCount("SELECT COUNT(*) c FROM orders WHERE {$respCol} = ?", [$empId])   : 0,
            'my_pending'   => ($respCol && $statusCol)
                ? $this->safeCount("SELECT COUNT(*) c FROM orders WHERE {$respCol} = ? AND {$statusCol} IN ('pending_review','pending')", [$empId])
                : 0,
        ];
    }

    private function employeeStats(): array
    {
        $uid = Auth::id();
        $orderCols = $this->columns('orders');
        $respCol   = $this->firstExisting($orderCols, ['employee_id', 'responsible_user_id', 'user_id', 'created_by']);
        $statusCol = $this->firstExisting($orderCols, ['status', 'order_status']);

        $empId = null;
        try {
            $u = Database::fetch("SELECT employee_id FROM users WHERE id = ?", [$uid]);
            $empId = $u['employee_id'] ?? null;
        } catch (\Throwable) {}

        $myOrders    = 0;
        $myCompleted = 0;
        if ($empId && $respCol) {
            $myOrders = $this->safeCount("SELECT COUNT(*) c FROM orders WHERE {$respCol} = ?", [$empId]);
            if ($statusCol) {
                $myCompleted = $this->safeCount("SELECT COUNT(*) c FROM orders WHERE {$respCol} = ? AND {$statusCol} = 'completed'", [$empId]);
            }
        }

        $commission = 0.0;
        if ($empId) {
            $commission = $this->safeSum("SELECT COALESCE(SUM(amount),0) s FROM commission_records WHERE employee_id = ?", [$empId]);
        }

        return [
            'my_orders'     => $myOrders,
            'my_completed'  => $myCompleted,
            'my_commission' => $commission,
        ];
    }
}
