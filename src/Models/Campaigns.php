cat > src/Models/Campaign.php << 'PHPEOF'
<?php
namespace App\Models;

use App\Core\Database;

/**
 * Sponsorship campaign model.
 * Maps to `sponsorship_campaigns` table.
 */
class Campaign
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT sc.*,
                    e.full_name AS employee_name,
                    fp.page_name AS page_name
             FROM sponsorship_campaigns sc
             LEFT JOIN employees e ON e.id = sc.employee_id
             LEFT JOIN facebook_pages fp ON fp.id = sc.facebook_page_id
             ORDER BY sc.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM sponsorship_campaigns WHERE id = ?", [$id]);
    }

    public static function create(array $d, array $productIds = []): int
    {
        return Database::transaction(function () use ($d, $productIds) {
            $id = Database::insert('sponsorship_campaigns', [
                'campaign_name'       => $d['campaign_name'] ?? ('CMP-' . date('Ymd') . '-' . random_int(1000, 9999)),
                'employee_id'         => $d['employee_id'] ?? null,
                'facebook_page_id'    => $d['facebook_page_id'] ?? null,
                'whatsapp_account_id' => $d['whatsapp_account_id'] ?? null,
                'campaign_start'      => $d['campaign_start'] ?? date('Y-m-d'),
                'campaign_end'        => $d['campaign_end'] ?: null,
                'budget'              => $d['budget'] ?? 0,
                'currency_code'       => $d['currency_code'] ?? 'USD',
                'status'              => $d['status'] ?? 'planned',
                'description'         => $d['description'] ?? null,
                'created_by'          => auth_id(),
            ]);
            foreach ($productIds as $pid) {
                Database::insert('sponsorship_products', [
                    'campaign_id' => $id,
                    'product_id'  => (int) $pid,
                ]);
            }
            return $id;
        });
    }

    public static function update(int $id, array $d, array $productIds = []): void
    {
        $fields = ['campaign_name','employee_id','facebook_page_id','whatsapp_account_id',
                   'campaign_start','campaign_end','budget','currency_code','status','description'];
        $f = array_intersect_key($d, array_flip($fields));
        if ($f) Database::update('sponsorship_campaigns', $f, 'id = ?', [$id]);

        Database::query("DELETE FROM sponsorship_products WHERE campaign_id = ?", [$id]);
        foreach ($productIds as $pid) {
            Database::insert('sponsorship_products', [
                'campaign_id' => $id,
                'product_id'  => (int) $pid,
            ]);
        }
    }

    public static function addExpense(int $campaignId, array $d): int
    {
        return Database::insert('sponsorship_expenses', [
            'campaign_id'   => $campaignId,
            'expense_title' => $d['expense_title'] ?? 'Expense',
            'amount'        => $d['amount'],
            'currency_code' => $d['currency_code'] ?? 'USD',
            'expense_date'  => $d['expense_date'] ?? date('Y-m-d'),
            'description'   => $d['description'] ?? null,
            'created_by'    => auth_id(),
        ]);
    }

    public static function expenses(int $campaignId): array
    {
        return Database::fetchAll(
            "SELECT * FROM sponsorship_expenses WHERE campaign_id = ? ORDER BY expense_date DESC",
            [$campaignId]);
    }

    public static function products(int $campaignId): array
    {
        return Database::fetchAll(
            "SELECT p.* FROM sponsorship_products sp
             JOIN products p ON p.id = sp.product_id
             WHERE sp.campaign_id = ?", [$campaignId]);
    }
}
