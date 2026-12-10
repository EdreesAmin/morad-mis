<?php
$role = auth_role();
$canManage = in_array($role, ['super_admin', 'admin', 'manager'], true);
?>

<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Products</h1>
            <p class="text-sm text-slate-500 mt-1"><?= count($products) ?> products in your catalog</p>
        </div>
        <?php if ($canManage): ?>
            <a href="<?= url('products', ['action' => 'create']) ?>" class="bg-slate-800 hover:bg-slate-900 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center shadow-sm">
                + Add Product
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-12 text-center">
            <div class="text-5xl mb-3">📦</div>
            <h3 class="font-bold text-lg">No products found</h3>
            <p class="text-sm text-slate-500 mt-1">Add your first product to start selling.</p>
            <?php if ($canManage): ?>
                <a href="<?= url('products', ['action' => 'create']) ?>" class="inline-block mt-4 bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2 text-sm font-medium">
                    + Add Product
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            <?php foreach ($products as $p): 
                $isLow = (float) $p['quantity_on_hand'] <= (float) $p['stock_alert_amount'];
                // Prepare image URL
                $imgUrl = APP_URL . '/public/images/placeholder.png'; // Default
                if (!empty($p['image_path'])) {
                    $imgUrl = str_starts_with($p['image_path'], 'http') 
                        ? $p['image_path'] 
                        : APP_URL . '/public/uploads/' . $p['image_path'];
                }
                
                // Prepare JSON for the modal (escaped safely)
                $jsonData = htmlspecialchars(json_encode([
                    'id' => $p['id'],
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'category' => $p['category_name'] ?? 'Uncategorized',
                    'sale_price' => number_format((float) $p['sale_price'], 2) . ' ' . $p['currency_code'],
                    'real_price' => number_format((float) $p['real_price'], 2) . ' ' . $p['currency_code'],
                    'quantity' => (float) $p['quantity_on_hand'],
                    'stock_alert' => (float) $p['stock_alert_amount'],
                    'image' => $imgUrl,
                    'is_low' => $isLow,
                    'introduction' => $p['introduction'] ?? '',
                    'description' => $p['description'] ?? '',
                    'status' => $p['status'],
                    'edit_url' => url('products', ['action' => 'edit', 'id' => $p['id']])
                ]), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden group hover:shadow-md transition-shadow flex flex-col">
                    
                    <!-- Image Container -->
                    <div class="relative aspect-[4/3] bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <img src="<?= e($imgUrl) ?>" alt="<?= e($p['name']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='<?= APP_URL ?>/public/images/placeholder.png'">
                        
                        <!-- Status Badge -->
                        <span class="absolute top-3 left-3 px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide backdrop-blur-sm shadow-sm <?=
                            $p['status'] === 'active' ? 'bg-green-500/90 text-white' : 
                            ($p['status'] === 'inactive' ? 'bg-slate-500/90 text-white' : 'bg-red-500/90 text-white')
                        ?>"><?= e($p['status']) ?></span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="text-[11px] font-semibold text-indigo-500 uppercase tracking-wider mb-1">
                            <?= e($p['category_name'] ?? 'Uncategorized') ?>
                        </div>
                        
                        <h3 class="font-bold text-slate-800 dark:text-slate-100 line-clamp-2 leading-tight mb-2">
                            <?= e($p['name']) ?>
                        </h3>
                        
                        <div class="text-xs text-slate-500 font-mono mb-3"><?= e($p['sku']) ?></div>

                        <div class="mt-auto flex items-end justify-between">
                            <div>
                                <div class="text-lg font-bold text-slate-900 dark:text-white">
                                    <?= money($p['sale_price'], $p['currency_code']) ?>
                                </div>
                                <div class="text-xs <?= $isLow ? 'text-red-500 font-bold' : 'text-slate-500' ?> flex items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <?= (float) $p['quantity_on_hand'] ?> in stock
                                </div>
                            </div>
                            
                            <!-- View Button -->
                            <button type="button" onclick="openProductModal(<?= $jsonData ?>)" 
                                    class="bg-slate-100 dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-slate-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 p-2 rounded-xl transition-colors" title="View Details">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ═══════════════ PRODUCT MODAL ═══════════════ -->
<div id="productModal" class="fixed inset-0 z-[100] hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeProductModal()"></div>
    
    <!-- Modal Content -->
    <div class="absolute bottom-0 sm:bottom-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 w-full sm:max-w-2xl bg-white dark:bg-slate-900 sm:rounded-3xl rounded-t-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] transition-transform transform translate-y-full sm:translate-y-0" id="modalPanel">
        
        <!-- Close Button -->
        <button onclick="closeProductModal()" class="absolute top-4 right-4 z-10 bg-black/20 hover:bg-black/40 text-white p-2 rounded-full backdrop-blur-md transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- Image Header -->
        <div class="relative h-64 sm:h-72 w-full bg-slate-100 dark:bg-slate-800 flex-shrink-0">
            <img id="modalImg" src="" alt="Product" class="w-full h-full object-contain sm:object-cover">
        </div>

        <!-- Scrollable Body -->
        <div class="p-6 overflow-y-auto">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div id="modalCategory" class="text-xs font-bold text-indigo-500 uppercase tracking-wider mb-1"></div>
                    <h2 id="modalName" class="text-2xl font-bold text-slate-900 dark:text-white leading-tight"></h2>
                    <div id="modalSku" class="text-sm font-mono text-slate-500 mt-1"></div>
                </div>
                <div id="modalStatusBadge" class="px-3 py-1 rounded-lg text-xs font-bold uppercase"></div>
            </div>

            <!-- Key Stats Grid -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800">
                    <div class="text-xs text-slate-500 mb-1">Sale Price</div>
                    <div id="modalSalePrice" class="text-lg font-bold text-slate-900 dark:text-white"></div>
                    <div id="modalRealPrice" class="text-[11px] text-slate-400 mt-0.5"></div>
                </div>
                <div id="modalStockBox" class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800">
                    <div class="text-xs text-slate-500 mb-1">In Stock</div>
                    <div id="modalQty" class="text-lg font-bold"></div>
                    <div id="modalAlertLevel" class="text-[11px] text-slate-400 mt-0.5"></div>
                </div>
            </div>

            <!-- Introduction -->
            <div class="mb-4">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">Introduction</h3>
                <p id="modalIntroduction" class="text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line"></p>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">Description</h3>
                <p id="modalDescription" class="text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line"></p>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex gap-2 flex-shrink-0">
            <button onclick="closeProductModal()" class="flex-1 border rounded-xl px-4 py-2.5 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Close</button>
            <a id="modalEditBtn" href="#" class="flex-1 bg-slate-800 hover:bg-slate-900 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center transition-colors">Edit Product</a>
        </div>
    </div>
</div>

<script>
function openProductModal(data) {
    const modal = document.getElementById('productModal');
    const panel = document.getElementById('modalPanel');
    
    // Populate data
    document.getElementById('modalImg').src = data.image;
    document.getElementById('modalCategory').textContent = data.category;
    document.getElementById('modalName').textContent = data.name;
    document.getElementById('modalSku').textContent = 'SKU: ' + data.sku;
    document.getElementById('modalSalePrice').textContent = data.sale_price;
    document.getElementById('modalRealPrice').textContent = 'Cost: ' + data.real_price;
    document.getElementById('modalQty').textContent = data.quantity;
    document.getElementById('modalAlertLevel').textContent = 'Alert at: ' + data.stock_alert;
    
    document.getElementById('modalIntroduction').textContent = data.introduction || 'No introduction provided.';
    document.getElementById('modalDescription').textContent = data.description || 'No description provided.';
    
    document.getElementById('modalEditBtn').href = data.edit_url;

    // Status Badge
    const statusBadge = document.getElementById('modalStatusBadge');
    statusBadge.textContent = data.status;
    statusBadge.className = 'px-3 py-1 rounded-lg text-xs font-bold uppercase ' + 
        (data.status === 'active' ? 'bg-green-100 text-green-700' : 
         data.status === 'inactive' ? 'bg-slate-200 text-slate-700' : 'bg-red-100 text-red-700');

    // Stock Styling
    const stockBox = document.getElementById('modalStockBox');
    const qtyEl = document.getElementById('modalQty');
    if (data.is_low) {
        stockBox.className = 'bg-red-50 dark:bg-red-900/20 p-3 rounded-xl border border-red-200 dark:border-red-900/50';
        qtyEl.className = 'text-lg font-bold text-red-600 dark:text-red-400';
    } else {
        stockBox.className = 'bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800';
        qtyEl.className = 'text-lg font-bold text-green-600 dark:text-green-400';
    }

    // Show Modal with Animation
    modal.classList.remove('hidden');
    // Small delay to allow CSS display update before animation
    setTimeout(() => {
        panel.classList.remove('translate-y-full');
    }, 10);
    
    document.body.style.overflow = 'hidden'; // Lock scroll
}

function closeProductModal() {
    const modal = document.getElementById('productModal');
    const panel = document.getElementById('modalPanel');
    
    // Animate out
    panel.classList.add('translate-y-full');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 300); // Match transition duration
}
</script>
