<h2 class="text-xl md:text-2xl font-semibold mb-4">Manager Dashboard</h2>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
  <?php foreach ($stats as $k => $v): ?>
    <div class="bg-white rounded-xl shadow p-4">
      <div class="text-sm text-slate-500"><?= e(ucwords(str_replace('_',' ',$k))) ?></div>
      <div class="text-2xl font-bold"><?= e(number_format((float) $v, 2)) ?></div>
    </div>
  <?php endforeach; ?>
</div>
<?php require BASE_PATH . '/views/dashboard/_low_stock.php'; ?>