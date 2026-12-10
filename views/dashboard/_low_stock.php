<?php if (!empty($lowStock)): ?>
<div class="mt-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <h3 class="font-semibold">Low Stock Alerts</h3>
        <a href="<?= url('inventory') ?>" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="text-left p-3">SKU</th>
                    <th class="text-left p-3">Product</th>
                    <th class="text-right p-3">On hand</th>
                    <th class="text-right p-3">Alert</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php foreach ($lowStock as $l): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                        <td class="p-3 font-mono text-xs text-slate-500"><?= e($l['sku'] ?? '') ?></td>
                        <td class="p-3"><?= e($l['name'] ?? '') ?></td>
                        <td class="p-3 text-right font-semibold text-red-600 tabular-nums"><?= e((int) ($l['quantity_on_hand'] ?? 0)) ?></td>
                        <td class="p-3 text-right text-slate-500 tabular-nums"><?= e((int) ($l['stock_alert_amount'] ?? 0)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
