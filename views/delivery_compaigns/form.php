<?php $isEdit = $company !== null; ?>
<h2 class="text-xl md:text-2xl font-semibold mb-4"><?= $isEdit ? 'Edit' : 'New' ?> Delivery Company</h2>
<?php if ($errors): ?><div class="mb-3 rounded bg-red-100 text-red-800 p-2 text-sm"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" action="<?= url('delivery-companies', ['action' => $isEdit ? 'update' : 'store']) ?>" class="bg-white rounded-xl shadow p-4 space-y-3">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $company['id'] ?>"><?php endif; ?>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div><label class="block text-sm mb-1">Name *</label><input name="name" required value="<?= e($isEdit ? $company['name'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Contact Person</label><input name="contact_person" value="<?= e($isEdit ? $company['contact_person'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Phone</label><input name="phone" value="<?= e($isEdit ? $company['phone'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Address</label><input name="address" value="<?= e($isEdit ? $company['address'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div>
      <label class="block text-sm mb-1">Status</label>
      <select name="status" class="w-full border rounded-lg p-2.5">
        <option value="active" <?= $isEdit && $company['status'] === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $isEdit && $company['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>
  </div>
  <div><label class="block text-sm mb-1">Description</label><textarea name="description" class="w-full border rounded-lg p-2.5"><?= e($isEdit ? $company['description'] : '') ?></textarea></div>
  <button class="bg-slate-800 text-white rounded-lg px-5 py-2.5"><?= $isEdit ? 'Update' : 'Create' ?></button>
</form>

<?php if ($isEdit && !empty($rates)): ?>
<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Delivery Rates</h3>
  <div class="overflow-x-auto"><table class="w-full text-sm min-w-[400px]">
    <thead class="text-left text-slate-600"><tr><th>Province</th><th>Amount</th><th>Currency</th><th>Effective</th><th>Expiry</th></tr></thead>
    <tbody><?php foreach ($rates as $r): ?>
      <tr class="border-t"><td><?= e($r['province_name']) ?></td><td><?= money($r['amount'], $r['currency']) ?></td><td><?= e($r['currency']) ?></td><td><?= e($r['effective_date']) ?></td><td><?= e($r['expiry_date'] ?? '—') ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</div>
<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Add Rate</h3>
  <form method="post" action="<?= url('delivery-companies', ['action' => 'addRate']) ?>" class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="company_id" value="<?= $company['id'] ?>">
    <div>
      <label class="block text-sm mb-1">Province</label>
      <select name="province_id" required class="w-full border rounded-lg p-2.5">
        <?php foreach ($provinces as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name_en']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label class="block text-sm mb-1">Amount</label><input type="number" step="0.01" name="amount" required class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Currency</label><input name="currency" value="AFN" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Effective Date</label><input type="date" name="effective_date" value="<?= date('Y-m-d') ?>" required class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Expiry (optional)</label><input type="date" name="expiry_date" class="w-full border rounded-lg p-2.5"></div>
    <button class="md:col-span-2 bg-slate-800 text-white rounded-lg px-4 py-2.5">Add Rate</button>
  </form>
</div>
<?php endif; ?>