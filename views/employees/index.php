<?php
$role = auth_role();
$canManage = in_array($role, ['super_admin', 'admin', 'manager'], true);
?>

<style>
/* Skeleton Loading */
.skeleton {
    background: #e2e8f0;
    background-image: linear-gradient(90deg, #e2e8f0 0px, #f1f5f9 40px, #e2e8f0 80px);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite linear;
    border-radius: 8px;
}
html.dark .skeleton {
    background: #1e293b;
    background-image: linear-gradient(90deg, #1e293b 0px, #334155 40px, #1e293b 80px);
}
@keyframes shimmer {
    0%   { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}
#real-content     { opacity: 0; transition: opacity 0.3s ease-in-out; }
#real-content.loaded { opacity: 1; }
#skeleton-content { transition: opacity 0.3s ease-in-out; }
#skeleton-content.hidden {
    opacity: 0; pointer-events: none; position: absolute;
    top: 0; left: 0; width: 100%; height: 0; overflow: hidden;
}

/* WhatsApp Icon Button */
.wa-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #25D366;
    font-weight: 600;
    text-decoration: none;
    transition: opacity 0.15s ease;
}
.wa-link:hover { opacity: 0.75; text-decoration: underline; }
.wa-link svg { width: 16px; height: 16px; flex-shrink: 0; }
</style>

<!-- ════════════════════════════════════════
     SKELETON LOADING
════════════════════════════════════════ -->
<div id="skeleton-content" class="max-w-7xl mx-auto space-y-6">
    <!-- Header skeleton -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="space-y-2">
            <div class="skeleton h-7 w-40"></div>
            <div class="skeleton h-4 w-32"></div>
        </div>
        <div class="skeleton h-10 w-32 rounded-xl"></div>
    </div>

    <!-- Cards skeleton -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        <?php for ($i = 0; $i < 6; $i++): ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
                <div class="flex items-start gap-3">
                    <div class="skeleton w-14 h-14 rounded-full flex-shrink-0"></div>
                    <div class="flex-1 space-y-2">
                        <div class="skeleton h-4 w-32"></div>
                        <div class="skeleton h-3 w-24"></div>
                        <div class="skeleton h-4 w-20 rounded"></div>
                    </div>
                </div>
                <div class="mt-4 skeleton h-3 w-28"></div>
                <div class="mt-4 flex justify-between">
                    <div class="skeleton h-6 w-20"></div>
                    <div class="skeleton h-6 w-12"></div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- ════════════════════════════════════════
     REAL CONTENT
════════════════════════════════════════ -->
<div id="real-content" class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Employees</h1>
            <p class="text-sm text-slate-500 mt-1"><?= count($employees) ?> team member(s)</p>
        </div>
        <?php if ($canManage): ?>
            <a href="<?= url('employees', ['action' => 'create']) ?>" class="bg-slate-800 hover:bg-slate-900 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center shadow-sm">
                + Add Employee
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($employees)): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-12 text-center">
            <div class="text-5xl mb-3">👥</div>
            <h3 class="font-bold text-lg">No employees found</h3>
            <p class="text-sm text-slate-500 mt-1">Add your first team member to get started.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <?php foreach ($employees as $e):
                $status = strtolower($e['employment_status'] ?? 'active');
                $statusColor = [
                    'active'     => 'bg-green-500',
                    'inactive'   => 'bg-slate-400',
                    'suspended'  => 'bg-amber-500',
                    'terminated' => 'bg-red-500',
                ][$status] ?? 'bg-slate-400';

                $contractLabel = [
                    'salary'      => 'Fixed Salary',
                    'commission'  => 'Commission/Order',
                    'percentage'  => '% Net Profit',
                    'combined'    => 'Salary + Commission',
                ][$e['contract_type'] ?? 'salary'] ?? 'No Contract';

                $typeLabel = ucfirst($e['employee_type'] ?? 'seller');

                $imgUrl = !empty($e['photo'])
                    ? APP_URL . '/public/uploads/' . $e['photo']
                    : null;

                // Clean WhatsApp number (only digits, ensure international prefix)
                $waPhone = preg_replace('/[^0-9]/', '', $e['whatsapp'] ?? '');
                if ($waPhone && !str_starts_with($waPhone, '93') && strlen($waPhone) === 10) {
                    // Assume Afghan local number starting with 07x → convert to +93
                    $waPhone = '93' . substr($waPhone, 1);
                }
                $waLink = $waPhone ? 'https://wa.me/' . $waPhone : null;

                $jsonData = htmlspecialchars(json_encode([
                    'id'         => $e['id'],
                    'code'       => $e['employee_code'],
                    'name'       => $e['full_name'],
                    'type'       => $typeLabel,
                    'status'     => ucfirst($status),
                    'phone'      => $e['phone'] ?? '—',
                    'whatsapp'   => $e['whatsapp'] ?? '—',
                    'wa_link'    => $waLink,
                    'address'    => $e['address'] ?? '—',
                    'nid'        => $e['national_id'] ?? '—',
                    'father'     => $e['father_name'] ?? '—',
                    'contract'   => $contractLabel,
                    'salary'     => number_format((float) ($e['monthly_salary'] ?? 0), 2),
                    'commission' => number_format((float) ($e['fixed_per_order'] ?? 0), 2),
                    'profit_pct' => number_format((float) ($e['profit_percentage'] ?? 0), 2),
                    'currency'   => $e['contract_currency'] ?? 'AFN',
                    'photo'      => $imgUrl,
                    'fb_name'    => $e['facebook_page_name'] ?? null,
                    'fb_url'     => $e['facebook_page_url'] ?? null,
                    'description'=> $e['description'] ?? '',
                    'edit_url'   => url('employees', ['action' => 'edit', 'id' => $e['id']]),
                ]), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden group hover:shadow-md transition-shadow">
                    <!-- Top: Avatar + Status -->
                    <div class="p-4 flex items-start gap-3">
                        <div class="relative flex-shrink-0">
                            <?php if ($imgUrl): ?>
                                <img src="<?= e($imgUrl) ?>" class="w-14 h-14 rounded-full object-cover border-2 border-white dark:border-slate-800 shadow">
                            <?php else: ?>
                                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold shadow">
                                    <?= strtoupper(substr($e['full_name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-slate-900 <?= $statusColor ?>"></span>
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-sm text-slate-800 dark:text-slate-100 truncate"><?= e($e['full_name']) ?></h3>
                            <div class="text-[11px] text-slate-500 font-mono truncate"><?= e($e['employee_code']) ?></div>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 uppercase"><?= e($typeLabel) ?></span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase <?= $status === 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' ?>"><?= e($status) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Contract Type -->
                    <div class="px-4 pb-3">
                        <div class="text-xs text-slate-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <?= e($contractLabel) ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/20">
                        <button type="button" onclick="openEmployeeModal(<?= $jsonData ?>)" class="text-xs text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View More
                        </button>

                        <?php if ($canManage): ?>
                            <a href="<?= url('employees', ['action' => 'edit', 'id' => $e['id']]) ?>" class="text-xs text-amber-600 hover:text-amber-800 dark:text-amber-400 font-medium flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ═══════════════ EMPLOYEE MODAL ═══════════════ -->
<div id="employeeModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEmployeeModal()"></div>

    <div class="absolute bottom-0 sm:bottom-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 w-full sm:max-w-xl bg-white dark:bg-slate-900 sm:rounded-3xl rounded-t-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] transition-transform transform translate-y-full sm:translate-y-0" id="modalPanel">
        <button onclick="closeEmployeeModal()" class="absolute top-4 right-4 z-10 bg-black/20 hover:bg-black/40 text-white p-2 rounded-full backdrop-blur-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- Modal Header -->
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-6 text-white text-center">
            <div id="modalAvatarWrap" class="mx-auto mb-3"></div>
            <h2 id="modalName" class="text-2xl font-bold"></h2>
            <p id="modalCode" class="text-sm opacity-80 font-mono"></p>
            <div class="flex justify-center gap-2 mt-3">
                <span id="modalType" class="px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase"></span>
                <span id="modalStatus" class="px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase"></span>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6 overflow-y-auto space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">Phone</div>
                    <div id="modalPhone" class="font-semibold text-sm"></div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">WhatsApp</div>
                    <div id="modalWhatsapp" class="font-semibold text-sm"></div>
                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl">
                <div class="text-xs text-slate-500 mb-1">Address</div>
                <div id="modalAddress" class="font-semibold text-sm"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">National ID</div>
                    <div id="modalNid" class="font-semibold text-sm"></div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">Father's Name</div>
                    <div id="modalFather" class="font-semibold text-sm"></div>
                </div>
            </div>

            <!-- Contract Details -->
            <div class="bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-xl border border-indigo-100 dark:border-indigo-900/30">
                <h3 class="font-bold text-sm text-indigo-900 dark:text-indigo-300 mb-3">Contract Details</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600 dark:text-slate-400">Type:</span>
                        <span id="modalContract" class="font-semibold text-indigo-700 dark:text-indigo-300"></span>
                    </div>
                    <div id="modalSalaryRow" class="flex justify-between hidden">
                        <span class="text-slate-600 dark:text-slate-400">Monthly Salary:</span>
                        <span id="modalSalary" class="font-semibold"></span>
                    </div>
                    <div id="modalCommissionRow" class="flex justify-between hidden">
                        <span class="text-slate-600 dark:text-slate-400">Per Order:</span>
                        <span id="modalCommission" class="font-semibold"></span>
                    </div>
                    <div id="modalProfitRow" class="flex justify-between hidden">
                        <span class="text-slate-600 dark:text-slate-400">Profit Share:</span>
                        <span id="modalProfitPct" class="font-semibold"></span>
                    </div>
                </div>
            </div>

            <!-- Facebook -->
            <div id="modalFbSection" class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-xl hidden">
                <h3 class="font-bold text-sm text-blue-800 dark:text-blue-300 mb-2">Facebook Page</h3>
                <div id="modalFbName" class="font-semibold text-sm"></div>
                <a id="modalFbUrl" href="#" target="_blank" class="text-xs text-blue-600 underline break-all"></a>
            </div>

            <!-- Description -->
            <div id="modalDescriptionWrap">
                <h3 class="font-bold text-sm mb-1">Description</h3>
                <p id="modalDescription" class="text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line"></p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex gap-2">
            <button onclick="closeEmployeeModal()" class="flex-1 border rounded-xl px-4 py-2.5 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Close</button>
            <a id="modalEditBtn" href="#" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium text-center">Edit Employee</a>
        </div>
    </div>
</div>

<script>
/* ─── Skeleton loader ─── */
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.getElementById('skeleton-content').classList.add('hidden');
        document.getElementById('real-content').classList.add('loaded');
    }, 700);
});

