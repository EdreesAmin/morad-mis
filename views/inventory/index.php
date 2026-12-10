<?php
$role = auth_role();
$canManage = in_array($role, ['super_admin', 'admin'], true);
?>

<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Inventory</h1>
            <p class="text-sm text-slate-500 mt-1">Manage product stock levels and view history.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Side: Adjust Stock Form (if permitted) -->
        <?php if ($canManage): ?>
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5">
                <h2 class="font-semibold text-lg mb-4">Adjust Stock</h2>
                <form method="POST" action="<?= url('inventory', ['action' => 'adjust']) ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Product</label>
                        <select name="product_id" required class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                            <option value="">— Select product —</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= (int) $p['id'] ?>">
                                    <?= e($p['name']) ?> (Current: <?= (float) $p['quantity_on_hand'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Quantity Change</label>
                        <input type="number" step="0.01" name="quantity" required 
                               placeholder="e.g. 10 to add, -5 to remove"
                               class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Reason / Type</label>
                        <select name="transaction_type" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                            <option value="adjustment">Manual Adjustment</option>
                            <option value="purchase">New Stock Purchase</option>
                            <option value="damaged">Damaged Goods</option>
                            <option value="return">Customer Return</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Note (Optional)</label>
                        <input type="text" name="notes" placeholder="e.g. Received from supplier"
                               class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>

                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium">
                        Apply Adjustment
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Right Side: Balances & Low Stock -->
        <div class="<?= $canManage ? 'lg:col-span-2' : 'lg:col-span-3' ?> space-y-6">
            
            <!-- Low Stock Alerts -->
            <?php if (!empty($lowStock)): ?>
            <div class="bg-red-50 dark:bg-red-950/30 rounded-2xl border border-red-200 dark:border-red-900 p-5">
                <h2 class="font-semibold text-red-800 dark:text-red-200 flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Low Stock Alerts
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-red-700 dark:text-red-300 border-b border-red-200 dark:border-red-800">
                                <th class="text-left py-2">SKU</th>
                                <th class="text-left py-2">Product</th>
                                <th class="text-right py-2">On Hand</th>
                                <th class="text-right py-2">Alert Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStock as $l): ?>
                            <tr class="border-b border-red-100 dark:border-red-900/50 last:border-0">
                                <td class="py-2 font-mono text-xs"><?= e($l['sku'] ?? '') ?></td>
                                <td class="py-2"><?= e($l['name'] ?? '') ?></td>
                                <td class="py-2 text-right font-bold"><?= (float) $l['quantity_on_hand'] ?></td>
                                <td class="py-2 text-right opacity-70"><?= (float) $l['stock_alert_amount'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Current Balances -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex justify-between items-center">
                    <h2 class="font-semibold">Current Stock Balances</h2>
                    <a href="<?= url('products') ?>" class="text-xs text-indigo-600 font-medium">Manage Products →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs uppercase text-slate-500">
                            <tr>
                                <th class="text-left p-3">SKU</th>
                                <th class="text-left p-3">Product</th>
                                <th class="text-right p-3">In Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <?php foreach ($balances as $b): 
                                $isLow = (float) $b['quantity_on_hand'] <= (float) $b['stock_alert_amount'];
                            ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                                <td class="p-3 font-mono text-xs text-slate-500"><?= e($b['sku'] ?? '') ?></td>
                                <td class="p-3 font-medium"><?= e($b['name'] ?? '') ?></td>
                                <td class="p-3 text-right font-bold <?= $isLow ? 'text-red-600' : '' ?>">
                                    <?= (float) $b['quantity_on_hand'] ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Stock History -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden mt-6">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="font-semibold">Recent Stock History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Product</th>
                        <th class="text-left p-3">Type</th>
                        <th class="text-right p-3">Qty</th>
                        <th class="text-left p-3">User</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($history as $h): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                        <td class="p-3 whitespace-nowrap text-slate-500 text-xs"><?= e($h['created_at'] ?? '') ?></td>
                        <td class="p-3"><?= e($h['product_name'] ?? '') ?></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-xs"><?= e(str_replace('_', ' ', $h['transaction_type'] ?? '')) ?></span></td>
                        <td class="p-3 text-right font-semibold <?= ($h['quantity'] ?? 0) < 0 ? 'text-red-600' : 'text-green-600' ?>">
                            <?= ($h['quantity'] ?? 0) > 0 ? '+' : '' ?><?= (float) ($h['quantity'] ?? 0) ?>
                        </td>
                        <td class="p-3 text-slate-500"><?= e($h['user_name'] ?? 'System') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($history)): ?>
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">No stock history found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
