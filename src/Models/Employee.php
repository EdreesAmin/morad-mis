<?php
namespace App\Models;

use App\Core\Database;

class Employee
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT e.*, 
                    ec.contract_type, 
                    ec.base_monthly_salary,
                    ec.currency_code AS contract_currency,
                    ess.salary_type, 
                    ess.monthly_salary, 
                    ess.fixed_per_order, 
                    ess.profit_percentage
             FROM employees e
             LEFT JOIN employee_contracts ec ON ec.employee_id = e.id
             LEFT JOIN employee_salary_settings ess ON ess.employee_id = e.id AND ess.is_active = 1
             ORDER BY e.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM employees WHERE id = :id", [':id' => $id]);
    }

    public static function active(): array
    {
        return Database::fetchAll(
            "SELECT * FROM employees WHERE employment_status = 'active' ORDER BY full_name");
    }

    public static function create(array $d): int
    {
        $code = $d['employee_code'] ?? 'EMP-' . date('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        return Database::insert('employees', [
            'employee_code'      => $code,
            'full_name'          => $d['full_name'],
            'employee_type'      => $d['employee_type'] ?? 'seller',
            'father_name'        => $d['father_name'] ?? null,
            'national_id'        => $d['national_id'] ?? null,
            'photo'              => $d['photo'] ?? null,
            'phone'              => $d['phone'] ?? null,
            'whatsapp'           => $d['whatsapp'] ?? null,
            'facebook_page_name' => $d['facebook_page_name'] ?? null,
            'facebook_page_url'  => $d['facebook_page_url'] ?? null,
            'facebook_image'     => $d['facebook_image'] ?? null,
            'address'            => $d['address'] ?? null,
            'employment_status'  => $d['employment_status'] ?? 'active',
            'description'        => $d['description'] ?? null,
            'created_by'         => $d['created_by'] ?? auth_id(),
        ]);
    }

    public static function update(int $id, array $d): void
    {
        $fields = [
            'full_name', 'employee_type', 'father_name', 'national_id', 'photo', 'phone', 'whatsapp',
            'facebook_page_name', 'facebook_page_url', 'facebook_image', 'address',
            'employment_status', 'description',
        ];
        $f = array_intersect_key($d, array_flip($fields));
        if ($f) {
            $f['updated_by'] = auth_id();
            Database::update('employees', $f, 'id = :id', [':id' => $id]);
        }
    }

    public static function delete(int $id): void
    {
        Database::query("DELETE FROM employees WHERE id = :id", [':id' => $id]);
    }

    public static function salary(int $employeeId): ?array
    {
        return Database::fetch(
            "SELECT * FROM employee_salary_settings
             WHERE employee_id = :id
             ORDER BY effective_from DESC LIMIT 1", [':id' => $employeeId]);
    }
}