/* ─── WhatsApp icon SVG (reusable) ─── */
const WA_ICON = `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>`;

/* ─── Open modal ─── */
function openEmployeeModal(data) {
    const modal = document.getElementById('employeeModal');
    const panel = document.getElementById('modalPanel');

    // Avatar
    const avatarWrap = document.getElementById('modalAvatarWrap');
    if (data.photo) {
        avatarWrap.innerHTML = `<img src="${data.photo}" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-white/30 shadow-lg">`;
    } else {
        avatarWrap.innerHTML = `<div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center text-3xl font-bold mx-auto border-4 border-white/30">${data.name.charAt(0).toUpperCase()}</div>`;
    }

    document.getElementById('modalName').textContent = data.name;
    document.getElementById('modalCode').textContent = data.code;
    document.getElementById('modalType').textContent = data.type;
    document.getElementById('modalStatus').textContent = data.status;
    document.getElementById('modalPhone').textContent = data.phone;

    // WhatsApp with click-to-chat
    const waCell = document.getElementById('modalWhatsapp');
    if (data.wa_link && data.whatsapp !== '—') {
        waCell.innerHTML = `<a href="${data.wa_link}" target="_blank" class="wa-link" title="Chat on WhatsApp">${WA_ICON} ${data.whatsapp}</a>`;
    } else {
        waCell.innerHTML = `<span class="text-slate-400">${data.whatsapp}</span>`;
    }

    document.getElementById('modalAddress').textContent = data.address;
    document.getElementById('modalNid').textContent = data.nid;
    document.getElementById('modalFather').textContent = data.father;
    document.getElementById('modalContract').textContent = data.contract;

    // Contract rows
    const salRow = document.getElementById('modalSalaryRow');
    const comRow = document.getElementById('modalCommissionRow');
    const pctRow = document.getElementById('modalProfitRow');
    salRow.classList.add('hidden');
    comRow.classList.add('hidden');
    pctRow.classList.add('hidden');

    if (data.contract === 'Fixed Salary' || data.contract === 'Salary + Commission') {
        document.getElementById('modalSalary').textContent = data.salary + ' ' + data.currency;
        salRow.classList.remove('hidden');
    }
    if (data.contract === 'Commission/Order' || data.contract === 'Salary + Commission') {
        document.getElementById('modalCommission').textContent = data.commission + ' ' + data.currency;
        comRow.classList.remove('hidden');
    }
    if (data.contract === '% Net Profit' || data.contract === 'Salary + Commission') {
        document.getElementById('modalProfitPct').textContent = data.profit_pct + '%';
        pctRow.classList.remove('hidden');
    }

    // Facebook
    const fbSection = document.getElementById('modalFbSection');
    if (data.fb_name || data.fb_url) {
        fbSection.classList.remove('hidden');
        document.getElementById('modalFbName').textContent = data.fb_name || '—';
        const fbLink = document.getElementById('modalFbUrl');
        if (data.fb_url) {
            fbLink.href = data.fb_url;
            fbLink.textContent = data.fb_url;
            fbLink.classList.remove('hidden');
        } else {
            fbLink.classList.add('hidden');
        }
    } else {
        fbSection.classList.add('hidden');
    }

    // Description
    const descWrap = document.getElementById('modalDescriptionWrap');
    if (data.description) {
        descWrap.classList.remove('hidden');
        document.getElementById('modalDescription').textContent = data.description;
    } else {
        descWrap.classList.add('hidden');
    }

    document.getElementById('modalEditBtn').href = data.edit_url;

    // Show
    modal.classList.remove('hidden');
    setTimeout(() => panel.classList.remove('translate-y-full'), 10);
    document.body.style.overflow = 'hidden';
}

/* ─── Close modal ─── */
function closeEmployeeModal() {
    const modal = document.getElementById('employeeModal');
    const panel = document.getElementById('modalPanel');
    panel.classList.add('translate-y-full');
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 300);
}
</script>
