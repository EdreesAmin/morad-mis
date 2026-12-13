<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-800 dark:text-white">Orders</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage all customer orders.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= url('orders', ['action' => 'create']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium shadow-sm transition-colors whitespace-nowrap flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Order
            </a>
        </div>
    </div>

    <!-- Orders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($orders as $o): ?>
            <?php 
                // Calculate time ago vs Date
                $orderTime = strtotime($o['order_date']);
                $diff = time() - $orderTime;
                if ($diff < 60) $timeAgo = 'Just now';
                elseif ($diff < 3600) $timeAgo = floor($diff / 60) . 'm ago';
                elseif ($diff < 86400) $timeAgo = floor($diff / 3600) . 'h ago';
                else $timeAgo = date('l', $orderTime); // Shows "Saturday", "Sunday" etc.

                // Status colors
                $st = $o['status'] ?? 'pending_review';
                $statusColors = [
                    'pending_review' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 border-amber-200',
                    'confirmed'      => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 border-blue-200',
                    'preparing'      => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400 border-indigo-200',
                    'dispatched'     => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400 border-purple-200',
                    'delivered'      => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400 border-emerald-200',
                    'completed'      => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400 border-emerald-200',
                    'cancelled'      => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border-red-200',
                ];
                $badgeClass = $statusColors[$st] ?? 'bg-slate-100 text-slate-800 border-slate-200';
            ?>
            
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col hover:shadow-md transition-shadow">
                
                <!-- Card Header -->
                <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-start">
                    <div>
                        <div class="font-bold text-sm text-slate-900 dark:text-white"><?= e($o['order_number']) ?></div>
                        <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-1 font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <?= $timeAgo ?>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border <?= $badgeClass ?>">
                        <?= e(str_replace('_', ' ', $st)) ?>
                    </span>
                </div>

                <!-- Customer Info -->
                <div class="p-4 bg-slate-50/50 dark:bg-slate-800/20 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0">
                            <?= strtoupper(substr($o['customer_name'], 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-slate-900 dark:text-white truncate"><?= e($o['customer_name']) ?></div>
                            <div class="text-xs text-slate-500 truncate flex items-center gap-1 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?php if (!empty($o['province_name'])): ?>
                                    <?= e($o['district_name'] ?? '') ?>, <?= e($o['province_name']) ?>
                                <?php else: ?>
                                    No location set
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Items List -->
                <div class="p-4 flex-1 space-y-3">
                    <?php 
                    $orderItems = \App\Models\Order::items($o['id']);
                    if (empty($orderItems)): 
                    ?>
                        <div class="text-xs text-slate-400 italic">No items found.</div>
                    <?php else: ?>
                        <?php foreach (array_slice($orderItems, 0, 3) as $item): ?>
                            <div class="flex items-center gap-3">
                                <!-- Circle Image -->
                                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <?php if (!empty($item['image_path'])): ?>
                                        <img src="<?= APP_URL ?>/public/uploads/<?= e($item['image_path']) ?>" class="w-full h-full object-cover" alt="<?= e($item['product_name']) ?>">
                                    <?php else: ?>
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-xs font-medium text-slate-900 dark:text-white truncate"><?= e($item['product_name']) ?></div>
                                    <div class="text-[10px] text-slate-500">Qty: <?= (float) $item['quantity'] ?> × <?= money($item['unit_price']) ?></div>
                                </div>
                                <div class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    <?= money($item['line_total']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if (count($orderItems) > 3): ?>
                            <div class="text-xs text-slate-500 font-medium pt-1">
                                + <?= count($orderItems) - 3 ?> more items
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Footer: Total & Actions -->
                <div class="p-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 rounded-b-2xl flex justify-between items-center">
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Total</div>
                        <div class="text-sm font-bold text-indigo-600 dark:text-indigo-400"><?= money($o['total_amount']) ?></div>
                    </div>
                    <a href="<?= url('orders', ['action' => 'show', 'id' => $o['id']]) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-white bg-slate-800 hover:bg-slate-900 px-4 py-2 rounded-xl transition-colors shadow-sm">
                        View
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="text-base font-medium text-slate-900 dark:text-white">No orders yet</h3>
            <p class="text-sm text-slate-500 mt-1 mb-4">Get started by creating a new order.</p>
            <a href="<?= url('orders', ['action' => 'create']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium inline-block">+ New Order</a>
        </div>
    <?php endif; ?>
</div>
