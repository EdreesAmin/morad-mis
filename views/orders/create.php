<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Create Order</h1>
            <p class="text-xs text-slate-500 mt-0.5">Add a new customer order and process payment.</p>
        </div>
        <a href="<?= url('orders') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back to Orders</a>
    </div>

    <form method="POST" action="<?= url('orders', ['action' => 'store']) ?>" id="orderForm" class="space-y-5">
        <?= csrf_field() ?>

        <!-- Customer -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold text-lg mb-4">Customer Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Customer <span class="text-red-500">*</span></label>
                    <select name="customer_id" required class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                        <option value="">— Select Customer —</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= e($c['full_name']) ?> (<?= e($c['phone']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Internal Notes</label>
                    <input type="text" name="notes" placeholder="Optional order notes"
                           class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                </div>
            </div>
        </section>

        <!-- Products -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-lg">Order Items</h2>
                <button type="button" id="addItem" class="text-sm text-indigo-600 font-medium hover:underline">+ Add Product</button>
            </div>

            <div class="overflow-x-auto -mx-4 px-4 md:mx-0 md:px-0">
                <table class="w-full text-sm min-w-[600px]">
                    <thead class="text-xs uppercase text-slate-500 border-b dark:border-slate-800">
                        <tr>
                            <th class="text-left py-2 pr-2">Product</th>
                            <th class="text-center py-2 px-2 w-20">Qty</th>
                            <th class="text-right py-2 px-2 w-28">Unit Price</th>
                            <th class="text-right py-2 px-2 w-28">Discount</th>
                            <th class="text-right py-2 px-2 w-28">Total</th>
                            <th class="py-2 pl-2 w-8"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <!-- Rows will be injected by JS -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Delivery & Totals -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Delivery Details -->
                <div class="space-y-4">
                    <h2 class="font-semibold text-lg mb-2">Delivery Details</h2>
                    <div>
                        <label class="block text-sm font-medium mb-1">Delivery Company</label>
                        <select name="delivery_company_id" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                            <option value="">— None —</option>
                            <?php foreach ($companies as $co): ?>
                                <option value="<?= (int) $co['id'] ?>"><?= e($co['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Delivery Payer</label>
                        <select name="delivery_payer" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                            <option value="customer">Customer pays</option>
                            <option value="business">Business pays</option>
                            <option value="shared">Shared</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Customer Charge</label>
                            <input type="number" step="0.01" name="delivery_customer_charge" id="custCharge" value="0" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Actual Cost</label>
                            <input type="number" step="0.01" name="delivery_cost" value="0" class="w-full border rounded-xl p-2.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                        </div>
                    </div>
                </div>

                <!-- Totals -->
                <div class="space-y-4">
                    <h2 class="font-semibold text-lg mb-2">Order Summary</h2>
                    <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Subtotal</span>
                            <span id="sumSubtotal" class="font-medium">0.00 AFN</span>
                        </div>
                        <div class="flex justify-between text-sm items-center gap-2">
                            <span class="text-slate-500">Order Discount</span>
                            <input type="number" step="0.01" name="discount_amount" id="orderDiscount" value="0" class="w-24 border rounded-lg p-1.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Delivery</span>
                            <span id="sumDelivery" class="font-medium">0.00 AFN</span>
                        </div>
                        <div class="flex justify-between text-base font-bold border-t border-slate-200 dark:border-slate-700 pt-3 mt-1">
                            <span>Total</span>
                            <span id="sumTotal" class="text-indigo-600 dark:text-indigo-400">0.00 AFN</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="flex justify-end gap-3 pt-2">
            <a href="<?= url('orders') ?>" class="border rounded-xl px-5 py-2.5 text-sm hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-6 py-2.5 text-sm font-medium">Create Order</button>
        </div>
    </form>
</div>

<script>
(function () {
    // Inject products from PHP
    const PRODUCTS = <?= json_encode(array_map(fn($p) => [
        'id' => (int) $p['id'],
        'name' => $p['name'],
        'sku' => $p['sku'],
        'price' => (float) $p['sale_price']
    ], $products)) ?>;

    const itemsBody = document.getElementById('itemsBody');
    const sumSubtotal = document.getElementById('sumSubtotal');
    const sumDelivery = document.getElementById('sumDelivery');
    const sumTotal = document.getElementById('sumTotal');
    const custChargeInput = document.getElementById('custCharge');
    const orderDiscountInput = document.getElementById('orderDiscount');

    function recalc() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const disc = parseFloat(row.querySelector('.disc-input').value) || 0;
            const lineTotal = (qty * price) - disc;
            row.querySelector('.line-total').textContent = lineTotal.toFixed(2);
            subtotal += lineTotal;
        });

        const orderDisc = parseFloat(orderDiscountInput.value) || 0;
        const delivery = parseFloat(custChargeInput.value) || 0;
        const total = subtotal - orderDisc + delivery;

        sumSubtotal.textContent = subtotal.toFixed(2) + ' AFN';
        sumDelivery.textContent = delivery.toFixed(2) + ' AFN';
        sumTotal.textContent = total.toFixed(2) + ' AFN';
    }

    function addRow() {
        const tr = document.createElement('tr');
        tr.className = 'item-row border-b border-slate-100 dark:border-slate-800 last:border-0';
        tr.innerHTML = `
            <td class="py-2 pr-2">
                <select name="product_id[]" required class="w-full border rounded-lg p-2 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 product-select">
                    <option value="">— Select Product —</option>
                    ${PRODUCTS.map(p => `<option value="${p.id}" data-price="${p.price}">${p.name} (${p.sku})</option>`).join('')}
                </select>
            </td>
            <td class="py-2 px-2">
                <input type="number" name="quantity[]" min="1" value="1" required class="w-full border rounded-lg p-2 text-sm text-center qty-input bg-white dark:bg-slate-800 dark:border-slate-700">
            </td>
            <td class="py-2 px-2">
                <input type="number" name="unit_price[]" step="0.01" class="w-full border rounded-lg p-2 text-sm text-right price-input bg-white dark:bg-slate-800 dark:border-slate-700">
            </td>
            <td class="py-2 px-2">
                <input type="number" name="discount_amount[]" step="0.01" value="0" class="w-full border rounded-lg p-2 text-sm text-right disc-input bg-white dark:bg-slate-800 dark:border-slate-700">
            </td>
            <td class="py-2 px-2 text-right font-medium line-total">0.00</td>
            <td class="py-2 pl-2 text-center">
                <button type="button" class="text-red-500 hover:text-red-700 remove-row">✕</button>
            </td>
        `;
        
        // Auto-fill price on product select
        tr.querySelector('.product-select').addEventListener('change', function() {
            const price = this.options[this.selectedIndex].dataset.price || '';
            tr.querySelector('.price-input').value = price;
            recalc();
        });

        // Recalc on input
        tr.querySelectorAll('input').forEach(inp => inp.addEventListener('input', recalc));
        
        // Remove row
        tr.querySelector('.remove-row').addEventListener('click', function() {
            tr.remove();
            recalc();
        });

        itemsBody.appendChild(tr);
        recalc();
    }

    document.getElementById('addItem').addEventListener('click', addRow);
    orderDiscountInput.addEventListener('input', recalc);
    custChargeInput.addEventListener('input', recalc);

    // Add first row automatically
    addRow();
})();
</script>
