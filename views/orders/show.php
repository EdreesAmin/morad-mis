<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Order <?= e($order['order_number']) ?></h1>
            <p class="text-xs text-slate-500 mt-0.5">Placed on <?= e(substr($order['order_date'], 0, 10)) ?> at <?= e(substr($order['order_date'], 11, 5)) ?></p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('orders', ['action' => 'invoice', 'id' => $order['id']]) ?>" class="border rounded-xl px-4 py-2 text-sm hover:bg-slate-50 dark:hover:bg-slate-800" target="_blank">Print Invoice</a>
            <a href="<?= url('orders') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back to Orders</a>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 flex justify-between items-center">
        <div>
            <span class="text-sm text-slate-500">Current Status:</span>
            <span class="ml-2 px-3 py-1 rounded-full text-xs font-bold uppercase
                <?php 
                $st = $order['status'];
                if ($st === 'pending_review') echo 'bg-amber-100 text-amber-800';
                elseif ($st === 'confirmed') echo 'bg-blue-100 text-blue-800';
                elseif ($st === 'delivered' || $st === 'completed') echo 'bg-emerald-100 text-emerald-800';
                elseif ($st === 'cancelled' || $st === 'returned') echo 'bg-red-100 text-red-800';
                else echo 'bg-slate-100 text-slate-800';
                ?>">
                <?= e(str_replace('_', ' ', $st)) ?>
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Customer Info -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 md:col-span-1">
            <h2 class="font-semibold text-lg mb-4">Customer Details</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <div class="text-slate-500 text-xs mb-0.5">Name</div>
                    <div class="font-medium"><?= e($order['customer_name']) ?></div>
                </div>
                <div>
                    <div class="text-slate-500 text-xs mb-0.5">Phone</div>
                    <div class="font-medium"><?= e($order['customer_phone']) ?></div>
                </div>
                <?php if (!empty($order['customer_address'])): ?>
                <div>
                    <div class="text-slate-500 text-xs mb-0.5">Address</div>
                    <div class="font-medium"><?= e($order['customer_address']) ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['province_name'])): ?>
                <div>
                    <div class="text-slate-500 text-xs mb-0.5">Location</div>
                    <div class="font-medium"><?= e($order['district_name'] ?? '') ?>, <?= e($order['province_name']) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Items Info -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6 md:col-span-2">
            <h2 class="font-semibold text-lg mb-4">Order Items</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs uppercase text-slate-500 border-b dark:border-slate-800">
                        <tr>
                            <th class="text-left py-2">Product</th>
                            <th class="text-center py-2">Qty</th>
                            <th class="text-right py-2">Price</th>
                            <th class="text-right py-2">Discount</th>
                            <th class="text-right py-2">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr class="border-b border-slate-100 dark:border-slate-800/50 last:border-0">
                            <td class="py-3">
                                <div class="font-medium"><?= e($item['product_name']) ?></div>
                                <div class="text-xs text-slate-500"><?= e($item['sku']) ?></div>
                            </td>
                            <td class="py-3 text-center"><?= (float) $item['quantity'] ?></td>
                            <td class="py-3 text-right"><?= money($item['unit_price']) ?></td>
                            <td class="py-3 text-right"><?= money($item['discount_amount']) ?></td>
                            <td class="py-3 text-right font-medium"><?= money($item['line_total']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Totals Summary -->
            <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800 flex justify-end">
                <div class="w-full sm:w-64 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-500">
                        <span>Subtotal:</span>
                        <span><?= money($order['subtotal']) ?></span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Order Discount:</span>
                        <span>- <?= money($order['discount_amount']) ?></span>
                    </div>
                    <div class="flex justify-between font-bold text-base pt-2 border-t border-slate-200 dark:border-slate-700">
                        <span>Total:</span>
                        <span class="text-indigo-600 dark:text-indigo-400"><?= money($order['total_amount']) ?></span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Update Status Form -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold text-lg mb-4">Change Status</h2>
            <form method="POST" action="<?= url('orders', ['action' => 'updateStatus']) ?>" class="space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                <div>
                    <select name="status" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <?php foreach (['pending_review','confirmed','preparing','dispatched','delivered','completed','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <input type="text" name="note" placeholder="Optional note for change..." class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-4 py-2.5 text-sm font-medium">Update Status</button>
            </form>
        </section>

        <!-- Status History -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold text-lg mb-4">Status History</h2>
            <?php if (empty($history)): ?>
                <p class="text-sm text-slate-500">No history yet.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($history as $h): ?>
                        <div class="relative pl-4 border-l-2 border-indigo-200 dark:border-indigo-900">
                            <div class="absolute w-3 h-3 bg-indigo-500 rounded-full -left-[7px] top-1"></div>
                            <div class="text-sm font-medium"><?= e(str_replace('_', ' ', $h['new_status'])) ?></div>
                            <div class="text-xs text-slate-500 mb-1"><?= e($h['created_at']) ?> by <?= e($h['changed_by_name'] ?? 'System') ?></div>
                            <?php if (!empty($h['notes'])): ?>
                                <div class="text-xs bg-slate-50 dark:bg-slate-800 p-2 rounded-lg mt-1 text-slate-600 dark:text-slate-400"><?= e($h['notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
