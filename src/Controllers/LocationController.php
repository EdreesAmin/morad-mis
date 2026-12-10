<?php
namespace App\Controllers;

use App\Core\Response;
use App\Services\LocationService;

class LocationController
{
    public function districts(): void
    {
        $pid = $_GET['province'] ?? '';
        Response::json($pid ? LocationService::districts($pid) : []);
    }
    public function provinces(): void
    {
        Response::json(LocationService::provinces());
    }
}