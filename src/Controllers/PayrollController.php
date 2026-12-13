<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\Payroll;

class PayrollController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $year = (int) ($_GET['year'] ?? date('Y'));
        $month = (int) ($_GET['month'] ?? date('n'));
        $pid = Payroll::ensurePeriod($year, $month);
        \render('payroll/index', [
            'periods' => Payroll::periods(), 'records' => Payroll::records($pid),
            'current' => ['year' => $year, 'month' => $month, 'id' => $pid],
        ]);
    }
    public function generate(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        $year = (int) $_POST['year']; $month = (int) $_POST['month'];
        $pid = Payroll::ensurePeriod($year, $month);
        $emps = Database::fetchAll("SELECT id FROM employees WHERE status='active'");
        foreach ($emps as $e) {
            $eid = (int) $e['id'];
            $exists = Database::fetch("SELECT id FROM payroll_records WHERE payroll_period_id=? AND employee_id=?", [$pid, $eid]);
            if ($exists) continue;
            $sal = Database::fetch(
                "SELECT base_monthly_salary FROM salary_settings WHERE employee_id=?
                 AND effective_start <= LAST_DAY(?) AND (effective_end IS NULL OR effective_end >= ?)
                 ORDER BY effective_start DESC LIMIT 1",
                [$eid, "{$year}-{$month}-01", "{$year}-{$month}-01"]);
            $base = (float) ($sal['base_monthly_salary'] ?? 0);
            $cm = Database::fetch(
                "SELECT COALESCE(SUM(amount),0) s FROM commission_records WHERE employee_id=?
                 AND status IN ('pending','approved','paid')
                 AND MONTH(generated_at)=? AND YEAR(generated_at)=?", [$eid, $month, $year]);
            $comm = (float) ($cm['s'] ?? 0);
            $total = $base + $comm;
            Database::insert('payroll_records', [
                'payroll_period_id' => $pid, 'employee_id' => $eid,
                'base_salary' => $base, 'total_commission' => $comm,
                'adjustments' => 0, 'total_payable' => $total,
                'paid_amount' => 0, 'balance' => $total, 'status' => 'pending',
            ]);
        }
        flash('success', 'Payroll generated.');
        redirect(url('payroll', ['year' => $year, 'month' => $month]));
    }
}