<?php
$isEdit = !empty($product);
$errs   = $errors ?? [];
$v      = fn(string $k, $default = '') => e($isEdit ? ($product[$k] ?? $default) : old($k, $default));
?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold"><?= $isEdit ? 'Edit Product' : 'New Product' ?></h1>
        </div>
        <a href="<?= url('products') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back</a>
    </div>

    <?php if ($errs): ?>
        <div class="mb-4 rounded-2xl bg-red-50 dark:bg-red-950/50 text-red-800 dark:text-red-200 border border-red-200 dark:border-red-900 p-3 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach ($errs as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('products', ['action' => $isEdit ? 'update' : 'store']) ?>" id="productForm"
          class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 space-y-6">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><?php endif; ?>

        <!-- Image Upload -->
        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 border border-slate-200 dark:border-slate-700">
            <label class="block text-sm font-medium mb-2">Product Image</label>
            <div id="imagePreview" class="mb-3 <?= empty($product['image_path']) ? 'hidden' : '' ?>">
                <img id="previewImg" src="<?= !empty($product['image_path']) ? (str_starts_with($product['image_path'], 'http') ? e($product['image_path']) : APP_URL . '/public/uploads/' . e($product['image_path'])) : '' ?>" class="w-32 h-32 object-cover rounded-lg border-2 border-white shadow">
            </div>
            <input type="file" id="imageInput" accept="image/*" class="w-full border rounded-xl p-2 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer">
            <input type="hidden" name="image_base64" id="imageBase64">
        </div>

        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Product Name (EN) <span class="text-red-500">*</span></label>
                <input name="name" required value="<?= $v('name') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">SKU</label>
                <input name="sku" value="<?= $v('sku') ?>" placeholder="Leave empty to auto-generate" class="w-full border rounded-xl p-2.5 text-sm font-mono bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Category</label>
                <select name="category_id" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    <option value="">—</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= $isEdit && (int) $product['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Quantity -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Quantity on Hand</label>
                <input type="number" step="0.001" min="0" name="quantity" value="<?= $v('quantity', 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stock alert level</label>
                <input type="number" step="0.001" min="0" name="stock_alert_amount" value="<?= $v('stock_alert_amount', 5) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
        </div>

        <!-- Pricing -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Cost (real price)</label>
                <input type="number" step="0.01" min="0" name="real_price" value="<?= $v('real_price', 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sale price</label>
                <input type="number" step="0.01" min="0" name="sale_price" id="salePriceInput" value="<?= $v('sale_price', 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Limit Price (Min Sale)</label>
                <input type="number" step="0.01" min="0" name="limit_price" id="limitPriceInput" value="<?= $v('limit_price', 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                <p class="text-[11px] text-slate-500 mt-1">Cannot sell below this price.</p>
            </div>
        </div>

        <!-- Details -->
        <div>
            <label class="block text-sm font-medium mb-1">Introduction / Overview</label>
            <textarea name="introduction" rows="3" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="Long detailed introduction..."><?= $v('introduction') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Short Description</label>
            <textarea name="description" rows="2" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700"><?= $v('description') ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Size / weight</label>
                <input name="size_weight" value="<?= $v('size_weight') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Use for</label>
                <input name="use_for" value="<?= $v('use_for') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    <?php foreach (['active', 'inactive', 'discontinued'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($isEdit ? $product['status'] : 'active') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="flex gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
            <a href="<?= url('products') ?>" class="border rounded-xl px-4 py-2.5 text-sm hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
            <button type="submit" id="submitBtn" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-5 py-2.5 text-sm font-medium ml-auto">
                <?= $isEdit ? 'Update Product' : 'Create Product' ?>
            </button>
        </div>
    </form>
</div>

<script>
// --- Image Upload Logic ---
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(event) {
        document.getElementById('imageBase64').value = event.target.result;
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');
        img.src = event.target.result;
        preview.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
});

// --- Live Price Limit Warning ---
const saleInput = document.getElementById('salePriceInput');
const limitInput = document.getElementById('limitPriceInput');

function checkPriceLimit() {
    const sale = parseFloat(saleInput.value) || 0;
    const limit = parseFloat(limitInput.value) || 0;
    
    // Reset styles
    saleInput.classList.remove('border-red-500', 'bg-red-50', 'dark:bg-red-900/20', 'ring-2', 'ring-red-500');
    
    if (limit > 0 && sale < limit) {
        saleInput.classList.add('border-red-500', 'bg-red-50', 'dark:bg-red-900/20', 'ring-2', 'ring-red-500');
        saleInput.title = "Sale price is below the limit price!";
    } else {
        saleInput.title = "";
    }
}

saleInput.addEventListener('input', checkPriceLimit);
limitInput.addEventListener('input', checkPriceLimit);
checkPriceLimit(); // Check on page load
</script>
