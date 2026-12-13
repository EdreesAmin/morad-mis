<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= e($order['order_number']) ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/app.css">
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .shadow-sm, .shadow { box-shadow: none !important; border: 1px solid #e2e8f0; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body class="bg-slate-100 p-4 md:p-8 font-sans">

    <!-- Print Controls (Hidden when printing) -->
    <div class="max-w-3xl mx-auto mb-4 flex justify-between items-center no-print">
        <a href="<?= url('orders', ['action' => 'show', 'id' => $order['id']]) ?>" class="text-sm text-slate-600 hover:text-slate-900">← Back to Order</a>
        <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white rounded-lg px-4 py-2 text-sm font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print / Save PDF
        </button>
    </div>

    <!-- Invoice Paper -->
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-slate-200 p-8 md:p-12 text-slate-800">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-6 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-xl">M</div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Morad MIS</h1>
                </div>
                <p class="text-sm text-slate-500">Kabul, Afghanistan</p>
                <p class="text-sm text-slate-500">+93 700 000 000</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-slate-400 uppercase tracking-widest mb-1">Invoice</h2>
                <p class="text-sm font-medium"># <?= e($order['order_number']) ?></p>
                <p class="text-sm text-slate-500 mt-1">Date: <?= e(substr($order['order_date'], 0, 10)) ?></p>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="mb-8">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Billed To</h3>
            <div class="font-medium text-lg"><?= e($order['customer_name']) ?></div>
            <div class="text-sm text-slate-600"><?= e($order['customer_phone']) ?></div>
            <?php if (!empty($order['customer_address'])): ?>
                <div class="text-sm text-slate-600 max-w-xs mt-1"><?= e($order['customer_address']) ?></div>
            <?php endif; ?>
            <?php if (!empty($order['province_name'])): ?>
                <div class="text-sm text-slate-600"><?= e($order['district_name'] ?? '') ?>, <?= e($order['province_name']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Items Table -->
        <table class="w-full text-sm mb-8">
            <thead>
                <tr class="border-b border-slate-200 text-left text-slate-500">
                    <th class="pb-2 font-medium">Item</th>
                    <th class="pb-2 font-medium text-center">Qty</th>
                    <th class="pb-2 font-medium text-right">Price</th>
                    <th class="pb-2 font-medium text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="py-3">
                        <div class="font-medium text-slate-900"><?= e($item['product_name']) ?></div>
                        <div class="text-xs text-slate-500"><?= e($item['sku']) ?></div>
                    </td>
                    <td class="py-3 text-center"><?= (float) $item['quantity'] ?></td>
                    <td class="py-3 text-right"><?= money($item['unit_price']) ?></td>
                    <td class="py-3 text-right font-medium"><?= money($item['line_total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="flex justify-end">
            <div class="w-full sm:w-64 space-y-2 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Subtotal</span>
                    <span><?= money($order['subtotal']) ?></span>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                <div class="flex justify-between text-slate-500">
                    <span>Discount</span>
                    <span>- <?= money($order['discount_amount']) ?></span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between font-bold text-lg pt-3 border-t border-slate-200 text-slate-900">
                    <span>Total</span>
                    <span><?= money($order['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-6 border-t border-slate-200 text-center text-xs text-slate-400">
            <p>Thank you for your business!</p>
            <p class="mt-1">Generated by Morad MIS on <?= date('Y-m-d H:i') ?></p>
        </div>

    </div>
</body>
</html>
