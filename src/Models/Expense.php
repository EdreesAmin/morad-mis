<?php
namespace App\Models;

use App\Core\Database;

class Expense
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT ex.*, 
                    ec.name AS category_name, 
                    u.username AS user_name
             FROM expenses ex
             LEFT JOIN expense_categories ec ON ec.id = ex.category_id
             LEFT JOIN users u ON u.id = ex.created_by
             ORDER BY ex.expense_date DESC, ex.id DESC");
    }

    public static function categories(): array
    {
        return Database::fetchAll(
            "SELECT * FROM expense_categories ORDER BY name");
    }

    public static function create(array $d): int
    {
        return Database::insert('expenses', [
            'category_id'    => !empty($d['category_id']) ? (int) $d['category_id'] : null,
            'title'          => $d['title'] ?? 'General Expense',
            'amount'         => $d['amount'],
            'currency_code'  => $d['currency_code'] ?? 'AFN',
            'expense_date'   => $d['expense_date'] ?? date('Y-m-d'),
            'description'    => $d['description'] ?? null,
            'created_by'     => auth_id(),
        ]);
    }
}
