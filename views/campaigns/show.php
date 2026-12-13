<?php
$statusColors = [
    'planned'   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300',
    'active'    => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400',
    'paused'    => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/30 dark:text-amber-400',
    'completed' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/30 dark:text-blue-400',
    'cancelled' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400',
];
$badgeClass = $statusColors[$campaign['status']] ?? $statusColors['planned'];

$fbUrl = $campaign['fb_page_url'] ?? $campaign['page_url'] ?? null;
$fbName = $campaign['fb_page_name'] ?? $campaign['page_name'] ?? null;
$waName = $campaign['wa_account_name'] ?? null;
$waNumber = $campaign['wa_number'] ?? $campaign['employee_whatsapp'] ?? null;
?>

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <h1 class="text-xl md:text-2xl font-bold"><?= e($campaign['campaign_name']) ?></h1>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border <?= $badgeClass ?>">
                    <?= e($campaign['status']) ?>
                </span>
            </div>
            <p class="text-xs text-slate-500">Created <?= e(date('M d, Y', strtotime($campaign['created_at'] ?? 'now'))) ?></p>
        </div>
        <div class="flex gap-2">
            <a href="<?= url('campaigns', ['action' => 'edit', 'id' => $campaign['id']]) ?>" class="border rounded-xl px-4 py-2 text-sm hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">Edit Campaign</a>
            <a href="<?= url('campaigns') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400 self-center">← Back</a>
        </div>
    </div>

    <!-- Facebook + WhatsApp Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Facebook Page -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Facebook Page</div>
                    <div class="font-semibold text-sm text-slate-900 dark:text-white truncate"><?= e($fbName ?: 'Not linked') ?></div>
                    <?php if ($fbUrl): ?>
                        <a href="<?= e($fbUrl) ?>" target="_blank" class="text-xs text-blue-600 hover:underline truncate block">Open on Facebook →</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- WhatsApp -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">WhatsApp Account</div>
                    <div class="font-semibold text-sm text-slate-900 dark:text-white truncate"><?= e($waName ?: 'Not linked') ?></div>
                    <?php if ($waNumber): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $waNumber) ?>" target="_blank" class="text-xs text-emerald-600 hover:underline truncate block"><?= e($waNumber) ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Employee -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mb-1">Assigned Employee</div>
            <div class="font-semibold text-sm"><?= e($campaign['employee_name'] ?: '—') ?></div>
        </div>

        <!-- Budget -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mb-1">Budget</div>
            <div class="font-bold text-lg text-indigo-600 dark:text-indigo-400"><?= money($campaign['budget']) ?> <?= e($campaign['currency_code']) ?></div>
        </div>

        <!-- Dates -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mb-1">Campaign Period</div>
            <div class="text-sm font-medium">
                <?= e(date('M d, Y', strtotime($campaign['campaign_start'] ?? 'now'))) ?>
                <?php if (!empty($campaign['campaign_end'])): ?>
                    <span class="text-slate-400">→</span> <?= e(date('M d, Y', strtotime($campaign['campaign_end']))) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Description -->
    <?php if (!empty($campaign['description'])): ?>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
        <h2 class="font-semibold text-sm mb-2">Description</h2>
        <p class="text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line"><?= e($campaign['description']) ?></p>
    </div>
    <?php endif; ?>

    <!-- Expenses -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-semibold text-sm">Campaign Expenses</h2>
            <span class="text-xs text-slate-500"><?= count($expenses) ?> entries</span>
        </div>

        <?php if (empty($expenses)): ?>
            <p class="text-sm text-slate-500 py-4 text-center">No expenses recorded for this campaign yet.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs uppercase text-slate-500 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="text-left py-2 pr-2">Date</th>
                            <th class="text-left py-2 px-2">Title</th>
                            <th class="text-right py-2 pl-2">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expenses as $e): ?>
                            <tr class="border-b border-slate-100 dark:border-slate-800 last:border-0">
                                <td class="py-2 text-xs text-slate-500"><?= e(date('M d, Y', strtotime($e['expense_date'] ?? 'now'))) ?></td>
                                <td class="py-2 px-2"><?= e($e['title'] ?? $e['description'] ?? 'Expense') ?></td>
                                <td class="py-2 pl-2 text-right font-medium"><?= money($e['amount'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
