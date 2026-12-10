<?php
$role = auth_role();
$canManage = in_array($role, ['super_admin', 'admin'], true);
?>

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Expenses</h1>
            <p class="text-sm text-slate-500 mt-1">Track and manage your business outgoing costs.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Add Expense Form -->
        <?php if ($canManage): ?>
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5">
                <h2 class="font-semibold text-lg mb-4">Record Expense</h2>
                <form method="POST" action="<?= url('expenses', ['action' => 'store']) ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Category</label>
                        <select name="category_id" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Expense Title</label>
                        <input type="text" name="title" required placeholder="e.g. Office Rent" 
                               class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Amount</label>
                            <input type="number" step="0.01" name="amount" required placeholder="0.00" 
                                   class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Currency</label>
                            <select name="currency_code" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                                <option value="AFN">AFN</option>
                                <option value="USD">USD</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Date</label>
                        <input type="date" name="expense_date" required value="<?= date('Y-m-d') ?>" 
                               class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Description (Optional)</label>
                        <textarea name="description" rows="2" 
                                  class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium">
                        Save Expense
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Expense List -->
        <div class="<?= $canManage ? 'lg:col-span-2' : 'lg:col-span-3' ?>">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50">
                    <h2 class="font-semibold">Recent Expenses</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs uppercase text-slate-500">
                            <tr>
                                <th class="text-left p-3">Date</th>
                                <th class="text-left p-3">Title</th>
                                <th class="text-left p-3">Category</th>
                                <th class="text-right p-3">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <?php foreach ($expenses as $ex): ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                                <td class="p-3 whitespace-nowrap text-slate-500"><?= e($ex['expense_date']) ?></td>
                                <td class="p-3 font-medium">
                                    <?= e($ex['title'] ?? 'General Expense') ?>
                                    <?php if (!empty($ex['description'])): ?>
                                        <p class="text-[11px] text-slate-500 truncate max-w-[200px]"><?= e($ex['description']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="p-3"><span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-xs"><?= e($ex['category_name'] ?? 'Uncategorized') ?></span></td>
                                <td class="p-3 text-right font-bold text-red-600">
                                    <?= money($ex['amount'], $ex['currency_code']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($expenses)): ?>
                            <tr><td colspan="4" class="p-6 text-center text-slate-500">No expenses recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
