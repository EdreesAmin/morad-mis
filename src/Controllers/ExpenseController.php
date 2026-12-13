<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Middleware\RoleMiddleware;
use App\Models\Expense;

class ExpenseController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        
        \render('expenses/index', [
            'expenses'   => Expense::all(),
            'categories' => Expense::categories(),
            'errors'     => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $amount = (float) ($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            flash('error', 'Amount must be greater than zero.');
            redirect('index.php?page=expenses');
        }

        Expense::create($_POST);
        
        flash('success', 'Expense recorded successfully.');
        redirect('index.php?page=expenses');
    }
}
