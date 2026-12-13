<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Middleware\RoleMiddleware;
use App\Models\Customer;
use App\Services\LocationService;

class CustomerController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        $q = trim($_GET['q'] ?? '');
        $list = $q !== '' ? Customer::search($q) : Customer::all();
        \render('customers/index', ['customers' => $list, 'q' => $q]);
    }
    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        \render('customers/form', [
            'customer' => null, 'provinces' => LocationService::provinces(), 'errors' => get_errors(),
        ]);
    }
    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        $v = (new Validator($_POST))->required('full_name')->required('phone');
        if ($v->fails()) { remember_old($_POST); set_errors($v->errors()); redirect('index.php?page=customers&action=create'); }
        if (!empty($_POST['district_id']) && !empty($_POST['province_id'])) {
            if (!LocationService::districtBelongsToProvince($_POST['district_id'], $_POST['province_id'])) {
                set_errors(['district_id' => 'District does not belong to selected province.']);
                remember_old($_POST); redirect('index.php?page=customers&action=create');
            }
        }
        Customer::create([
            'full_name' => trim($_POST['full_name']), 'phone' => trim($_POST['phone']),
            'whatsapp' => trim($_POST['whatsapp'] ?? '') ?: null,
            'province_id' => $_POST['province_id'] ?? null, 'district_id' => $_POST['district_id'] ?? null,
            'address' => trim($_POST['address'] ?? '') ?: null,
            'description' => trim($_POST['description'] ?? '') ?: null,
            'created_by' => Auth::id(),
        ]);
        clear_old(); flash('success', 'Customer created.'); redirect('index.php?page=customers');
    }
    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        $c = Customer::find((int) ($_GET['id'] ?? 0)); if (!$c) redirect('index.php?page=customers');
        \render('customers/form', [
            'customer' => $c, 'provinces' => LocationService::provinces(), 'errors' => get_errors(),
        ]);
    }
    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        Customer::update((int) $_POST['id'], $_POST);
        flash('success', 'Customer updated.'); redirect('index.php?page=customers');
    }
    public function delete(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        Customer::delete((int) $_POST['id']);
        flash('success', 'Customer deleted.'); redirect('index.php?page=customers');
    }
}