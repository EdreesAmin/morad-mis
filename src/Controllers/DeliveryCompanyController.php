<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Validator;
use App\Middleware\RoleMiddleware;
use App\Models\DeliveryCompany;
use App\Services\LocationService;

class DeliveryCompanyController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('delivery-companies/index', ['companies' => DeliveryCompany::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('delivery-companies/form', [
            'company' => null, 
            'errors' => get_errors()
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        
        $v = (new Validator($_POST))->required('name');
        if ($v->fails()) { 
            remember_old($_POST); 
            set_errors($v->errors()); 
            redirect('index.php?page=delivery-companies&action=create'); 
        }

        DeliveryCompany::create($_POST);
        clear_old(); 
        flash('success', 'Delivery company created.');
        redirect('index.php?page=delivery-companies');
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $c = DeliveryCompany::find($id);
        if (!$c) {
            flash('error', 'Company not found.');
            redirect('index.php?page=delivery-companies');
        }
        \render('delivery-companies/show', [
            'company' => $c,
            'rates'   => DeliveryCompany::rates($id)
        ]);
    }

    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $c = DeliveryCompany::find((int) ($_GET['id'] ?? 0)); 
        if (!$c) redirect('index.php?page=delivery-companies');
        
        \render('delivery-companies/form', [
            'company'   => $c, 
            'rates'     => DeliveryCompany::rates((int) $c['id']),
            'provinces' => LocationService::provinces(), 
            'errors'    => get_errors(),
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        
        $id = (int) $_POST['id'];
        DeliveryCompany::update($id, $_POST);
        flash('success', 'Delivery company updated.');
        redirect('index.php?page=delivery-companies');
    }

    public function addRate(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        
        $cid = (int) $_POST['company_id'];
        DeliveryCompany::addRate($cid, $_POST);
        flash('success', 'Delivery rate added.');
        redirect(url('delivery-companies', ['action' => 'edit', 'id' => $cid]));
    }
}
