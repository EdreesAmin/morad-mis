<h2 class="text-xl md:text-2xl font-semibold mb-3">
  Order <?= e($order['order_number']) ?>
  <span class="text-xs bg-slate-100 px-2 py-1 rounded"><?= e($order['order_status']) ?></span>
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div class="bg-white rounded-xl shadow p-4">
    <h3 class="font-semibold mb-2">Customer</h3>
    <p><?= e($order['customer_name']) ?> — <?= e($order['customer_phone']) ?></p>
    <p class="text-sm text-slate-600 mt-1">
      <?= e($order['delivery_address']) ?><?= $order['district_name'] ? ', ' . e($order['district_name']) : '' ?><?= $order['province_name'] ? ', ' . e($order['province_name']) : '' ?>
    </p>
  </div>
  <div class="bg-white rounded-xl shadow p-4">
    <h3 class="font-semibold mb-2">Totals</h3>
    <p class="text-sm">Subtotal: <?= money($order['subtotal']) ?></p>
    <p class="text-sm">Discount: <?= money($order['discount_amount']) ?></p>
    <p class="text-sm">Delivery: <?= money($order['delivery_charge_customer']) ?></p>
    <p class="font-bold mt-1">Total: <?= money($order['total_amount']) ?></p>
  </div>
</div>

<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Items</h3>
  <div class="overflow-x-auto">
    <table class="w-full text-sm min-w-[400px]">
      <thead class="text-left text-slate-600"><tr><th>Product</th><th>Qty</th><th>Price</th><th>Line Total</th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr class="border-t">
          <td class="py-1"><?= e($it['product_name']) ?></td>
          <td><?= e($it['quantity']) ?></td>
          <td><?= money($it['unit_sale_price']) ?></td>
          <td><?= money($it['line_total']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (in_array(auth_role(), ['super_admin','admin','manager'], true)): ?>
<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Change Status</h3>
  <form method="post" action="<?= url('orders', ['action' => 'updateStatus']) ?>" class="flex flex-col sm:flex-row gap-2">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $order['id'] ?>">
    <select name="status" class="border rounded-lg p-2.5 flex-1">
      <?php foreach (['confirmed','preparing','dispatched','in_transit','delivered','completed','cancelled','return_requested','returned'] as $s): ?>
        <option value="<?= $s ?>"><?= ucwords(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
    <input name="note" placeholder="Note (optional)" class="border rounded-lg p-2.5 flex-1">
    <button class="bg-slate-800 text-white rounded-lg px-4 py-2.5">Update</button>
  </form>
</div>
<?php endif; ?>

<?php if ($shipment): ?>
<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Shipment — <?= e($shipment['company_name'] ?? 'N/A') ?>
    <span class="text-xs bg-slate-100 px-2 py-1 rounded"><?= e($shipment['shipment_status']) ?></span>
  </h3>
  <p class="text-sm">Customer Charge: <?= money($shipment['customer_charge']) ?> · Actual Expense: <?= money($shipment['actual_delivery_expense']) ?></p>
  <?php if (in_array(auth_role(), ['super_admin','admin','manager'], true)): ?>
  <form method="post" action="<?= url('shipments', ['action' => 'update']) ?>" class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2">
    <?= csrf_field() ?>
    <input type="hidden" name="shipment_id" value="<?= $shipment['id'] ?>">
    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
    <select name="new_status" class="border rounded-lg p-2.5">
      <?php foreach (['prepared_for_dispatch','sent_to_delivery_company','in_transit','delivered_to_customer','not_delivered','returned_to_store','delivery_report_pending'] as $s): ?>
        <option value="<?= $s ?>" <?= $shipment['shipment_status'] === $s ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="reported_result" class="border rounded-lg p-2.5">
      <option value="na">— No report —</option>
      <option value="delivered">Delivered / Submitted</option>
      <option value="not_delivered">Not Delivered</option>
    </select>
    <input name="report_reference" placeholder="Report reference" class="border rounded-lg p-2.5">
    <input type="datetime-local" name="report_datetime" class="border rounded-lg p-2.5">
    <input name="reason" placeholder="Reason" class="border rounded-lg p-2.5">
    <input name="next_action" placeholder="Next action" class="border rounded-lg p-2.5">
    <input name="notes" placeholder="Notes" class="md:col-span-2 border rounded-lg p-2.5">
    <button class="md:col-span-2 bg-slate-800 text-white rounded-lg px-4 py-2.5">Record Report</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="mt-4 bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold mb-2">Status History</h3>
  <ul class="text-sm space-y-1">
    <?php foreach ($history as $h): ?>
      <li class="border-b pb-1">
        <span class="text-xs text-slate-500"><?= e($h['created_at']) ?></span>
        — <?= e($h['previous_status'] ?? '—') ?> → <strong><?= e($h['new_status']) ?></strong>
        by <?= e($h['changed_by_name'] ?? 'system') ?>
        <?= $h['note'] ? ' · ' . e($h['note']) : '' ?>
      </li>
    <?php endforeach; ?>
  </ul>
</div>