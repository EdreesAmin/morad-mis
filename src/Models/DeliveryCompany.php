<?php
namespace App\Models;

use App\Core\Database;

class DeliveryCompany
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT * FROM delivery_companies ORDER BY name");
    }

    public static function active(): array
    {
        return Database::fetchAll(
            "SELECT * FROM delivery_companies WHERE status = 'active' ORDER BY name");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM delivery_companies WHERE id = :id", [':id' => $id]);
    }

    public static function create(array $d): int
    {
        return Database::insert('delivery_companies', [
            'name'           => $d['name'],
            'contact_person' => $d['contact_person'] ?? null,
            'phone'          => $d['phone'] ?? null,
            'whatsapp'       => $d['whatsapp'] ?? null,
            'address'        => $d['address'] ?? null,
            'description'    => $d['description'] ?? null,
            'status'         => $d['status'] ?? 'active',
        ]);
    }

    public static function update(int $id, array $d): void
    {
        $fields = ['name','contact_person','phone','whatsapp','address','description','status'];
        $f = array_intersect_key($d, array_flip($fields));
        if ($f) {
            Database::update('delivery_companies', $f, 'id = :id', [':id' => $id]);
        }
    }

    public static function rates(int $companyId): array
    {
        return Database::fetchAll(
            "SELECT r.*, p.name AS province_name
             FROM delivery_company_rates r
             JOIN provinces p ON p.id = r.province_id
             WHERE r.delivery_company_id = :cid
             ORDER BY p.name", [':cid' => $companyId]);
    }

    public static function addRate(int $companyId, array $d): int
    {
        return Database::insert('delivery_company_rates', [
            'delivery_company_id' => $companyId,
            'province_id'         => $d['province_id'],
            'delivery_cost'       => $d['delivery_cost'],
            'currency_code'       => $d['currency_code'] ?? 'AFN',
            'effective_from'      => $d['effective_from'] ?? date('Y-m-d'),
            'effective_until'     => $d['effective_until'] ?: null,
            'is_active'           => 1,
        ]);
    }
}
