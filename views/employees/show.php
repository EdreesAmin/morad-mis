<h2 class="text-xl md:text-2xl font-semibold mb-4"><?= e($employee['full_name']) ?> <span class="text-sm bg-slate-100 px-2 py-1 rounded"><?= e($employee['employee_code']) ?></span></h2>
<div class="bg-white rounded-xl shadow p-4 mb-4">
  <p><strong>Phone:</strong> <?= e($employee['phone']) ?></p>
  <p><strong>WhatsApp:</strong> <?= e($employee['whatsapp'] ?? '—') ?></p>
  <p><strong>Contract:</strong> <?= e($employee['contract_start'] ?? '—') ?> → <?= e($employee['contract_end'] ?? 'ongoing') ?></p>
  <p><strong>Status:</strong> <?= e($employee['status']) ?></p>
</div>

<?php if (in_array(auth_role(), ['super_admin','admin'], true)): ?>
<div class="bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Salary & Commission Settings</h3>
  <form method="post" action="<?= url('employees', ['action' => 'salary']) ?>" class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="employee_id" value="<?= $employee['id'] ?>">
    <div><label class="block text-sm mb-1">Base Monthly Salary</label><input type="number" step="0.01" name="base_monthly_salary" value="<?= e($salary['base_monthly_salary'] ?? 0) ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Fixed Commission / Order</label><input type="number" step="0.01" name="fixed_commission_per_order" value="<?= e($salary['fixed_commission_per_order'] ?? 0) ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Profit Commission %</label><input type="number" step="0.01" name="profit_commission_percent" value="<?= e($salary['profit_commission_percent'] ?? 0) ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Profit Basis</label>
      <select name="commissionable_profit_basis" class="w-full border rounded-lg p-2.5">
        <?php foreach (['net_profit','gross_profit','revenue'] as $b): ?>
          <option value="<?= $b ?>" <?= ($salary['commissionable_profit_basis'] ?? '') === $b ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$b)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="flex items-center gap-4">
      <label class="flex items-center gap-2"><input type="checkbox" name="enable_fixed_commission" value="1" <?= !empty($salary['enable_fixed_commission']) ? 'checked' : '' ?>> Fixed enabled</label>
      <label class="flex items-center gap-2"><input type="checkbox" name="enable_profit_commission" value="1" <?= !empty($salary['enable_profit_commission']) ? 'checked' : '' ?>> Profit % enabled</label>
    </div>
    <div><label class="block text-sm mb-1">Effective Start</label><input type="date" name="effective_start" value="<?= date('Y-m-d') ?>" required class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Effective End</label><input type="date" name="effective_end" class="w-full border rounded-lg p-2.5"></div>
    <button class="md:col-span-2 bg-slate-800 text-white rounded-lg px-4 py-2.5">Save Salary Settings</button>
  </form>
</div>
<?php endif; ?>