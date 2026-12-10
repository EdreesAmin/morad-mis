<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Middleware\RoleMiddleware;
use App\Models\Campaign;
use App\Models\Employee;

class CampaignController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        render('campaigns/index', ['campaigns' => Campaign::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        render('campaigns/form', [
            'campaign'  => null,
            'employees' => Employee::active(),
            'errors'    => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = Campaign::create($_POST);
        
        clear_old();
        flash('success', 'Campaign created successfully.');
        redirect('index.php?page=campaigns');
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $c = Campaign::find($id);
        if (!$c) redirect('index.php?page=campaigns');
        
        render('campaigns/show', [
            'campaign' => $c,
            'expenses' => Campaign::expenses($id)
        ]);
    }

    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $c = Campaign::find($id);
        if (!$c) redirect('index.php?page=campaigns');
        
        render('campaigns/form', [
            'campaign'  => $c,
            'employees' => Employee::active(),
            'errors'    => get_errors(),
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) $_POST['id'];
        Campaign::update($id, $_POST);
        
        flash('success', 'Campaign updated.');
        redirect('index.php?page=campaigns');
    }
}
