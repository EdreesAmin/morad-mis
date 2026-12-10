<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 mb-4">
  <h2 class="text-xl md:text-2xl font-semibold">Customers</h2>
  <a class="bg-slate-800 text-white rounded-lg px-4 py-2 text-sm text-center" href="<?= url('customers', ['action' => 'create']) ?>">+ Add Customer</a>
</div>
<form method="get" class="mb-3 flex gap-2">
  <input type="hidden" name="page" value="customers">
  <input name="q" value="<?= e($q) ?>" placeholder="Search name or phone" class="border rounded-lg p-2.5 flex-1">
  <button class="bg-slate-200 rounded-lg px-4">Search</button>
</form>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm min-w-[640px]">
<thead class="bg-slate-50 text-left text-slate-600"><tr><th class="p-2">Name</th><th>Phone</th><th>Province</th><th>District</th><th>Orders</th><th></th></tr></thead>
<tbody>
<?php foreach ($customers as $c): ?>
<tr class="border-t">
  <td class="p-2"><?= e($c['full_name']) ?></td>
  <td><?= e($c['phone']) ?></td>
  <td><?= e($c['province_name'] ?? '—') ?></td>
  <td><?= e($c['district_name'] ?? '—') ?></td>
  <td><?= (int) ($c['order_count'] ?? 0) ?></td>
  <td><a class="text-blue-600" href="<?= url('customers', ['action' => 'edit', 'id' => $c['id']]) ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>