<?php
namespace App\Controllers;

use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Services\ProfitCalculator;

class ReportController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        \render('reports/index', [
            'from' => $from, 'to' => $to,
            'profit' => ProfitCalculator::businessProfit($from, $to),
            'byStatus' => Database::fetchAll(
                "SELECT order_status, COUNT(*) c, COALESCE(SUM(total_amount),0) total
                 FROM orders WHERE order_date BETWEEN ? AND ?
                 GROUP BY order_status", [$from . ' 00:00:00', $to . ' 23:59:59']),
            'byEmployee' => Database::fetchAll(
                "SELECT u.full_name, COUNT(o.id) c, COALESCE(SUM(o.total_amount),0) total
                 FROM users u LEFT JOIN orders o ON o.responsible_user_id=u.id
                   AND o.order_date BETWEEN ? AND ?
                 GROUP BY u.id ORDER BY total DESC LIMIT 20",
                [$from . ' 00:00:00', $to . ' 23:59:59']),
        ]);
    }
}