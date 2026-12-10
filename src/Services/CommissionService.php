cat > src/Services/CommissionService.php << 'PHPEOF'
<?php
namespace App\Services;

use App\Core\Database;

class CommissionService
{
    public static function generateForOrder(int $orderId): void
    {
        $existing = Database::fetch(
            "SELECT COUNT(*) c FROM commission_records WHERE order_id = ?", [$orderId]);
        if ((int) $existing['c'] > 0) return;

        $order = Database::fetch(
            "SELECT * FROM orders WHERE id = ? AND status = 'completed'", [$orderId]);
        if (!$order || !$order['employee_id']) return;

        $empId = (int) $order['employee_id'];

        $set = Database::fetch(
            "SELECT * FROM employee_salary_settings
             WHERE employee_id = ? AND is_active = 1
               AND (effective_from IS NULL OR effective_from <= CURDATE())
               AND (effective_until IS NULL OR effective_until >= CURDATE())
             ORDER BY effective_from DESC LIMIT 1", [$empId]);
        if (!$set) return;

        $items = Database::fetchAll("SELECT * FROM order_items WHERE order_id = ?", [$orderId]);
        $rev = 0; $cost = 0;
        foreach ($items as $it) {
            $rev  += (float) $it['line_total'];
            $cost += (float) $it['unit_cost'] * (float) $it['quantity'];
        }
        $profit = $rev - $cost;

        if (($set['salary_type'] ?? '') === 'commission' || ($set['salary_type'] ?? '') === 'combined') {
            if ((float) $set['fixed_per_order'] > 0) {
                Database::insert('commission_records', [
                    'employee_id'       => $empId,
                    'order_id'          => $orderId,
                    'commission_type'   => 'fixed_per_order',
                    'calculation_base'  => $rev,
                    'percentage'        => 0,
                    'commission_amount' => $set['fixed_per_order'],
                    'status'            => 'pending',
                    'calculated_at'     => now(),
                ]);
            }
        }

        if (($set['salary_type'] ?? '') === 'percentage_profit' || ($set['salary_type'] ?? '') === 'combined') {
            if ((float) $set['profit_percentage'] > 0) {
                $amt = round($profit * $set['profit_percentage'] / 100, 2);
                Database::insert('commission_records', [
                    'employee_id'       => $empId,
                    'order_id'          => $orderId,
                    'commission_type'   => 'percentage_profit',
                    'calculation_base'  => $profit,
                    'percentage'        => $set['profit_percentage'],
                    'commission_amount' => $amt,
                    'status'            => 'pending',
                    'calculated_at'     => now(),
                ]);
            }
        }
    }
}