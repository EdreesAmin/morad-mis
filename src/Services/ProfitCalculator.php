<?php
namespace App\Services;

use App\Core\Database;

class ProfitCalculator
{
    public static function orderProfit(int $orderId): array
    {
        $items = Database::fetchAll("SELECT line_total, line_cost_total FROM order_items WHERE order_id=?", [$orderId]);
        $rev = 0; $cost = 0;
        foreach ($items as $it) { $rev += (float) $it['line_total']; $cost += (float) $it['line_cost_total']; }
        $o = Database::fetch("SELECT delivery_charge_customer c FROM orders WHERE id=?", [$orderId]);
        $sh = Database::fetch("SELECT actual_delivery_expense e FROM order_shipments WHERE order_id=?", [$orderId]);
        $dIn = (float) ($o['c'] ?? 0); $dOut = (float) ($sh['e'] ?? 0);
        return [
            'revenue'      => $rev + $dIn,
            'product_cost' => $cost,
            'delivery_in'  => $dIn,
            'delivery_out' => $dOut,
            'gross'        => $rev - $cost,
            'net'          => $rev - $cost + $dIn - $dOut,
        ];
    }

    public static function campaignProfit(int $campaignId): array
    {
        $spend = (float) (Database::fetch("SELECT COALESCE(SUM(afn_equivalent),0) s FROM campaign_expenses WHERE campaign_id=?", [$campaignId])['s'] ?? 0);
        $att = Database::fetch(
            "SELECT COALESCE(SUM(oi.line_total * oca.attribution_percent/100),0) rev,
                    COALESCE(SUM(oi.line_cost_total * oca.attribution_percent/100),0) cost
             FROM order_campaign_attribution oca
             JOIN orders o ON o.id = oca.order_id
             JOIN order_items oi ON oi.order_id = o.id
             WHERE oca.campaign_id=? AND o.order_status IN ('completed','delivered')", [$campaignId]);
        $rev = (float) $att['rev']; $cost = (float) $att['cost'];
        return [
            'spend' => $spend, 'attributed_rev' => $rev, 'attributed_cost' => $cost,
            'gross' => $rev - $cost, 'profit' => $rev - $cost - $spend,
        ];
    }

    public static function businessProfit(string $from, string $to): array
    {
        $s = Database::fetch(
            "SELECT COALESCE(SUM(oi.line_total),0) rev, COALESCE(SUM(oi.line_cost_total),0) cost
             FROM orders o JOIN order_items oi ON oi.order_id=o.id
             WHERE o.order_status IN ('completed','delivered') AND o.order_date BETWEEN ? AND ?",
            [$from . ' 00:00:00', $to . ' 23:59:59']);
        $campaign = (float) (Database::fetch(
            "SELECT COALESCE(SUM(afn_equivalent),0) s FROM campaign_expenses WHERE expense_date BETWEEN ? AND ?",
            [$from, $to])['s'] ?? 0);
        $opex = (float) (Database::fetch(
            "SELECT COALESCE(SUM(afn_equivalent),0) s FROM expenses
             WHERE expense_date BETWEEN ? AND ? AND (reference_type IS NULL OR reference_type <> 'campaign')",
            [$from, $to])['s'] ?? 0);
        $dCost = (float) (Database::fetch(
            "SELECT COALESCE(SUM(os.actual_delivery_expense),0) s
             FROM order_shipments os JOIN orders o ON o.id = os.order_id
             WHERE o.order_date BETWEEN ? AND ? AND o.order_status IN ('completed','delivered')",
            [$from . ' 00:00:00', $to . ' 23:59:59'])['s'] ?? 0);

        $rev = (float) $s['rev']; $cogs = (float) $s['cost'];
        return [
            'revenue' => $rev, 'cogs' => $cogs, 'gross' => $rev - $cogs,
            'delivery_cost' => $dCost, 'campaign_spend' => $campaign, 'opex' => $opex,
            'net' => $rev - $cogs - $dCost - $campaign - $opex,
        ];
    }
}