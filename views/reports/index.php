<h2 class="text-xl md:text-2xl font-semibold mb-4">Business Reports</h2>
<form method="get" class="mb-4 flex flex-wrap gap-2">
  <input type="hidden" name="page" value="reports">
  <input type="date" name="from" value="<?= e($from) ?>" class="border rounded-lg p-2.5">
  <input type="date" name="to" value="<?= e($to) ?>" class="border rounded-lg p-2.5">
  <button class="bg-slate-800 text-white rounded-lg px-4">Apply</button>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
  <?php foreach ($profit as $k => $v): ?>
    <div class="bg-white rounded-xl shadow p-4">
      <div class="text-xs text-slate-500"><?= e(ucwords(str_replace('_',' ',$k))) ?></div>
      <div class="text-xl font-bold <?= $v < 0 ? 'text-red-600' : '' ?>"><?= money($v) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
  <div class="bg-white rounded-xl shadow p-4">
    <h3 class="font-semibold mb-2">Orders by Status</h3>
    <div class="overflow-x-auto"><table class="w-full text-sm">
      <thead class="text-left text-slate-600"><tr><th>Status</th><th>Count</th><th>Total</th></tr></thead>
      <tbody><?php foreach ($byStatus as $r): ?>
        <tr class="border-t"><td><?= e($r['order_status']) ?></td><td><?= e($r['c']) ?></td><td><?= money($r['total']) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </div>
  <div class="bg-white rounded-xl shadow p-4">
    <h3 class="font-semibold mb-2">Top Employees</h3>
    <div class="overflow-x-auto"><table class="w-full text-sm">
      <thead class="text-left text-slate-600"><tr><th>Employee</th><th>Orders</th><th>Total</th></tr></thead>
      <tbody><?php foreach ($byEmployee as $r): ?>
        <tr class="border-t"><td><?= e($r['full_name']) ?></td><td><?= e($r['c']) ?></td><td><?= money($r['total']) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </div>
</div>