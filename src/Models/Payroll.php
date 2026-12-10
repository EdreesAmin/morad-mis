<?php
namespace App\Models;

use App\Core\Database;

class Payroll
{
    public static function periods(): array
    {
        return Database::fetchAll("SELECT * FROM payroll_periods ORDER BY period_year DESC, period_month DESC");
    }
    public static function records(int $pid): array
    {
        return Database::fetchAll(
            "SELECT pr.*, e.full_name employee_name, e.employee_code FROM payroll_records pr
             JOIN employees e ON e.id=pr.employee_id WHERE pr.payroll_period_id=? ORDER BY e.full_name", [$pid]);
    }
    public static function ensurePeriod(int $y, int $m): int
    {
        $r = Database::fetch("SELECT id FROM payroll_periods WHERE period_year=? AND period_month=?", [$y, $m]);
        if ($r) return (int) $r['id'];
        return Database::insert('payroll_periods', ['period_year' => $y, 'period_month' => $m]);
    }
}