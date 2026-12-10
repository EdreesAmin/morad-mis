<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 mb-4">
  <h2 class="text-xl md:text-2xl font-semibold">Orders</h2>
  <a class="bg-slate-800 text-white rounded-lg px-4 py-2 text-sm text-center" href="<?= url('orders', ['action' => 'create']) ?>">+ New Order</a>
</div>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm min-w-[640px]">
<thead class="bg-slate-50 text-slate-600 text-left">
<tr><th class="p-2">#</th><th>Customer</th><th>Seller</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr>
</thead>
<tbody>
<?php foreach ($orders as $o): ?>
<tr class="border-t">
  <td class="p-2"><?= e($o['order_number']) ?></td>
  <td><?= e($o['customer_name']) ?></td>
  <td><?= e($o['seller_name']) ?></td>
  <td><?= money($o['total_amount']) ?></td>
  <td><span class="px-2 py-0.5 rounded bg-slate-100 text-xs"><?= e($o['status'] ?? $o['order_status'] ?? '—') ?></span></td>
  <td class="whitespace-nowrap"><?= e(substr($o['order_date'],0,10)) ?></td>
  <td><a class="text-blue-600" href="<?= url('orders', ['action' => 'show', 'id' => $o['id']]) ?>">View</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>