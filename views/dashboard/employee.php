<?php $stats = $stats ?? []; ?>
<div class="space-y-4 md:space-y-6">
    <h1 class="text-xl md:text-2xl font-bold">My Dashboard</h1>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <div class="text-sm text-slate-500">My Orders</div>
            <div class="text-2xl font-bold tabular-nums"><?= e((int) ($stats['my_orders'] ?? 0)) ?></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <div class="text-sm text-slate-500">Completed</div>
            <div class="text-2xl font-bold tabular-nums text-green-600"><?= e((int) ($stats['my_completed'] ?? 0)) ?></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <div class="text-sm text-slate-500">My Commission</div>
            <div class="text-2xl font-bold tabular-nums"><?= number_format((float) ($stats['my_commission'] ?? 0), 2) ?> <span class="text-sm font-normal text-slate-400">AFN</span></div>
        </div>
    </div>
    <?php require BASE_PATH . '/views/dashboard/_low_stock.php'; ?>
</div>  