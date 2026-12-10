<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Delivery Companies</h1>
            <p class="text-xs text-slate-500 mt-1">Manage third-party logistics partners and their rates.</p>
        </div>
        <a href="<?= url('delivery-companies', ['action' => 'create']) ?>" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center">
            + Add Company
        </a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left p-3">Company Name</th>
                        <th class="text-left p-3">Contact Person</th>
                        <th class="text-left p-3">Phone</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($companies as $c): ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                            <td class="p-3 font-medium"><?= e($c['name']) ?></td>
                            <td class="p-3 text-slate-600 dark:text-slate-400"><?= e($c['contact_person'] ?? '—') ?></td>
                            <td class="p-3 text-slate-600 dark:text-slate-400"><?= e($c['phone'] ?? '—') ?></td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold <?=
                                    $c['status'] === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                                ?>"><?= e(strtoupper($c['status'])) ?></span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="<?= url('delivery-companies', ['action' => 'edit', 'id' => $c['id']]) ?>" class="text-amber-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($companies)): ?>
                        <tr><td colspan="5" class="p-6 text-center text-slate-500">No delivery companies found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
