<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Business Info & Branding</h1>
            <p class="text-xs text-slate-500 mt-0.5">Update system name, logos, and contact details.</p>
        </div>
        <a href="<?= url('settings') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back</a>
    </div>

    <form method="POST" action="<?= url('settings', ['action' => 'updateBusinessInfo']) ?>" enctype="multipart/form-data" class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 space-y-6">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">System Name</label>
                <input type="text" name="app_name" value="<?= e($settings['app_name'] ?? 'Morad MIS') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" required>
            </div>

            <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                <label class="block text-sm font-medium mb-2">System Logo</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <?php if (!empty($settings['app_logo'])): ?>
                            <img src="<?= APP_URL ?>/public/uploads/<?= e($settings['app_logo']) ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="app_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                <label class="block text-sm font-medium mb-2">Browser Favicon</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <?php if (!empty($settings['app_favicon'])): ?>
                            <img src="<?= APP_URL ?>/public/uploads/<?= e($settings['app_favicon']) ?>" class="w-8 h-8 object-contain">
                        <?php else: ?>
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="app_favicon" accept="image/*,.ico" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Business Phone</label>
                <input type="text" name="business_phone" value="<?= e($settings['business_phone'] ?? '') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="+93 700 000 000">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Business Email</label>
                <input type="email" name="business_email" value="<?= e($settings['business_email'] ?? '') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="info@morad.com">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Business Address</label>
                <textarea name="business_address" rows="2" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="Kabul, Afghanistan"><?= e($settings['business_address'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex justify-end">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-6 py-2.5 text-sm font-medium">
                Save Changes
            </button>
        </div>
    </form>
</div>
