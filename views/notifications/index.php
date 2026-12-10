<div class="flex justify-between items-center mb-4">
  <h2 class="text-xl md:text-2xl font-semibold">Notifications</h2>
  <form method="post" action="<?= url('notifications', ['action' => 'markAllRead']) ?>">
    <?= csrf_field() ?>
    <button class="bg-slate-200 rounded-lg px-3 py-2 text-sm">Mark all read</button>
  </form>
</div>
<div class="bg-white rounded-xl shadow divide-y">
<?php if (empty($items)): ?>
  <div class="p-4 text-sm text-slate-500">No notifications.</div>
<?php else: foreach ($items as $n): ?>
  <div class="p-3 flex justify-between items-start gap-2 <?= $n['is_read'] ? '' : 'bg-blue-50' ?>">
    <div>
      <div class="font-medium text-sm"><?= e($n['title']) ?></div>
      <div class="text-xs text-slate-500"><?= e($n['message'] ?? '') ?></div>
      <div class="text-xs text-slate-400"><?= e($n['created_at']) ?></div>
    </div>
    <?php if (!$n['is_read']): ?>
    <form method="post" action="<?= url('notifications', ['action' => 'markRead']) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $n['id'] ?>">
      <button class="text-xs text-blue-600">Mark read</button>
    </form>
    <?php endif; ?>
  </div>
<?php endforeach; endif; ?>
</div>