<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\Campaign;
use App\Models\Employee;

class CampaignController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('campaigns/index', ['campaigns' => Campaign::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        
        $employees = Database::fetchAll("SELECT id, full_name, facebook_page_name, facebook_page_url, whatsapp FROM employees WHERE employment_status = 'active' ORDER BY full_name");

        \render('campaigns/form', [
            'campaign'         => null,
            'employees'        => $employees,
            'facebookPages'    => Database::fetchAll("SELECT id, page_name, page_url FROM facebook_pages ORDER BY page_name"),
            'whatsappAccounts' => Database::fetchAll("SELECT id, account_name, phone_number FROM business_whatsapp_accounts ORDER BY account_name"),
            'errors'           => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        Campaign::create($_POST);

        clear_old();
        flash('success', 'Campaign created successfully.');
        redirect('index.php?page=campaigns');
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $c = Campaign::findFull($id);
        if (!$c) redirect('index.php?page=campaigns');

        \render('campaigns/show', [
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

        $employees = Database::fetchAll("SELECT id, full_name, facebook_page_name, facebook_page_url, whatsapp FROM employees WHERE employment_status = 'active' ORDER BY full_name");

        \render('campaigns/form', [
            'campaign'         => $c,
            'employees'        => $employees,
            'facebookPages'    => Database::fetchAll("SELECT id, page_name, page_url FROM facebook_pages ORDER BY page_name"),
            'whatsappAccounts' => Database::fetchAll("SELECT id, account_name, phone_number FROM business_whatsapp_accounts ORDER BY account_name"),
            'errors'           => get_errors(),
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
