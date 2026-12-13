<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Middleware\RoleMiddleware;
use App\Models\Product;

class ProductController
{
    public function index(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        \render('products/index', [
            'products'   => Product::all(),
            'categories' => Product::categories(),
        ]);
    }

    public function create(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        \render('products/form', [
            'product'    => null,
            'categories' => Product::categories(),
            'errors'     => get_errors(),
        ]);
    }

    public function store(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $v = (new Validator($_POST))->required('name');
        if ($v->fails()) {
            remember_old($_POST);
            set_errors($v->errors());
            redirect('index.php?page=products&action=create');
        }

        // Check limit price logic
        $salePrice = (float) ($_POST['sale_price'] ?? 0);
        $limitPrice = (float) ($_POST['limit_price'] ?? 0);
        
        if ($limitPrice > 0 && $salePrice < $limitPrice) {
            set_errors(['sale_price' => "Sale price cannot be lower than the limit price (" . number_format($limitPrice, 2) . ")."]);
            remember_old($_POST);
            redirect('index.php?page=products&action=create');
        }

        // Auto-generate SKU if empty
        $sku = trim($_POST['sku'] ?? '');
        if (empty($sku)) {
            $sku = $this->generateSku($_POST['name']);
        }

        $baseSku = $sku;
        $counter = 1;
        while (Database::fetch("SELECT id FROM products WHERE sku = :sku", [':sku' => $sku])) {
            $sku = $baseSku . '-' . $counter;
            $counter++;
        }

        $imagePath = null;
        if (!empty($_POST['image_base64'])) {
            $imagePath = $this->saveBase64Image($_POST['image_base64']);
        }

        Product::create([
            'sku'                => $sku,
            'name'               => trim($_POST['name']),
            'name_fa'            => trim($_POST['name_fa'] ?? '') ?: null,
            'name_ps'            => trim($_POST['name_ps'] ?? '') ?: null,
            'image_path'         => $imagePath,
            'category_id'        => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'product_type'       => trim($_POST['product_type'] ?? '') ?: null,
            'real_price'         => (float) ($_POST['real_price'] ?? 0),
            'sale_price'         => $salePrice,
            'limit_price'        => $limitPrice,
            'currency_code'      => $_POST['currency_code'] ?? 'AFN',
            'quantity'           => (float) ($_POST['quantity'] ?? 0),
            'size_weight'        => trim($_POST['size_weight'] ?? '') ?: null,
            'stock_alert_amount' => (float) ($_POST['stock_alert_amount'] ?? 0),
            'description'        => trim($_POST['description'] ?? '') ?: null,
            'introduction'       => trim($_POST['introduction'] ?? '') ?: null,
            'use_for'            => trim($_POST['use_for'] ?? '') ?: null,
            'status'             => $_POST['status'] ?? 'active',
            'created_by'         => Auth::id(),
        ]);

        clear_old();
        flash('success', 'Product created successfully.');
        redirect('index.php?page=products');
    }

    public function show(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager', 'employee']);
        $id = (int) ($_GET['id'] ?? 0);
        $p = Product::find($id);
        if (!$p) {
            flash('error', 'Product not found.');
            redirect('index.php?page=products');
        }
        if (!empty($p['category_id'])) {
            $cat = Database::fetch("SELECT name FROM product_categories WHERE id = :id", [':id' => $p['category_id']]);
            $p['category_name'] = $cat['name'] ?? null;
        }
        \render('products/show', ['product' => $p]);
    }

    public function edit(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        $id = (int) ($_GET['id'] ?? 0);
        $p = Product::find($id);
        if (!$p) {
            flash('error', 'Product not found.');
            redirect('index.php?page=products');
        }
        \render('products/form', [
            'product'    => $p,
            'categories' => Product::categories(),
            'errors'     => get_errors(),
        ]);
    }

