<?php
namespace App\Controllers;

use App\Core\Database;

class LocationController
{
    public function provinces(): void
    {
        header('Content-Type: application/json');
        $rows = Database::fetchAll("SELECT id, code, name, name_fa, name_ps FROM provinces ORDER BY name");
        echo json_encode($rows);
    }

    public function districts(): void
    {
        header('Content-Type: application/json');
        $pid = (int) ($_GET['province_id'] ?? 0);
        if (!$pid) { echo json_encode([]); return; }
        $rows = Database::fetchAll(
            "SELECT id, code, name, name_fa, name_ps FROM districts WHERE province_id = :pid ORDER BY name",
            [':pid' => $pid]
        );
        echo json_encode($rows);
    }
}
