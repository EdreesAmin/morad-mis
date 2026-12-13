<?php
$isEdit = !empty($user);
$errs = $errors ?? [];
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold"><?= $isEdit ? 'Edit User' : 'New User' ?></h1>
        </div>
        <a href="<?= url('users') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back</a>
    </div>

    <?php if ($errs): ?>
        <div class="rounded-2xl bg-red-50 text-red-800 border border-red-200 p-3 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach ($errs as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('users', ['action' => $isEdit ? 'update' : 'store']) ?>" id="userForm" class="space-y-5">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><?php endif; ?>

        <!-- Profile Photo -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <?php if ($isEdit && !empty($user['photo'])): ?>
                        <img id="photoPreview" src="<?= APP_URL ?>/public/uploads/<?= e($user['photo']) ?>" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white">
                    <?php else: ?>
                        <div id="photoPlaceholder" class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold shadow-md">
                            <?= strtoupper(substr($isEdit ? ($user['username'] ?? 'U') : 'U', 0, 1)) ?>
                        </div>
                        <img id="photoPreview" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white hidden">
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1">Profile Image</label>
                    <input type="file" id="photoInput" accept="image/*" class="w-full border rounded-xl p-2 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-slate-100 dark:file:bg-slate-700">
                    <input type="hidden" name="photo_base64" id="photoBase64">
                </div>
            </div>
        </section>

        <!-- Credentials -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 space-y-4">
            <h2 class="font-semibold text-lg pb-2 border-b border-slate-100 dark:border-slate-800">Account Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Username <span class="text-red-500">*</span></label>
                    <input name="username" required value="<?= e($isEdit ? $user['username'] : old('username')) ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="<?= e($isEdit ? ($user['email'] ?? '') : old('email')) ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password <?= $isEdit ? '<span class="text-xs text-slate-400">(leave blank to keep)</span>' : '<span class="text-red-500">*</span>' ?></label>
                    <input type="password" name="password" <?= $isEdit ? '' : 'required' ?> minlength="6" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="Min 6 characters">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Role <span class="text-red-500">*</span></label>
                    <select name="role_id" required class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <option value="">— Select Role —</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>" <?= ($isEdit && $user['role_id'] == $r['id']) ? 'selected' : '' ?>>
                                <?= e($r['display_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <?php foreach (['active','inactive','suspended'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($isEdit && $user['status'] === $s) ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </section>

        <!-- Submit -->
        <div class="flex flex-col-reverse sm:flex-row gap-2 pt-2">
            <a href="<?= url('users') ?>" class="w-full sm:w-auto border rounded-xl px-5 py-3 sm:py-2.5 text-sm text-center font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
            <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-6 py-3 sm:py-2.5 text-sm font-medium sm:ml-auto">
                <?= $isEdit ? 'Update User' : 'Create User' ?>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const photoInput = document.getElementById('photoInput');
    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('photoBase64').value = event.target.result;
                const img = document.getElementById('photoPreview');
                img.src = event.target.result;
                img.classList.remove('hidden');
                const placeholder = document.getElementById('photoPlaceholder');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
