<?php
namespace App\Services;

use App\Core\Database;

class LocationService
{
    public static function provinces(): array
    {
        return Database::fetchAll(
            "SELECT * FROM provinces ORDER BY name");
    }

    public static function districts(string $provinceId): array
    {
        return Database::fetchAll(
            "SELECT * FROM districts WHERE province_id = :pid ORDER BY name", 
            [':pid' => $provinceId]);
    }

    public static function districtBelongsToProvince(string $districtId, string $provinceId): bool
    {
        return (bool) Database::fetch(
            "SELECT 1 ok FROM districts WHERE id = :did AND province_id = :pid", 
            [':did' => $districtId, ':pid' => $provinceId]);
    }

    public static function importFromJson(string $path): array
    {
        if (!file_exists($path)) return ['provinces' => 0, 'districts' => 0];
        $json = json_decode(file_get_contents($path), true);
        $pCount = 0; $dCount = 0;
        
        foreach ($json['provinces'] ?? [] as $prov) {
            $exists = Database::fetch("SELECT id FROM provinces WHERE id = :id", [':id' => $prov['id']]);
            if (!$exists) {
                Database::insert('provinces', [
                    'id' => $prov['id'], 
                    'name' => $prov['name']['en'] ?? '',
                    'name_fa' => $prov['name']['fa'] ?? '', 
                    'name_ps' => $prov['name']['ps'] ?? '',
                ]);
                $pCount++;
            }
            foreach ($prov['districts'] ?? [] as $d) {
                $dex = Database::fetch("SELECT id FROM districts WHERE id = :id", [':id' => $d['id']]);
                if (!$dex) {
                    Database::insert('districts', [
                        'id' => $d['id'], 
                        'province_id' => $prov['id'],
                        'name' => $d['name']['en'] ?? '', 
                        'name_fa' => $d['name']['fa'] ?? '',
                        'name_ps' => $d['name']['ps'] ?? '',
                    ]);
                    $dCount++;
                }
            }
        }
        return ['provinces' => $pCount, 'districts' => $dCount];
    }
}
