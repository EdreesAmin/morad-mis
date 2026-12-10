<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Sponsorship Campaigns</h1>
            <p class="text-xs text-slate-500 mt-1">Manage Facebook ad campaigns and track profitability.</p>
        </div>
        <a href="<?= url('campaigns', ['action' => 'create']) ?>" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center">
            + New Campaign
        </a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left p-3">Campaign Name</th>
                        <th class="text-left p-3">Employee</th>
                        <th class="text-right p-3">Budget</th>
                        <th class="text-left p-3">Start Date</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($campaigns as $c): ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                            <td class="p-3 font-medium"><?= e($c['campaign_name']) ?></td>
                            <td class="p-3 text-slate-600 dark:text-slate-400"><?= e($c['employee_name'] ?? '—') ?></td>
                            <td class="p-3 text-right font-semibold"><?= money($c['budget'], $c['currency_code']) ?></td>
                            <td class="p-3 text-slate-500 whitespace-nowrap"><?= e($c['campaign_start']) ?></td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold <?=
                                    $c['status'] === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-300' : 
                                    ($c['status'] === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600')
                                ?>"><?= e(strtoupper($c['status'])) ?></span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="<?= url('campaigns', ['action' => 'edit', 'id' => $c['id']]) ?>" class="text-amber-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($campaigns)): ?>
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No campaigns found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
