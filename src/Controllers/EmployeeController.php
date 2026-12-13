<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Middleware\RoleMiddleware;
use App\Models\Employee;

class EmployeeController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('employees/index', ['employees' => Employee::all()]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('employees/form', [
            'employee' => null,
            'roles'    => $this->allRoles(),
            'errors'   => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $v = (new Validator($_POST))->required('full_name')->required('phone');
        $createLogin = !empty($_POST['create_login']);

        if ($createLogin) {
            $v->required('username')->required('password')->min('password', 6)->required('role_id');
        }

        if ($v->fails()) {
            remember_old($_POST);
            set_errors($v->errors());
            redirect('index.php?page=employees&action=create');
        }

        // Handle photo base64
        $photoPath = null;
        if (!empty($_POST['photo_base64'])) {
            $photoPath = $this->saveBase64Image($_POST['photo_base64'], 'employees');
        }

        // Handle facebook image base64
        $fbImagePath = null;
        if (!empty($_POST['fb_image_base64'])) {
            $fbImagePath = $this->saveBase64Image($_POST['fb_image_base64'], 'employees/fb');
        }

        $employeeId = Employee::create([
            'full_name'          => trim($_POST['full_name']),
            'employee_type'      => $_POST['employee_type'] ?? 'seller',
            'father_name'        => trim($_POST['father_name'] ?? '') ?: null,
            'national_id'        => trim($_POST['national_id'] ?? '') ?: null,
            'photo'              => $photoPath,
            'phone'              => trim($_POST['phone']),
            'email'              => trim($_POST['email'] ?? '') ?: null,
            'whatsapp'           => trim($_POST['whatsapp'] ?? '') ?: null,
            'address'            => trim($_POST['address'] ?? '') ?: null,
            'facebook_page_name' => trim($_POST['facebook_page_name'] ?? '') ?: null,
            'facebook_page_url'  => trim($_POST['facebook_page_url'] ?? '') ?: null,
            'facebook_image'     => $fbImagePath,
            'employment_status'  => $_POST['employment_status'] ?? 'active',
            'description'        => trim($_POST['description'] ?? '') ?: null,
            'created_by'         => Auth::id(),
        ]);

        if ($createLogin) {
            try {
                Database::insert('users', [
                    'role_id'       => (int) $_POST['role_id'],
                    'username'      => trim($_POST['username']),
                    'password_hash' => password_hash($_POST['password'], PASSWORD_BCRYPT),
                    'status'        => 'active',
                    'created_by'    => Auth::id(),
                ]);
                flash('success', "Employee created with login account '{$_POST['username']}'.");
            } catch (\Throwable $e) {
                flash('error', 'Employee created, but login failed: ' . $e->getMessage());
            }
        } else {
            flash('success', 'Employee created successfully.');
        }

        $this->saveContractAndSalary($employeeId);
        clear_old();
        redirect('index.php?page=employees');
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $e = Employee::find($id);
        if (!$e) {
            flash('error', 'Employee not found.');
            redirect('index.php?page=employees');
        }
        \render('employees/show', [
            'employee' => $e,
            'salary'   => Employee::salary($id),
            'contract' => $this->currentContract($id),
        ]);
    }

    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $e = Employee::find($id);
        if (!$e) {
            flash('error', 'Employee not found.');
            redirect('index.php?page=employees');
        }
        \render('employees/form', [
            'employee' => $e,
            'roles'    => $this->allRoles(),
            'contract' => $this->currentContract($id),
            'salary'   => Employee::salary($id),
            'errors'   => get_errors(),
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) ($_POST['id'] ?? 0);
        if (!$id) {
            flash('error', 'Invalid employee ID.');
            redirect('index.php?page=employees');
        }

        $data = [
            'full_name'          => trim($_POST['full_name']),
            'employee_type'      => $_POST['employee_type'] ?? 'seller',
            'father_name'        => trim($_POST['father_name'] ?? '') ?: null,
            'national_id'        => trim($_POST['national_id'] ?? '') ?: null,
            'phone'              => trim($_POST['phone']),
            'email'              => trim($_POST['email'] ?? '') ?: null,
            'whatsapp'           => trim($_POST['whatsapp'] ?? '') ?: null,
            'address'            => trim($_POST['address'] ?? '') ?: null,
            'facebook_page_name' => trim($_POST['facebook_page_name'] ?? '') ?: null,
            'facebook_page_url'  => trim($_POST['facebook_page_url'] ?? '') ?: null,
            'employment_status'  => $_POST['employment_status'] ?? 'active',
            'description'        => trim($_POST['description'] ?? '') ?: null,
        ];

        if (!empty($_POST['photo_base64'])) {
            $newPhoto = $this->saveBase64Image($_POST['photo_base64'], 'employees');
            if ($newPhoto) $data['photo'] = $newPhoto;
        }
        if (!empty($_POST['fb_image_base64'])) {
            $newFb = $this->saveBase64Image($_POST['fb_image_base64'], 'employees/fb');
            if ($newFb) $data['facebook_image'] = $newFb;
        }

        Employee::update($id, $data);

        if (!empty($_POST['create_login']) && !empty($_POST['username']) && !empty($_POST['password'])) {
            $existing = Database::fetch("SELECT id FROM users WHERE username = :u", [':u' => trim($_POST['username'])]);
            if (!$existing) {
                try {
                    Database::insert('users', [
                        'role_id'       => (int) $_POST['role_id'],
                        'username'      => trim($_POST['username']),
                        'password_hash' => password_hash($_POST['password'], PASSWORD_BCRYPT),
                        'status'        => 'active',
                        'created_by'    => Auth::id(),
                    ]);
                    flash('success', "Employee updated. Login account '{$_POST['username']}' created.");
                } catch (\Throwable $e) {
                    flash('error', 'Update saved, but login failed: ' . $e->getMessage());
                }
            }
        }

        $this->saveContractAndSalary($id);

        if (empty($_SESSION['_flash'])) {
            flash('success', 'Employee updated successfully.');
        }
        redirect('index.php?page=employees');
    }

    public function delete(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        Employee::delete((int) ($_POST['id'] ?? 0));
        flash('success', 'Employee deleted.');
        redirect('index.php?page=employees');
    }

    public function changePassword(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $employeeId = (int) ($_POST['employee_id'] ?? 0);
        $newPassword = $_POST['new_password'] ?? '';

        if (strlen($newPassword) < 6) {
            flash('error', 'Password must be at least 6 characters.');
            redirect('index.php?page=employees&action=edit&id=' . $employeeId);
        }

        $emp = Database::fetch("SELECT * FROM employees WHERE id = :id", [':id' => $employeeId]);
        if (!$emp) {
            flash('error', 'Employee not found.');
            redirect('index.php?page=employees');
        }

        $user = Database::fetch(
            "SELECT id FROM users WHERE username = :u OR username LIKE :u2 LIMIT 1",
            [':u' => $emp['full_name'], ':u2' => strtolower(str_replace(' ', '.', $emp['full_name'])) . '%']
        );

        if ($user) {
            Database::query(
                "UPDATE users SET password_hash = :h WHERE id = :id",
                [':h' => password_hash($newPassword, PASSWORD_BCRYPT), ':id' => $user['id']]
            );
            flash('success', 'Password updated successfully.');
        } else {
            $roleId = Database::fetch("SELECT id FROM roles WHERE name = 'employee' LIMIT 1")['id'] ?? null;
            if ($roleId) {
                Database::insert('users', [
                    'role_id'       => $roleId,
                    'username'      => strtolower(str_replace(' ', '.', $emp['full_name'])) . rand(10, 99),
                    'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT),
                    'status'        => 'active',
                    'created_by'    => Auth::id(),
                ]);
                flash('success', 'Password set and login account created.');
            }
        }

        redirect('index.php?page=employees&action=edit&id=' . $employeeId);
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    private function allRoles(): array
    {
        return Database::fetchAll(
            "SELECT id, name, COALESCE(display_name, name) AS display_name FROM roles ORDER BY id");
    }

    private function currentContract(int $employeeId): ?array
    {
        return Database::fetch(
            "SELECT * FROM employee_contracts WHERE employee_id = :id ORDER BY contract_start_date DESC LIMIT 1",
            [':id' => $employeeId]);
    }

    private function saveContractAndSalary(int $employeeId): void
    {
        $startDate  = $_POST['contract_start_date'] ?? null;
        $endDate    = $_POST['contract_end_date'] ?? null;
        $currency   = $_POST['contract_currency'] ?? 'AFN';
        $ctType     = $_POST['contract_type'] ?? 'salary';

        if ($startDate || $endDate || $ctType) {
            $existing = Database::fetch(
                "SELECT id FROM employee_contracts WHERE employee_id = :id ORDER BY id DESC LIMIT 1",
                [':id' => $employeeId]);

            $baseSalary = 0;
            if ($ctType === 'salary' || $ctType === 'combined') {
                $baseSalary = (float) ($_POST['monthly_salary'] ?? 0);
            }

            $data = [
                'employee_id'         => $employeeId,
                'contract_type'       => $ctType,
                'contract_start_date' => $startDate ?: date('Y-m-d'),
                'contract_end_date'   => $endDate ?: null,
                'base_monthly_salary' => $baseSalary,
                'currency_code'       => $currency,
                'status'              => 'active',
                'created_by'          => Auth::id(),
            ];

            if ($existing) {
                unset($data['employee_id'], $data['created_by']);
                Database::update('employee_contracts', $data, 'id = :id', [':id' => $existing['id']]);
            } else {
                Database::insert('employee_contracts', $data);
            }
        }

        if ($ctType) {
            $existingSalary = Database::fetch(
                "SELECT id FROM employee_salary_settings WHERE employee_id = :id AND is_active = 1 ORDER BY id DESC LIMIT 1",
                [':id' => $employeeId]);

            $salaryType = 'monthly';
            if ($ctType === 'salary') $salaryType = 'monthly';
            if ($ctType === 'commission') $salaryType = 'commission';
            if ($ctType === 'percentage') $salaryType = 'percentage_profit';
            if ($ctType === 'combined') $salaryType = 'combined';

            $salaryData = [
                'employee_id'       => $employeeId,
                'salary_type'       => $salaryType,
                'monthly_salary'    => (float) ($_POST['monthly_salary'] ?? 0),
                'fixed_per_order'   => (float) ($_POST['fixed_per_order'] ?? 0),
                'profit_percentage' => (float) ($_POST['profit_percentage'] ?? 0),
                'effective_from'    => date('Y-m-d'),
                'effective_until'   => null,
                'is_active'         => 1,
                'created_by'        => Auth::id(),
            ];

            if ($existingSalary) {
                unset($salaryData['employee_id'], $salaryData['created_by']);
                Database::update('employee_salary_settings', $salaryData, 'id = :id', [':id' => $existingSalary['id']]);
            } else {
                Database::insert('employee_salary_settings', $salaryData);
            }
        }
    }

    private function saveBase64Image(string $base64Data, string $folder): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            $ext = strtolower($matches[1]);
            if ($ext === 'jpeg') $ext = 'jpg';

            $data = substr($base64Data, strpos($base64Data, ',') + 1);
            $decoded = base64_decode($data);
            if ($decoded === false) return null;

            $dir = BASE_PATH . '/public/uploads/' . $folder;
            if (!is_dir($dir)) @mkdir($dir, 0775, true);

            $filename = bin2hex(random_bytes(8)) . '.' . $ext;
            if (file_put_contents($dir . '/' . $filename, $decoded)) {
                return $folder . '/' . $filename;
            }
        }
        return null;
    }
}
