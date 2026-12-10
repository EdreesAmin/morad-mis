<?php 
$isEdit = !empty($campaign);
$errs = $errors ?? [];
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl md:text-2xl font-bold"><?= $isEdit ? 'Edit Campaign' : 'New Campaign' ?></h1>
        <a href="<?= url('campaigns') ?>" class="text-sm text-slate-500 hover:text-slate-800">← Back</a>
    </div>

    <?php if ($errs): ?>
        <div class="mb-4 rounded-xl bg-red-50 text-red-800 p-3 text-sm border border-red-200">
            <?= implode('<br>', array_map('e', $errs)) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('campaigns', ['action' => $isEdit ? 'update' : 'store']) ?>" class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $campaign['id'] ?>"><?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Campaign Name <span class="text-red-500">*</span></label>
                <input name="campaign_name" required value="<?= e($isEdit ? $campaign['campaign_name'] : old('campaign_name')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Assigned Employee</label>
                <select name="employee_id" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
                    <option value="">— None —</option>
                    <?php foreach ($employees as $e): ?>
                        <option value="<?= (int) $e['id'] ?>" <?= ($isEdit && (int) $campaign['employee_id'] === (int) $e['id']) ? 'selected' : '' ?>>
                            <?= e($e['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
                    <?php foreach (['planned', 'active', 'paused', 'completed', 'cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($isEdit && $campaign['status'] === $s) ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Start Date</label>
                <input type="date" name="campaign_start" value="<?= e($isEdit ? $campaign['campaign_start'] : date('Y-m-d')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">End Date (Optional)</label>
                <input type="date" name="campaign_end" value="<?= e($isEdit ? $campaign['campaign_end'] : '') ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Budget</label>
                <input type="number" step="0.01" name="budget" value="<?= e($isEdit ? $campaign['budget'] : '0') ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Currency</label>
                <select name="currency_code" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
                    <option value="AFN" <?= ($isEdit && $campaign['currency_code'] === 'AFN') ? 'selected' : '' ?>>AFN</option>
                    <option value="USD" <?= ($isEdit && $campaign['currency_code'] === 'USD') ? 'selected' : '' ?>>USD</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700"><?= e($isEdit ? $campaign['description'] : old('description')) ?></textarea>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-6 py-2.5 text-sm font-medium">
                <?= $isEdit ? 'Update Campaign' : 'Create Campaign' ?>
            </button>
        </div>
    </form>
</div>
