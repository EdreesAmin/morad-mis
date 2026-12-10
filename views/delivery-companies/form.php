<?php 
$isEdit = !empty($company);
$errs = $errors ?? [];
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl md:text-2xl font-bold"><?= $isEdit ? 'Edit Delivery Company' : 'New Delivery Company' ?></h1>
        <a href="<?= url('delivery-companies') ?>" class="text-sm text-slate-500 hover:text-slate-800">← Back</a>
    </div>

    <?php if ($errs): ?>
        <div class="mb-4 rounded-xl bg-red-50 text-red-800 p-3 text-sm border border-red-200">
            <?= implode('<br>', array_map('e', $errs)) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('delivery-companies', ['action' => $isEdit ? 'update' : 'store']) ?>" class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $company['id'] ?>"><?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Company Name <span class="text-red-500">*</span></label>
                <input name="name" required value="<?= e($isEdit ? $company['name'] : old('name')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Contact Person</label>
                <input name="contact_person" value="<?= e($isEdit ? $company['contact_person'] : old('contact_person')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input name="phone" value="<?= e($isEdit ? $company['phone'] : old('phone')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">WhatsApp</label>
                <input name="whatsapp" value="<?= e($isEdit ? $company['whatsapp'] : old('whatsapp')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Address</label>
                <input name="address" value="<?= e($isEdit ? $company['address'] : old('address')) ?>" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700"><?= e($isEdit ? $company['description'] : old('description')) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700">
                    <option value="active" <?= ($isEdit && $company['status'] === 'active') || !$isEdit ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $isEdit && $company['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-6 py-2.5 text-sm font-medium">
                <?= $isEdit ? 'Update Company' : 'Create Company' ?>
            </button>
        </div>
    </form>

    <!-- Rates Section (Only when editing) -->
    <?php if ($isEdit && !empty($rates)): ?>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden mt-6">
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50">
            <h3 class="font-semibold text-sm">Delivery Rates by Province</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left p-3">Province</th>
                        <th class="text-right p-3">Cost</th>
                        <th class="text-left p-3">Currency</th>
                        <th class="text-left p-3">Effective Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($rates as $r): ?>
                        <tr>
                            <td class="p-3"><?= e($r['province_name']) ?></td>
                            <td class="p-3 text-right font-medium"><?= number_format((float) $r['delivery_cost'], 2) ?></td>
                            <td class="p-3 text-slate-500"><?= e($r['currency_code']) ?></td>
                            <td class="p-3 text-slate-500"><?= e($r['effective_from']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
