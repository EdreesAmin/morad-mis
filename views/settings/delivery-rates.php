<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Delivery Rates</h1>
            <p class="text-xs text-slate-500 mt-0.5">Set default delivery cost for each province.</p>
        </div>
        <a href="<?= url('settings') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back to Settings</a>
    </div>

    <form method="POST" action="<?= url('settings', ['action' => 'updateDeliveryRates']) ?>" class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <?= csrf_field() ?>

        <div class="p-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h2 class="font-semibold text-sm text-slate-700 dark:text-slate-300">
                    <span id="provinceCount"><?= count($provinces) ?></span> Provinces
                </h2>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" id="searchProvince" placeholder="Search province..." class="flex-1 sm:w-56 border border-slate-300 dark:border-slate-700 rounded-lg px-3 py-2 text-xs bg-white dark:bg-slate-800">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors whitespace-nowrap">
                    Save All
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-xs uppercase text-slate-500 font-semibold">
                    <tr>
                        <th class="px-4 md:px-6 py-3">Province</th>
                        <th class="px-4 md:px-6 py-3">Default Rate (AFG)</th>
                    </tr>
                </thead>
                <tbody id="provinceBody" class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($provinces as $p): ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 province-row" data-name="<?= strtolower(e($p['name'] . ' ' . ($p['name_fa'] ?? ''))) ?>">
                            <td class="px-4 md:px-6 py-3 font-medium">
                                <?= e($p['name']) ?>
                                <?php if (!empty($p['name_fa'])): ?>
                                    <span class="text-xs text-slate-500 ml-1 font-normal" dir="rtl">(<?= e($p['name_fa']) ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 md:px-6 py-3">
                                <div class="relative max-w-[180px]">
                                    <input type="number" step="0.01" min="0"
                                           name="rates[<?= (int) $p['id'] ?>]"
                                           value="<?= number_format((float) $p['delivery_rate'], 2, '.', '') ?>"
                                           class="w-full border border-slate-300 dark:border-slate-700 rounded-lg p-2 pr-12 text-sm text-right bg-white dark:bg-slate-800 focus:ring-2 focus:ring-indigo-500">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">AFG</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex justify-end">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                Save All Changes
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchProvince');
        const rows = document.querySelectorAll('.province-row');
        const countSpan = document.getElementById('provinceCount');

        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            let visible = 0;
            rows.forEach(row => {
                const match = row.dataset.name.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            countSpan.textContent = visible;
        });
    });
</script>
