<div class="max-w-3xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Notifications</h1>
            <p class="text-xs text-slate-500 mt-0.5">All your recent alerts.</p>
        </div>
        <form method="POST" action="<?= url('notifications', ['action' => 'markAll']) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Mark all as read</button>
        </form>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <p class="text-sm text-slate-500">No notifications yet.</p>
        </div>
    <?php else: ?>
        <div class="space-y-2">
            <?php foreach ($notifications as $n): ?>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 flex items-start gap-3 <?= $n['is_read'] ? 'opacity-60' : '' ?>">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start gap-2">
                            <div class="font-medium text-sm"><?= e($n['title']) ?></div>
                            <?php if (!$n['is_read']): ?>
                                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 px-1.5 py-0.5 rounded">NEW</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($n['message']): ?>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5"><?= e($n['message']) ?></p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-[10px] text-slate-500"><?= e($n['created_at']) ?></span>
                            <div class="flex gap-2">
                                <?php if ($n['link']): ?>
                                    <a href="<?= e($n['link']) ?>" class="text-xs text-indigo-600 hover:underline font-medium">View →</a>
                                <?php endif; ?>
                                <?php if (!$n['is_read']): ?>
                                    <form method="POST" action="<?= url('notifications', ['action' => 'markRead']) ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
                                        <button type="submit" class="text-xs text-slate-500 hover:text-slate-800">Mark read</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
