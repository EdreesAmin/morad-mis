<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 mb-4">
  <h2 class="text-xl md:text-2xl font-semibold">Delivery Companies</h2>
  <a class="bg-slate-800 text-white rounded-lg px-4 py-2 text-sm text-center" href="<?= url('delivery-companies', ['action' => 'create']) ?>">+ Add Company</a>
</div>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm min-w-[640px]">
<thead class="bg-slate-50 text-left text-slate-600"><tr><th class="p-2">Name</th><th>Contact</th><th>Phone</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($companies as $c): ?>
<tr class="border-t">
  <td class="p-2"><?= e($c['name']) ?></td>
  <td><?= e($c['contact_person'] ?? '—') ?></td>
  <td><?= e($c['phone'] ?? '—') ?></td>
  <td><?= e($c['status']) ?></td>
  <td><a class="text-blue-600" href="<?= url('delivery-companies', ['action' => 'edit', 'id' => $c['id']]) ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>