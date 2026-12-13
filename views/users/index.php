<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-800 dark:text-white">Users & Roles</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage system access and permissions.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= url('users', ['action' => 'create']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium shadow-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New User
            </a>
        </div>
    </div>

    <!-- Desktop Table (Hidden on Mobile) -->
    <div class="hidden md:block bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700 text-xs uppercase text-slate-500 font-semibold">
                <tr>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Last Login</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php foreach ($users as $u): ?>
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <!-- User Photo / Initial -->
                                <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300 font-bold flex-shrink-0 overflow-hidden border border-slate-300 dark:border-slate-600">
                                    <?php if (!empty($u['photo'])): ?>
                                        <img src="<?= APP_URL ?>/public/uploads/<?= e($u['photo']) ?>" class="w-full h-full object-cover" alt="<?= e($u['username']) ?>">
                                    <?php else: ?>
                                        <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="font-medium text-slate-900 dark:text-white"><?= e($u['username']) ?></div>
                                    <div class="text-xs text-slate-500"><?= e($u['email'] ?? 'No email') ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800">
                                <?= e($u['role_name'] ?? 'No Role') ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($u['status'] === 'active'): ?>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> <?= ucfirst($u['status']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-xs">
                            <?= $u['last_login_at'] ? date('M d, Y H:i', strtotime($u['last_login_at'])) : 'Never' ?>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="<?= url('users', ['action' => 'edit', 'id' => $u['id']]) ?>" class="text-xs font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
                            
                            <?php if ($u['id'] !== auth_id()): ?>
                            <form method="POST" action="<?= url('users', ['action' => 'delete']) ?>" class="inline" onsubmit="return confirm('Delete this user?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition-colors">Delete</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile List (Hidden on Desktop) -->
    <div class="md:hidden space-y-3">
        <?php foreach ($users as $u): ?>
            <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 p-4">
                <div class="flex items-center gap-3 mb-3">
                    <!-- User Photo / Initial -->
                    <div class="w-12 h-12 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300 font-bold text-lg flex-shrink-0 overflow-hidden border border-slate-300 dark:border-slate-600">
                        <?php if (!empty($u['photo'])): ?>
                            <img src="<?= APP_URL ?>/public/uploads/<?= e($u['photo']) ?>" class="w-full h-full object-cover" alt="<?= e($u['username']) ?>">
                        <?php else: ?>
                            <?= strtoupper(substr($u['username'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-slate-900 dark:text-white truncate"><?= e($u['username']) ?></div>
                        <div class="text-xs text-slate-500 truncate"><?= e($u['email'] ?? 'No email') ?></div>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800">
                        <?= e($u['role_name'] ?? 'No Role') ?>
                    </span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <?php if ($u['status'] === 'active'): ?>
                            <span class="inline-flex items-center gap-1 text-[10px] font-medium text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 text-[10px] font-medium text-slate-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> <?= ucfirst($u['status']) ?>
                            </span>
                        <?php endif; ?>
                        <span class="text-[10px] text-slate-400">•</span>
                        <span class="text-[10px] text-slate-500"><?= $u['last_login_at'] ? date('M d, H:i', strtotime($u['last_login_at'])) : 'Never' ?></span>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?= url('users', ['action' => 'edit', 'id' => $u['id']]) ?>" class="text-[10px] font-medium text-slate-600 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-md">Edit</a>
                        <?php if ($u['id'] !== auth_id()): ?>
                        <form method="POST" action="<?= url('users', ['action' => 'delete']) ?>" class="inline" onsubmit="return confirm('Delete this user?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="text-[10px] font-medium text-red-600 bg-red-50 dark:bg-red-900/20 px-2.5 py-1 rounded-md">Delete</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
