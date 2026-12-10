<?php
$p = $product;
$role = auth_role();
$canManage = in_array($role, ['super_admin', 'admin', 'manager'], true);
?>

<div class="max-w-3xl mx-auto space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="<?= url('products') ?>"
               class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
               title="Back to products">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl md:text-2xl font-bold"><?= e($p['name']) ?></h1>
                <p class="text-xs text-slate-500 font-mono"><?= e($p['sku']) ?></p>
            </div>
        </div>
        <?php if ($canManage): ?>
            <a href="<?= url('products', ['action' => 'edit', 'id' => $p['id']]) ?>"
               class="bg-amber-500 hover:bg-amber-600 text-white rounded-xl px-4 py-2 text-sm font-medium">
                ✏️ Edit
            </a>
        <?php endif; ?>
    </div>

    <!-- Status + price banner -->
    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-lg p-5 text-white">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-xs uppercase tracking-wide opacity-80">Sale Price</div>
                <div class="text-3xl font-bold mt-1"><?= money($p['sale_price']) ?></div>
                <div class="text-xs opacity-80 mt-1">Cost: <?= money($p['real_price']) ?></div>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-lg text-xs font-bold bg-white/20 backdrop-blur">
                    <?= e(strtoupper($p['status'])) ?>
                </span>
                <div class="text-xs opacity-80 mt-2">Stock: <?= (float) $p['quantity'] ?></div>
            </div>
        </div>
    </div>

    <!-- Details grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Category</div>
            <div class="font-semibold"><?= e($p['category_name'] ?? '—') ?></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Product Type</div>
            <div class="font-semibold"><?= e($p['product_type'] ?? '—') ?></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Size / Weight</div>
            <div class="font-semibold"><?= e($p['size_weight'] ?? '—') ?></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Stock Alert Amount</div>
            <div class="font-semibold"><?= (float) ($p['stock_alert_amount'] ?? 0) ?></div>
        </div>
    </div>

    <!-- Descriptions -->
    <?php if (!empty($p['name_fa']) || !empty($p['name_ps'])): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Translations</div>
            <?php if (!empty($p['name_fa'])): ?>
                <div class="text-sm mb-1" dir="rtl">دری: <strong><?= e($p['name_fa']) ?></strong></div>
            <?php endif; ?>
            <?php if (!empty($p['name_ps'])): ?>
                <div class="text-sm" dir="rtl">پشتو: <strong><?= e($p['name_ps']) ?></strong></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($p['description'])): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Description</div>
            <p class="text-sm whitespace-pre-line"><?= e($p['description']) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($p['use_for'])): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs uppercase text-slate-500 mb-2 font-medium">Use For</div>
            <p class="text-sm"><?= e($p['use_for']) ?></p>
        </div>
    <?php endif; ?>

    <div class="text-xs text-slate-500 text-center pt-2">
        Created <?= e($p['created_at'] ?? '—') ?>
        <?php if (!empty($p['updated_at']) && $p['updated_at'] !== $p['created_at']): ?>
            · Updated <?= e($p['updated_at']) ?>
        <?php endif; ?>
    </div>
</div>
