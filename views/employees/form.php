<?php
$isEdit = !empty($employee);
$errs   = $errors ?? [];
$v      = fn(string $k, $default = '') => e($isEdit ? ($employee[$k] ?? $default) : old($k, $default));
$contract = $contract ?? [];
$salary   = $salary ?? [];
$roles    = $roles ?? [];
?>

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold"><?= $isEdit ? 'Edit Employee' : 'New Employee' ?></h1>
        </div>
        <a href="<?= url('employees') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back</a>
    </div>

    <?php if ($errs): ?>
        <div class="rounded-2xl bg-red-50 text-red-800 border border-red-200 p-3 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach ($errs as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('employees', ['action' => $isEdit ? 'update' : 'store']) ?>" id="employeeForm" class="space-y-4">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $employee['id'] ?>"><?php endif; ?>

        <!-- 1. BASIC INFO -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold mb-4 pb-2 border-b border-slate-100 dark:border-slate-800">Basic Information</h2>

            <div class="flex items-center gap-4 mb-4">
                <div class="relative">
                    <?php if ($isEdit && !empty($employee['photo'])): ?>
                        <img id="photoPreview" src="<?= APP_URL ?>/public/uploads/<?= e($employee['photo']) ?>" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white">
                    <?php else: ?>
                        <div id="photoPlaceholder" class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold shadow-md">
                            <?= strtoupper(substr($isEdit ? ($employee['full_name'] ?? 'U') : 'U', 0, 1)) ?>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Full Name *</label>
                    <input name="full_name" required value="<?= $v('full_name') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Employee Type *</label>
                    <select name="employee_type" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <?php foreach (['manager' => 'Manager', 'seller' => 'Seller', 'delivery' => 'Delivery', 'other' => 'Other'] as $k => $lbl): ?>
                            <option value="<?= $k ?>" <?= $v('employee_type', 'seller') === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Father's Name</label>
                    <input name="father_name" value="<?= $v('father_name') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">National ID</label>
                    <input name="national_id" value="<?= $v('national_id') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone *</label>
                    <input name="phone" required value="<?= $v('phone') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="<?= $v('email') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="employee@example.com">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp</label>
                    <input name="whatsapp" value="<?= $v('whatsapp') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <input name="address" value="<?= $v('address') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="employment_status" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <?php foreach (['active','inactive','suspended','terminated'] as $s): ?>
                            <option value="<?= $s ?>" <?= $v('employment_status', 'active') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </section>

        <!-- 2. FACEBOOK -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold mb-4 pb-2 border-b border-slate-100 dark:border-slate-800">Facebook (Optional)</h2>

            <div class="flex items-center gap-4 mb-4">
                <div>
                    <?php if ($isEdit && !empty($employee['facebook_image'])): ?>
                        <img id="fbPreview" src="<?= APP_URL ?>/public/uploads/<?= e($employee['facebook_image']) ?>" class="w-16 h-16 rounded-xl object-cover shadow border border-slate-200">
                    <?php else: ?>
                        <img id="fbPreview" class="w-16 h-16 rounded-xl object-cover shadow border border-slate-200 hidden">
                        <div id="fbPlaceholder" class="w-16 h-16 rounded-xl bg-blue-100 flex items-center justify-center text-blue-500">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1">Facebook Image</label>
                    <input type="file" id="fbInput" accept="image/*" class="w-full border rounded-xl p-2 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-slate-100 dark:file:bg-slate-700">
                    <input type="hidden" name="fb_image_base64" id="fbBase64">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Page Name</label>
                    <input name="facebook_page_name" value="<?= $v('facebook_page_name') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Page URL</label>
                    <input name="facebook_page_url" value="<?= $v('facebook_page_url') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
            </div>
        </section>

        <!-- 3. CONTRACT & SALARY -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold mb-4 pb-2 border-b border-slate-100 dark:border-slate-800">Contract & Salary</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Contract Type *</label>
                    <select name="contract_type" id="contractType" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <option value="salary" <?= ($contract['contract_type'] ?? '') === 'salary' ? 'selected' : '' ?>>Fixed Salary</option>
                        <option value="commission" <?= ($contract['contract_type'] ?? '') === 'commission' ? 'selected' : '' ?>>Commission per Order</option>
                        <option value="percentage" <?= ($contract['contract_type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Percentage per Net Profit</option>
                        <option value="combined" <?= ($contract['contract_type'] ?? '') === 'combined' ? 'selected' : '' ?>>Combined (Salary + Commission)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Currency</label>
                    <select name="contract_currency" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <option value="AFN" <?= ($contract['currency_code'] ?? 'AFN') === 'AFN' ? 'selected' : '' ?>>AFN</option>
                        <option value="USD" <?= ($contract['currency_code'] ?? '') === 'USD' ? 'selected' : '' ?>>USD</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Start Date</label>
                    <input type="date" name="contract_start_date" value="<?= e($contract['contract_start_date'] ?? date('Y-m-d')) ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">End Date (Optional)</label>
                    <input type="date" name="contract_end_date" value="<?= e($contract['contract_end_date'] ?? '') ?>" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 border border-slate-200 dark:border-slate-700">
                <div id="inputSalary" class="hidden mb-3">
                    <label class="block text-sm font-medium mb-1">Monthly Salary</label>
                    <input type="number" step="0.01" min="0" name="monthly_salary" value="<?= e($salary['monthly_salary'] ?? 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div id="inputCommission" class="hidden mb-3">
                    <label class="block text-sm font-medium mb-1">Commission per Order</label>
                    <input type="number" step="0.01" min="0" name="fixed_per_order" value="<?= e($salary['fixed_per_order'] ?? 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <div id="inputPercentage" class="hidden mb-3">
                    <label class="block text-sm font-medium mb-1">Profit Percentage (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="profit_percentage" value="<?= e($salary['profit_percentage'] ?? 0) ?>" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
            </div>
        </section>

        <!-- 4. LOGIN ACCOUNT -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold mb-4 pb-2 border-b border-slate-100 dark:border-slate-800 flex items-center gap-2">
                <span>🔐 Login Account</span>
            </h2>

            <label class="flex items-center gap-2 cursor-pointer select-none mb-4">
                <input type="checkbox" name="create_login" value="1" id="createLoginToggle" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" <?= (!$isEdit) ? 'checked' : '' ?>>
                <span class="text-sm font-medium">Create a user account for this employee</span>
            </label>

            <div id="loginFields" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Username *</label>
                    <input name="username" id="usernameField" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="e.g. ahmed.k">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password *</label>
                    <input type="password" name="password" id="passwordField" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="Min 6 characters">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Role *</label>
                    <select name="role_id" id="roleField" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <option value="">— Select role —</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= e($r['display_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Change Password (Only in edit mode) -->
            <?php if ($isEdit): ?>
            <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                <h3 class="text-sm font-semibold mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Change Password
                </h3>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="password" name="new_password" minlength="6" placeholder="New password (min 6 chars)" class="flex-1 border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    <button type="submit" formaction="<?= url('employees', ['action' => 'changePassword']) ?>" class="bg-amber-500 hover:bg-amber-600 text-white rounded-xl px-4 py-2.5 text-sm font-medium whitespace-nowrap">Update Password</button>
                </div>
                <input type="hidden" name="employee_id" value="<?= (int) $employee['id'] ?>">
            </div>
            <?php endif; ?>
        </section>

        <!-- Description & Submit -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <label class="block text-sm font-medium mb-2">Description / Notes</label>
            <textarea name="description" rows="3" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700"><?= $v('description') ?></textarea>
        </section>

        <!-- Submit buttons — responsive: stacked full-width on mobile, side-by-side on sm+ -->
        <div class="flex flex-col-reverse sm:flex-row gap-2 pt-2">
            <a href="<?= url('employees') ?>" class="w-full sm:w-auto border rounded-xl px-4 py-3 sm:py-2.5 text-sm text-center font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
            <button type="submit" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-5 py-3 sm:py-2.5 text-sm font-medium sm:ml-auto">
                <?= $isEdit ? 'Update Employee' : 'Create Employee' ?>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Avatar Preview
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

    // Facebook Image Preview
    const fbInput = document.getElementById('fbInput');
    if (fbInput) {
        fbInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('fbBase64').value = event.target.result;
                const img = document.getElementById('fbPreview');
                img.src = event.target.result;
                img.classList.remove('hidden');
                const placeholder = document.getElementById('fbPlaceholder');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    // Contract Type Dynamic Inputs
    const ctSelect = document.getElementById('contractType');
    const boxSalary = document.getElementById('inputSalary');
    const boxCommission = document.getElementById('inputCommission');
    const boxPercentage = document.getElementById('inputPercentage');

    function updateContractInputs() {
        const type = ctSelect.value;
        boxSalary.classList.add('hidden');
        boxCommission.classList.add('hidden');
        boxPercentage.classList.add('hidden');

        if (type === 'salary') boxSalary.classList.remove('hidden');
        else if (type === 'commission') boxCommission.classList.remove('hidden');
        else if (type === 'percentage') boxPercentage.classList.remove('hidden');
        else if (type === 'combined') {
            boxSalary.classList.remove('hidden');
            boxCommission.classList.remove('hidden');
            boxPercentage.classList.remove('hidden');
        }
    }

    if (ctSelect) {
        ctSelect.addEventListener('change', updateContractInputs);
        updateContractInputs();
    }

    // Login Fields Toggle
    const loginToggle = document.getElementById('createLoginToggle');
    const loginFields = document.getElementById('loginFields');
    const userInp = document.getElementById('usernameField');
    const passInp = document.getElementById('passwordField');
    const roleInp = document.getElementById('roleField');

    function updateLoginVisibility() {
        const on = loginToggle.checked;
        loginFields.style.display = on ? '' : 'none';
        if (on) {
            userInp.setAttribute('required', 'required');
            passInp.setAttribute('required', 'required');
            roleInp.setAttribute('required', 'required');
        } else {
            userInp.removeAttribute('required');
            passInp.removeAttribute('required');
            roleInp.removeAttribute('required');
        }
    }

    if (loginToggle) {
        loginToggle.addEventListener('change', updateLoginVisibility);
        updateLoginVisibility();
    }
});
</script>
