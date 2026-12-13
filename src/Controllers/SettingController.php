<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Middleware\RoleMiddleware;

class SettingController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        render('settings/index');
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        flash('success', 'Settings updated successfully.');
        redirect('index.php?page=settings');
    }

    public function profile(): void
    {
        $user = Auth::user();
        render('settings/profile', ['user' => $user]);
    }

    public function businessInfo(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        
        $settings = [
            'app_name'         => setting('app_name', 'Morad MIS'),
            'app_logo'         => setting('app_logo', ''),
            'app_favicon'      => setting('app_favicon', ''),
            'business_phone'   => setting('business_phone', ''),
            'business_email'   => setting('business_email', ''),
            'business_address' => setting('business_address', ''),
        ];

        render('settings/business-info', ['settings' => $settings]);
    }

    public function updateBusinessInfo(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        save_setting('app_name', trim($_POST['app_name'] ?? 'Morad MIS'), 'general');
        save_setting('business_phone', trim($_POST['business_phone'] ?? ''), 'business');
        save_setting('business_email', trim($_POST['business_email'] ?? ''), 'business');
        save_setting('business_address', trim($_POST['business_address'] ?? ''), 'business');

        if (!empty($_FILES['app_logo']['name'])) {
            $logo = $this->uploadFile($_FILES['app_logo'], 'branding');
            if ($logo) save_setting('app_logo', $logo, 'branding');
        }

        if (!empty($_FILES['app_favicon']['name'])) {
            $favicon = $this->uploadFile($_FILES['app_favicon'], 'branding');
            if ($favicon) save_setting('app_favicon', $favicon, 'branding');
        }

        flash('success', 'Branding updated successfully.');
        redirect('index.php?page=settings&action=general');
    }

    private function uploadFile(array $file, string $folder): ?string
    {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'ico', 'svg'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed) || $file['error'] !== UPLOAD_ERR_OK) return null;

        $dir = BASE_PATH . '/public/uploads/' . $folder;
        if (!is_dir($dir)) @mkdir($dir, 0775, true);

        $filename = bin2hex(random_bytes(8)) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            return $folder . '/' . $filename;
        }
        return null;
    }

    public function deliveryRates(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        $provinces = Database::fetchAll("SELECT id, name, name_fa, delivery_rate FROM provinces ORDER BY name ASC");
        render('settings/delivery-rates', ['provinces' => $provinces]);
    }

    public function updateDeliveryRates(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $rates = $_POST['rates'] ?? [];
        $updated = 0;
        foreach ($rates as $pid => $rate) {
            if ((int)$pid > 0) {
                Database::query("UPDATE provinces SET delivery_rate = :rate WHERE id = :pid", [':pid' => (int) $pid, ':rate' => (float) $rate]);
                $updated++;
            }
        }
        flash('success', "Delivery rates updated for {$updated} provinces.");
        redirect('index.php?page=settings&action=delivery-rates');
    }

    public function comingSoon(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin']);
        render('settings/coming-soon');
    }
}
