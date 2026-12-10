<?php $isEdit = $user !== null; ?>
<h2 class="text-xl md:text-2xl font-semibold mb-4"><?= $isEdit ? 'Edit' : 'New' ?> User</h2>
<?php if ($errors): ?><div class="mb-3 rounded bg-red-100 text-red-800 p-2 text-sm"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" action="<?= url('users', ['action' => $isEdit ? 'update' : 'store']) ?>" class="bg-white rounded-xl shadow p-4 space-y-3">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $user['id'] ?>"><?php endif; ?>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div><label class="block text-sm mb-1">Username *</label><input name="username" required value="<?= e($isEdit ? $user['username'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Password <?= $isEdit ? '(leave blank to keep)' : '*' ?></label><input type="password" name="password" <?= $isEdit ? '' : 'required' ?> class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Full Name *</label><input name="full_name" required value="<?= e($isEdit ? $user['full_name'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Email</label><input name="email" value="<?= e($isEdit ? $user['email'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div><label class="block text-sm mb-1">Phone</label><input name="phone" value="<?= e($isEdit ? $user['phone'] : '') ?>" class="w-full border rounded-lg p-2.5"></div>
    <div>
      <label class="block text-sm mb-1">Role *</label>
      <select name="role_id" required class="w-full border rounded-lg p-2.5">
        <?php foreach ($roles as $r): ?>
          <option value="<?= $r['id'] ?>" <?= $isEdit && (int) $user['role_id'] === (int) $r['id'] ? 'selected' : '' ?>><?= e($r['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm mb-1">Link to Employee</label>
      <select name="employee_id" class="w-full border rounded-lg p-2.5">
        <option value="">—</option>
        <?php foreach ($employees as $e): ?>
          <option value="<?= $e['id'] ?>" <?= $isEdit && (int) $user['employee_id'] === (int) $e['id'] ? 'selected' : '' ?>><?= e($e['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm mb-1">Status</label>
      <select name="status" class="w-full border rounded-lg p-2.5">
        <?php foreach (['active','inactive','suspended'] as $s): ?>
          <option value="<?= $s ?>" <?= $isEdit && $user['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <button class="bg-slate-800 text-white rounded-lg px-5 py-2.5"><?= $isEdit ? 'Update' : 'Create' ?></button>
</form>