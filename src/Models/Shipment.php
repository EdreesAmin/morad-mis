cat > src/Models/Shipment.php << 'PHPEOF'
<?php
namespace App\Models;

use App\Core\Database;

/**
 * Shipment model — maps to `order_deliveries` + `delivery_status_updates`.
 */
class Shipment
{
    public static function findByOrder(int $orderId): ?array
    {
        return Database::fetch(
            "SELECT od.*, dc.name AS company_name
             FROM order_deliveries od
             LEFT JOIN delivery_companies dc ON dc.id = od.delivery_company_id
             WHERE od.order_id = ?", [$orderId]);
    }

    public static function create(array $d): int
    {
        return Database::insert('order_deliveries', [
            'order_id'               => $d['order_id'],
            'delivery_company_id'    => $d['delivery_company_id'] ?? null,
            'province_id'            => $d['province_id'] ?? null,
            'district_id'            => $d['district_id'] ?? null,
            'tracking_number'        => $d['tracking_number'] ?? null,
            'actual_delivery_cost'   => $d['actual_delivery_cost'] ?? 0,
            'customer_delivery_charge'=> $d['customer_delivery_charge'] ?? 0,
            'delivery_status'        => $d['delivery_status'] ?? 'pending',
            'notes'                  => $d['notes'] ?? null,
            'created_by'             => auth_id(),
        ]);
    }

    public static function updateStatus(int $shipmentId, array $d): void
    {
        Database::transaction(function () use ($shipmentId, $d) {
            Database::update('order_deliveries', [
                'delivery_status' => $d['new_status'],
                'notes'           => $d['notes'] ?? null,
            ], 'id = ?', [$shipmentId]);

            Database::insert('delivery_status_updates', [
                'order_delivery_id' => $shipmentId,
                'reported_status'   => $d['reported_status'] ?? 'in_transit',
                'company_reference' => $d['company_reference'] ?? null,
                'report_notes'      => $d['notes'] ?? null,
                'report_date'       => now(),
                'recorded_by'       => auth_id(),
            ]);
        });
    }

    public static function history(int $shipmentId): array
    {
        return Database::fetchAll(
            "SELECT * FROM delivery_status_updates
             WHERE order_delivery_id = ?
             ORDER BY id DESC", [$shipmentId]);
    }
}
