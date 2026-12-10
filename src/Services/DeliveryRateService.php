<?php
namespace App\Services;

use App\Core\Database;

class DeliveryRateService
{
    public static function suggest(int $companyId, string $provinceId): ?array
    {
        return Database::fetch(
            "SELECT * FROM delivery_rates WHERE delivery_company_id=? AND province_id=?
             AND effective_date <= CURDATE() AND (expiry_date IS NULL OR expiry_date >= CURDATE())
             ORDER BY effective_date DESC LIMIT 1", [$companyId, $provinceId]);
    }
}