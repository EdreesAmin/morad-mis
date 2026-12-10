<?php $isEdit = $customer !== null; ?>
<h2 class="text-xl md:text-2xl font-semibold mb-4"><?= $isEdit ? 'Edit' : 'New' ?> Customer</h2>
<?php if ($errors): ?><div class="mb-3 rounded bg-red-100 text-red-800 p-2 text-sm"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" action="<?= url('customers', ['action' => $isEdit ? 'update' : 'store']) ?>" class="bg-white rounded-xl shadow p-4 space-y-3">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $customer['id'] ?>"><?php endif; ?>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div><label class="block text-sm mb-1">Full Name *</label><input name="full_name" required value="<?= e($isEdit ? $customer['full_name'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Phone *</label><input name="phone" required value="<?= e($isEdit ? $customer['phone'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">WhatsApp</label><input name="whatsapp" value="<?= e($isEdit ? $customer['whatsapp'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div>
      <label class="block text-sm mb-1">Province</label>
      <select id="province" name="province_id" data-current="<?= e($isEdit ? $customer['province_id'] : '') ?>" class="w-full border rounded-lg p-2.5">
        <option value="">—</option>
        <?php foreach ($provinces as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $isEdit && $customer['province_id'] === $p['id'] ? 'selected' : '' ?>><?= e($p['name_en']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm mb-1">District</label>
      <select id="district" name="district_id" data-current="<?= e($isEdit ? $customer['district_id'] : '') ?>" class="w-full border rounded-lg p-2.5" disabled>
        <option value="">—</option>
      </select>
    </div>
    <div><label class="block text-sm mb-1">Address</label><input name="address" value="<?= e($isEdit ? $customer['address'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
  </div>
  <div><label class="block text-sm mb-1">Description</label><textarea name="description" class="w-full border rounded-lg p-2.5"><?= e($isEdit ? $customer['description'] : '') ?></textarea></div>
  <button class="bg-slate-800 text-white rounded-lg px-5 py-2.5"><?= $isEdit ? 'Update' : 'Create' ?></button>
</form>
<script>
(async function() {
  const p = document.getElementById('province');
  const d = document.getElementById('district');
  async function load(cur) {
    d.innerHTML = '<option value="">—</option>'; d.disabled = !p.value;
    if (!p.value) return;
    const res = await fetch('index.php?page=locations&action=districts&province=' + encodeURIComponent(p.value));
    const data = await res.json();
    data.forEach(x => { const o = document.createElement('option'); o.value = x.id; o.textContent = x.name_en; if (x.id === cur) o.selected = true; d.appendChild(o); });
  }
  p.addEventListener('change', () => load(''));
  if (p.dataset.current) await load(d.dataset.current);
})();
</script>