    public function update(): void
    {
        RoleMiddleware::handle(['super_admin', 'admin', 'manager']);
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = (int) ($_POST['id'] ?? 0);
        if (!$id) {
            flash('error', 'Invalid product ID.');
            redirect('index.php?page=products');
        }

        $p = Product::find($id);
        if (!$p) {
            flash('error', 'Product not found.');
            redirect('index.php?page=products');
        }

        // Check limit price logic
        $salePrice = (float) ($_POST['sale_price'] ?? 0);
        $limitPrice = (float) ($_POST['limit_price'] ?? 0);
        
        if ($limitPrice > 0 && $salePrice < $limitPrice) {
            set_errors(['sale_price' => "Sale price cannot be lower than the limit price (" . number_format($limitPrice, 2) . ")."]);
            remember_old($_POST);
            redirect('index.php?page=products&action=edit&id=' . $id);
        }

        $newSku = trim($_POST['sku'] ?? '');
        if ($newSku && $newSku !== $p['sku']) {
            $conflict = Database::fetch("SELECT id FROM products WHERE sku = :sku AND id <> :id", [':sku' => $newSku, ':id' => $id]);
            if ($conflict) {
                set_errors(['sku' => 'This SKU already exists on another product.']);
                remember_old($_POST);
                redirect('index.php?page=products&action=edit&id=' . $id);
            }
        }

        $imagePath = $p['image_path'];
        if (!empty($_POST['image_base64'])) {
            $newImg = $this->saveBase64Image($_POST['image_base64']);
            if ($newImg) $imagePath = $newImg;
        }

        Product::update($id, [
            'sku'                => $newSku ?: $p['sku'],
            'name'               => trim($_POST['name'] ?? ''),
            'name_fa'            => trim($_POST['name_fa'] ?? '') ?: null,
            'name_ps'            => trim($_POST['name_ps'] ?? '') ?: null,
            'image_path'         => $imagePath,
            'category_id'        => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'product_type'       => trim($_POST['product_type'] ?? '') ?: null,
            'real_price'         => (float) ($_POST['real_price'] ?? 0),
            'sale_price'         => $salePrice,
            'limit_price'        => $limitPrice,
            'currency_code'      => $_POST['currency_code'] ?? 'AFN',
            'quantity'           => (float) ($_POST['quantity'] ?? 0),
            'size_weight'        => trim($_POST['size_weight'] ?? '') ?: null,
            'stock_alert_amount' => (float) ($_POST['stock_alert_amount'] ?? 0),
            'description'        => trim($_POST['description'] ?? '') ?: null,
            'introduction'       => trim($_POST['introduction'] ?? '') ?: null,
            'use_for'            => trim($_POST['use_for'] ?? '') ?: null,
            'status'             => $_POST['status'] ?? 'active',
        ]);

        clear_old();
        flash('success', 'Product updated successfully.');
        redirect('index.php?page=products');
    }

    public function delete(): void
    {
        RoleMiddleware::handle(['super_admin']);
        Csrf::verify($_POST['csrf_token'] ?? null);
        Product::delete((int) ($_POST['id'] ?? 0));
        flash('success', 'Product deleted.');
        redirect('index.php?page=products');
    }

    // ──────────────────────────────────────────────────────────

    private function generateSku(string $name): string
    {
        $base = strtoupper(trim($name));
        $base = preg_replace('/[^A-Z0-9]+/', '-', $base);
        $base = trim($base, '-');
        $base = substr($base, 0, 10);
        if (empty($base)) $base = 'PROD';
        return $base . '-' . rand(1000, 9999);
    }

    private function saveBase64Image(string $base64Data): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            $ext = strtolower($matches[1]);
            if ($ext === 'jpeg') $ext = 'jpg';
            
            $data = substr($base64Data, strpos($base64Data, ',') + 1);
            $decoded = base64_decode($data);
            
            if ($decoded === false) return null;

            $dir = BASE_PATH . '/public/uploads/products';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);

            $filename = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $filepath = $dir . '/' . $filename;

            if (file_put_contents($filepath, $decoded)) {
                return 'products/' . $filename;
            }
        }
        return null;
    }
}
