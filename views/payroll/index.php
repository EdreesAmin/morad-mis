<h2 class="text-xl md:text-2xl font-semibold mb-4">Payroll</h2>
<form method="get" class="mb-4 flex flex-wrap gap-2">
  <input type="hidden" name="page" value="payroll">
  <input type="number" name="year" value="<?= $current['year'] ?>" class="border rounded-lg p-2.5 w-24">
  <input type="number" name="month" min="1" max="12" value="<?= $current['month'] ?>" class="border rounded-lg p-2.5 w-20">
  <button class="bg-slate-200 rounded-lg px-4">Load</button>
</form>

<?php if (in_array(auth_role(), ['super_admin','admin'], true)): ?>
<form method="post" action="<?= url('payroll', ['action' => 'generate']) ?>" class="mb-4">
  <?= csrf_field() ?>
  <input type="hidden" name="year" value="<?= $current['year'] ?>">
  <input type="hidden" name="month" value="<?= $current['month'] ?>">
  <button class="bg-slate-800 text-white rounded-lg px-4 py-2.5 text-sm">Generate Payroll for <?= $current['year'] ?>-<?= str_pad((string) $current['month'], 2, '0', STR_PAD_LEFT) ?></button>
</form>
<?php endif; ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm min-w-[640px]">
<thead class="bg-slate-50 text-left text-slate-600"><tr><th class="p-2">Employee</th><th>Base</th><th>Commission</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($records as $r): ?>
<tr class="border-t">
  <td class="p-2"><?= e($r['employee_name']) ?></td>
  <td><?= money($r['base_salary']) ?></td>
  <td><?= money($r['total_commission']) ?></td>
  <td><?= money($r['total_payable']) ?></td>
  <td><?= money($r['paid_amount']) ?></td>
  <td><?= money($r['balance']) ?></td>
  <td><?= e($r['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>