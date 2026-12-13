<?php
namespace App\Models;

use App\Core\Database;

class Campaign
{
    public static function all(): array
    {
        return Database::fetchAll(
            "SELECT sc.*,
                    e.full_name AS employee_name,
                    fp.page_name AS fb_page_name,
                    fp.page_url AS fb_page_url,
                    wa.account_name AS wa_account_name,
                    wa.phone_number AS wa_number
             FROM sponsorship_campaigns sc
             LEFT JOIN employees e ON e.id = sc.employee_id
             LEFT JOIN facebook_pages fp ON fp.id = sc.facebook_page_id
             LEFT JOIN business_whatsapp_accounts wa ON wa.id = sc.whatsapp_account_id
             ORDER BY sc.id DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT sc.*,
                    e.full_name AS employee_name,
                    fp.page_name AS page_name,
                    fp.page_url AS page_url
             FROM sponsorship_campaigns sc
             LEFT JOIN employees e ON e.id = sc.employee_id
             LEFT JOIN facebook_pages fp ON fp.id = sc.facebook_page_id
             WHERE sc.id = :id", [':id' => $id]);
    }

    public static function findFull(int $id): ?array
    {
        return Database::fetch(
            "SELECT sc.*,
                    e.full_name AS employee_name,
                    e.whatsapp AS employee_whatsapp,
                    fp.page_name AS fb_page_name,
                    fp.page_url AS fb_page_url,
                    wa.account_name AS wa_account_name,
                    wa.phone_number AS wa_number
             FROM sponsorship_campaigns sc
             LEFT JOIN employees e ON e.id = sc.employee_id
             LEFT JOIN facebook_pages fp ON fp.id = sc.facebook_page_id
             LEFT JOIN business_whatsapp_accounts wa ON wa.id = sc.whatsapp_account_id
             WHERE sc.id = :id", [':id' => $id]);
    }

    public static function create(array $d, array $productIds = []): int
    {
        return Database::transaction(function () use ($d, $productIds) {
            $id = Database::insert('sponsorship_campaigns', [
                'campaign_name'       => $d['campaign_name'] ?? ('CMP-' . date('Ymd') . '-' . random_int(1000, 9999)),
                'employee_id'         => $d['employee_id'] ?? null,
                'facebook_page_id'    => $d['facebook_page_id'] ?: null,
                'page_name'           => $d['page_name'] ?? null,
                'page_url'            => $d['page_url'] ?? null,
                'whatsapp_account_id' => $d['whatsapp_account_id'] ?: null,
                'campaign_start'      => $d['campaign_start'] ?? date('Y-m-d'),
                'campaign_end'        => $d['campaign_end'] ?: null,
                'budget'              => $d['budget'] ?? 0,
                'currency_code'       => $d['currency_code'] ?? 'AFN',
                'status'              => $d['status'] ?? 'planned',
                'description'         => $d['description'] ?? null,
                'created_by'          => auth_id(),
            ]);

            return $id;
        });
    }

    public static function update(int $id, array $d): void
    {
        $fields = ['campaign_name','employee_id','facebook_page_id','page_name','page_url',
                   'whatsapp_account_id','campaign_start','campaign_end','budget','currency_code','status','description'];
        $f = array_intersect_key($d, array_flip($fields));
        if (array_key_exists('facebook_page_id', $f) && empty($f['facebook_page_id'])) $f['facebook_page_id'] = null;
        if (array_key_exists('whatsapp_account_id', $f) && empty($f['whatsapp_account_id'])) $f['whatsapp_account_id'] = null;
        if (array_key_exists('employee_id', $f) && empty($f['employee_id'])) $f['employee_id'] = null;
        
        if ($f) {
            Database::update('sponsorship_campaigns', $f, 'id = :id', [':id' => $id]);
        }
    }

    public static function expenses(int $campaignId): array
    {
        return Database::fetchAll(
            "SELECT * FROM sponsorship_expenses WHERE campaign_id = :cid ORDER BY expense_date DESC",
            [':cid' => $campaignId]
        );
    }
}
