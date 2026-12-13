<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Models\Inventory;

class DashboardController
{
    public function index(): void
    {
        $role = Auth::roleSlug() ?? Auth::role() ?? 'employee';

        $data = [
            'role'     => $role,
            'lowStock' => Inventory::lowStock(),
        ];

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

        \render($view, $data);
    }

    private function columns(string $table): array
    {
        try {
            $rows = Database::fetchAll(
                "SELECT COLUMN_NAME FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t",
                [':t' => $table]);
            return array_column($rows, 'COLUMN_NAME');
        } catch (\Throwable $e) { return []; }
    }

    private function firstExisting(array $have, array $candidates): ?string
    {
        foreach ($candidates as $c) if (in_array($c, $have, true)) return $c;
        return null;
    }

    private function safeCount(string $sql, array $params = []): int
    {
        try { return (int) (Database::fetch($sql, $params)['c'] ?? 0); }
        catch (\Throwable $e) { return 0; }
    }

    private function safeSum(string $sql, array $params = []): float
    {
        try { return (float) (Database::fetch($sql, $params)['s'] ?? 0); }
        catch (\Throwable $e) { return 0.0; }
    }

    private function adminStats(): array
    {
        $orderCols = $this->columns('orders');
        $statusCol = $this->firstExisting($orderCols, ['status', 'order_status']);
        $dateCol   = $this->firstExisting($orderCols, ['order_date', 'created_at']);
        $totalCol  = $this->firstExisting($orderCols, ['total_amount', 'total']);

        $pendingWhere = $statusCol ? "WHERE {$statusCol} IN ('pending_review','pending')" : '';
        $todayWhere   = $dateCol   ? "WHERE DATE({$dateCol}) = CURDATE()" : '';

        $revenue = 0.0;
        if ($statusCol && $dateCol && $totalCol) {
            $revenue = $this->safeSum(
                "SELECT COALESCE(SUM({$totalCol}),0) s FROM orders
                 WHERE {$statusCol} IN ('completed','delivered')
                   AND MONTH({$dateCol}) = MONTH(CURDATE())
                   AND YEAR({$dateCol})  = YEAR(CURDATE())");
        }

        return [
            'total_orders'     => $this->safeCount("SELECT COUNT(*) c FROM orders"),
            'today_orders'     => $todayWhere  ? $this->safeCount("SELECT COUNT(*) c FROM orders {$todayWhere}")   : 0,
            'pending_orders'   => $pendingWhere? $this->safeCount("SELECT COUNT(*) c FROM orders {$pendingWhere}") : 0,
            'total_customers'  => $this->safeCount("SELECT COUNT(*) c FROM customers"),
            'total_employees'  => $this->safeCount("SELECT COUNT(*) c FROM employees WHERE employment_status = 'active'"),
            'active_campaigns' => $this->safeCount("SELECT COUNT(*) c FROM sponsorship_campaigns WHERE status = 'active'"),
            'revenue_month'    => $revenue,
        ];
    }

    private function managerStats(): array
    {
        $uid = Auth::id() ?? 0;
        return [
            'my_employees' => $this->safeCount("SELECT COUNT(*) c FROM employees WHERE user_id = :uid", [':uid' => $uid]),
            'my_orders'    => $this->safeCount("SELECT COUNT(*) c FROM orders WHERE employee_id = :uid", [':uid' => $uid]),
            'my_pending'   => $this->safeCount("SELECT COUNT(*) c FROM orders WHERE employee_id = :uid AND status = 'pending_review'", [':uid' => $uid]),
        ];
    }

    private function employeeStats(): array
    {
        $uid = Auth::id() ?? 0;
        return [
            'my_orders'     => $this->safeCount("SELECT COUNT(*) c FROM orders WHERE employee_id = :uid", [':uid' => $uid]),
            'my_completed'  => $this->safeCount("SELECT COUNT(*) c FROM orders WHERE employee_id = :uid AND status = 'completed'", [':uid' => $uid]),
            'my_commission' => $this->safeSum("SELECT COALESCE(SUM(commission_amount),0) s FROM commission_records WHERE employee_id = :uid", [':uid' => $uid]),
        ];
    }
}
