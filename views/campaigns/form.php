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

            <!-- Employee Search -->
            <div class="relative" id="employeeWrapper">
                <label class="block text-sm font-medium mb-1">Assigned Employee</label>
                <input type="text" id="employeeSearch" placeholder="Search or select employee..." autocomplete="off" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500" value="<?= $isEdit ? e($campaign['employee_name'] ?? '') : '' ?>">
                <input type="hidden" name="employee_id" id="employeeId" value="<?= $isEdit ? (int) $campaign['employee_id'] : '' ?>">
                <div id="employeeDropdown" class="hidden absolute z-10 w-full mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg max-h-60 overflow-y-auto"></div>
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

            <!-- Facebook Page Name -->
            <div>
                <label class="block text-sm font-medium mb-1">Page Name</label>
                <input type="text" name="page_name" id="pageNameInput" placeholder="e.g. My Business Page" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700" value="<?= $isEdit ? e($campaign['page_name'] ?? '') : '' ?>">
            </div>

            <!-- Facebook Page URL -->
            <div>
                <label class="block text-sm font-medium mb-1">Page Link</label>
                <input type="url" name="page_url" id="pageUrlInput" placeholder="https://facebook.com/..." class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700" value="<?= $isEdit ? e($campaign['page_url'] ?? '') : '' ?>">
            </div>

            <!-- WhatsApp Account Search -->
            <div class="relative md:col-span-2" id="waWrapper">
                <label class="block text-sm font-medium mb-1">WhatsApp Account</label>
                <input type="text" id="waSearch" placeholder="Search or select WhatsApp account..." autocomplete="off" class="w-full border rounded-xl p-2.5 text-sm dark:bg-slate-800 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500" value="<?= $isEdit ? e($campaign['wa_account_name'] ?? '') : '' ?>">
                <input type="hidden" name="whatsapp_account_id" id="waId" value="<?= $isEdit ? (int) $campaign['whatsapp_account_id'] : '' ?>">
                <div id="waDropdown" class="hidden absolute z-10 w-full mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg max-h-60 overflow-y-auto"></div>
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
                    <option value="AFN" <?= ($isEdit && $campaign['currency_code'] === 'AFN') ? 'selected' : '' ?>>AFG</option>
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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // PHP data
        const EMPLOYEES = <?= json_encode($employees) ?>;
        const WA_ACCOUNTS = <?= json_encode($whatsappAccounts) ?>;

        // Elements
        const empInput = document.getElementById('employeeSearch');
        const empHidden = document.getElementById('employeeId');
        const empDropdown = document.getElementById('employeeDropdown');
        const pageNameInput = document.getElementById('pageNameInput');
        const pageUrlInput = document.getElementById('pageUrlInput');
        
        const waInput = document.getElementById('waSearch');
        const waHidden = document.getElementById('waId');
        const waDropdown = document.getElementById('waDropdown');

        // Helper to find matching WhatsApp account by phone number
        function findWhatsAppByPhone(phoneNumber) {
            if (!phoneNumber) return null;
            const cleanPhone = phoneNumber.replace(/\D/g, '');
            return WA_ACCOUNTS.find(wa => {
                const waClean = wa.phone_number.replace(/\D/g, '');
                return waClean === cleanPhone || waClean.endsWith(cleanPhone) || cleanPhone.endsWith(waClean);
            });
        }

        // --- Employee Rendering ---
        let empIndex = -1;

        function renderEmployees(query) {
            const q = (query || '').toLowerCase().trim();
            const filtered = EMPLOYEES.filter(e => e.full_name.toLowerCase().includes(q));
            empDropdown.innerHTML = '';
            
            if (filtered.length === 0) {
                empDropdown.innerHTML = `<div class="px-3 py-2 text-sm text-slate-500">No employees found</div>`;
            } else {
                filtered.forEach((emp, i) => {
                    const div = document.createElement('div');
                    div.className = `px-3 py-2 text-sm cursor-pointer hover:bg-indigo-50 dark:hover:bg-slate-700 ${i === empIndex ? 'bg-indigo-50 dark:bg-slate-700' : ''}`;
                    div.textContent = emp.full_name;
                    
                    div.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        empInput.value = emp.full_name;
                        empHidden.value = emp.id;
                        
                        // Auto-fill Facebook
                        pageNameInput.value = emp.facebook_page_name || '';
                        pageUrlInput.value = emp.facebook_page_url || '';
                        
                        // Auto-fill WhatsApp - find by employee's number or use fallback
                        const matched = findWhatsAppByPhone(emp.whatsapp);
                        if (matched) {
                            waInput.value = matched.account_name;
                            waHidden.value = matched.id;
                        } else if (emp.whatsapp) {
                            // Fallback: show employee name + number as a virtual WhatsApp account
                            waInput.value = emp.full_name + ' (' + emp.whatsapp + ')';
                            waHidden.value = '';
                        } else {
                            waInput.value = '';
                            waHidden.value = '';
                        }
                        
                        empDropdown.classList.add('hidden');
                    });
                    empDropdown.appendChild(div);
                });
            }
        }

        empInput.addEventListener('focus', () => { empDropdown.classList.remove('hidden'); empIndex = -1; renderEmployees(empInput.value); });
        empInput.addEventListener('input', (e) => { empDropdown.classList.remove('hidden'); empIndex = -1; empHidden.value = ''; renderEmployees(e.target.value); });
        empInput.addEventListener('keydown', (e) => {
            if (empDropdown.classList.contains('hidden')) return;
            const items = empDropdown.querySelectorAll('div[class*="cursor-pointer"]');
            if (!items.length) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); empIndex = Math.min(empIndex + 1, items.length - 1); updateHighlight(items, empIndex); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); empIndex = Math.max(empIndex - 1, 0); updateHighlight(items, empIndex); }
            else if (e.key === 'Enter') { e.preventDefault(); if (empIndex >= 0 && items[empIndex]) items[empIndex].dispatchEvent(new Event('mousedown')); }
            else if (e.key === 'Escape') { empDropdown.classList.add('hidden'); }
        });

        // --- WhatsApp Rendering ---
        let waIndex = -1;

        function renderWa(query) {
            const q = (query || '').toLowerCase().trim();
            const filtered = WA_ACCOUNTS.filter(w => w.account_name.toLowerCase().includes(q) || w.phone_number.includes(q));
            waDropdown.innerHTML = '';
            
            if (filtered.length === 0) {
                waDropdown.innerHTML = `<div class="px-3 py-2 text-sm text-slate-500">No accounts found</div>`;
            } else {
                filtered.forEach((wa, i) => {
                    const div = document.createElement('div');
                    div.className = `px-3 py-2 text-sm cursor-pointer hover:bg-indigo-50 dark:hover:bg-slate-700 ${i === waIndex ? 'bg-indigo-50 dark:bg-slate-700' : ''}`;
                    div.innerHTML = `<span class="font-medium">${wa.account_name}</span> <span class="text-xs text-slate-500">(${wa.phone_number})</span>`;
                    
                    div.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        waInput.value = wa.account_name;
                        waHidden.value = wa.id;
                        waDropdown.classList.add('hidden');
                    });
                    waDropdown.appendChild(div);
                });
            }
        }

        waInput.addEventListener('focus', () => { waDropdown.classList.remove('hidden'); waIndex = -1; renderWa(waInput.value); });
        waInput.addEventListener('input', (e) => { waDropdown.classList.remove('hidden'); waIndex = -1; waHidden.value = ''; renderWa(e.target.value); });
        waInput.addEventListener('keydown', (e) => {
            if (waDropdown.classList.contains('hidden')) return;
            const items = waDropdown.querySelectorAll('div[class*="cursor-pointer"]');
            if (!items.length) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); waIndex = Math.min(waIndex + 1, items.length - 1); updateHighlight(items, waIndex); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); waIndex = Math.max(waIndex - 1, 0); updateHighlight(items, waIndex); }
            else if (e.key === 'Enter') { e.preventDefault(); if (waIndex >= 0 && items[waIndex]) items[waIndex].dispatchEvent(new Event('mousedown')); }
            else if (e.key === 'Escape') { waDropdown.classList.add('hidden'); }
        });

        function updateHighlight(items, index) {
            items.forEach((item, i) => {
                if (i === index) { item.classList.add('bg-indigo-50', 'dark:bg-slate-700'); item.scrollIntoView({ block: 'nearest' }); }
                else { item.classList.remove('bg-indigo-50', 'dark:bg-slate-700'); }
            });
        }

        // Close dropdowns on outside click
        document.addEventListener('click', (e) => {
            if (!document.getElementById('employeeWrapper').contains(e.target)) empDropdown.classList.add('hidden');
            if (!document.getElementById('waWrapper').contains(e.target)) waDropdown.classList.add('hidden');
        });
    });
</script>
