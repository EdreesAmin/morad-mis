<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 mb-4">
  <h2 class="text-xl md:text-2xl font-semibold">Users</h2>
  <a class="bg-slate-800 text-white rounded-lg px-4 py-2 text-sm text-center" href="<?= url('users', ['action' => 'create']) ?>">+ Add User</a>
</div>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm min-w-[640px]">
<thead class="bg-slate-50 text-left text-slate-600"><tr><th class="p-2">Username</th><th>Full Name</th><th>Role</th><th>Status</th><th>Last Login</th><th></th></tr></thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr class="border-t">
  <td class="p-2"><?= e($u['username']) ?></td>
  <td><?= e($u['full_name']) ?></td>
  <td><?= e($u['role_label']) ?></td>
  <td><?= e($u['status']) ?></td>
  <td><?= e($u['last_login_at'] ?? '—') ?></td>
  <td><a class="text-blue-600" href="<?= url('users', ['action' => 'edit', 'id' => $u['id']]) ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>