cat > src/Controllers/ShipmentController.php << 'PHPEOF'
<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;
use App\Models\Shipment;

class ShipmentController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $shipments = Database::fetchAll(
            "SELECT od.*, o.order_number, dc.name AS company_name, p.name AS province_name
             FROM order_deliveries od
             JOIN orders o ON o.id = od.order_id
             LEFT JOIN delivery_companies dc ON dc.id = od.delivery_company_id
             LEFT JOIN provinces p ON p.id = od.province_id
             ORDER BY od.id DESC LIMIT 200");
        \render('deliveries/index', [
            'shipments' => $shipments,
            'pending'   => 0,
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        $sid = (int) ($_POST['shipment_id'] ?? 0);
        $oid = (int) ($_POST['order_id'] ?? 0);
        Shipment::updateStatus($sid, [
            'new_status'      => $_POST['new_status'] ?? 'in_transit',
            'reported_status' => $_POST['reported_status'] ?? 'in_transit',
            'company_reference'=> $_POST['company_reference'] ?? null,
            'notes'           => $_POST['notes'] ?? null,
        ]);
        flash('success', 'Shipment updated.');
        redirect(url('orders', ['action' => 'show', 'id' => $oid]));
    }
}
