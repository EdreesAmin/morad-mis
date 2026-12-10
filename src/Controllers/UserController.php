<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Middleware\RoleMiddleware;
use App\Models\Employee;
use App\Models\User;

class UserController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        render('users/index', ['users' => User::all()]);
    }
    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        render('users/form', ['user' => null, 'roles' => User::roles(), 'employees' => Employee::active(), 'errors' => get_errors()]);
    }
    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        $v = (new Validator($_POST))->required('username')->required('password')->min('password', 6)
            ->required('full_name')->required('role_id');
        if ($v->fails()) { remember_old($_POST); set_errors($v->errors()); redirect('index.php?page=users&action=create'); }
        User::create([
            'role_id' => (int) $_POST['role_id'], 'username' => trim($_POST['username']),
            'email' => trim($_POST['email'] ?? '') ?: null, 'password' => $_POST['password'],
            'full_name' => trim($_POST['full_name']), 'phone' => trim($_POST['phone'] ?? '') ?: null,
            'status' => $_POST['status'] ?? 'active',
            'employee_id' => !empty($_POST['employee_id']) ? (int) $_POST['employee_id'] : null,
            'created_by' => Auth::id(),
        ]);
        clear_old(); flash('success', 'User created.'); redirect('index.php?page=users');
    }
    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        $u = User::find((int) ($_GET['id'] ?? 0)); if (!$u) redirect('index.php?page=users');
        render('users/form', ['user' => $u, 'roles' => User::roles(), 'employees' => Employee::active(), 'errors' => get_errors()]);
    }
    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        User::update((int) $_POST['id'], $_POST);
        flash('success', 'User updated.'); redirect('index.php?page=users');
    }
    public function delete(): void
    {
        RoleMiddleware::handle(['super_admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        User::delete((int) $_POST['id']);
        flash('success', 'User deleted.'); redirect('index.php?page=users');
    }
}