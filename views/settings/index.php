<?php
$groups = [];
if (!empty($settings)) {
    foreach ($settings as $s) {
        $groups[$s['setting_group'] ?: 'General'][] = $s;
    }
}
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">System Settings</h1>
        <p class="text-sm text-slate-500 mt-1">Manage your business configuration and app preferences.</p>
    </div>

    <form method="POST" action="<?= url('settings', ['action' => 'update']) ?>" class="space-y-6">
        <?= csrf_field() ?>

        <?php if (empty($settings)): ?>
            <!-- Empty state fallback if no settings exist in the database yet -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-8 text-center">
                <div class="text-4xl mb-2">⚙️</div>
                <h3 class="font-semibold text-lg">No settings found</h3>
                <p class="text-sm text-slate-500 mt-1">There are no configuration values in the database.</p>
            </div>
        <?php else: ?>
            <?php foreach ($groups as $groupName => $items): ?>
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
                    <!-- Group Header -->
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50">
                        <h2 class="font-semibold text-sm uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            <?= e(ucwords(str_replace('_', ' ', $groupName))) ?>
                        </h2>
                    </div>
                    
                    <!-- Group Items -->
                    <div class="p-4 space-y-4">
                        <?php foreach ($items as $item): ?>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium">
                                        <?= e(ucwords(str_replace('_', ' ', $item['setting_key']))) ?>
                                    </label>
                                    <?php if (!empty($item['description'])): ?>
                                        <p class="text-xs text-slate-500 mt-0.5"><?= e($item['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="md:col-span-2">
                                    <!-- Use select for boolean values, input for text -->
                                    <?php if (in_array(strtolower($item['setting_value']), ['1', '0']) && in_array($item['setting_key'], ['enable_dark_mode', 'enable_remember_me', 'is_active'])): ?>
                                        <select name="settings[<?= e($item['setting_key']) ?>]" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                                            <option value="1" <?= $item['setting_value'] == '1' ? 'selected' : '' ?>>Enabled</option>
                                            <option value="0" <?= $item['setting_value'] == '0' ? 'selected' : '' ?>>Disabled</option>
                                        </select>
                                    <?php else: ?>
                                        <input type="text" name="settings[<?= e($item['setting_key']) ?>]" 
                                               value="<?= e($item['setting_value']) ?>" 
                                               class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Submit Button -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl px-6 py-2.5 text-sm font-medium shadow-lg shadow-slate-900/10 transition-colors">
                    Save Settings
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>
