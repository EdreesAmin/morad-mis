<?php use App\Models\Notification; $u = auth(); $unread = $u ? Notification::unreadCount((int) $u['id']) : 0; ?>
<header class="sticky top-0 z-20 bg-white shadow">
  <div class="flex items-center justify-between px-3 md:px-6 py-3">
    <div class="flex items-center gap-2">
      <button id="menuToggle" class="md:hidden p-2 rounded hover:bg-slate-100" aria-label="Menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
      <h1 class="font-semibold text-base md:text-lg"><?= e(APP_NAME) ?></h1>
    </div>
    <div class="flex items-center gap-2 md:gap-4">
      <a href="<?= url('notifications') ?>" class="relative p-2 rounded hover:bg-slate-100">
        🔔<?php if ($unread): ?><span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] rounded-full px-1.5 min-w-[16px] text-center"><?= $unread ?></span><?php endif; ?>
      </a>
      <span class="hidden md:inline text-sm"><?= e($u['full_name'] ?? '') ?> <span class="text-xs text-slate-500">(<?= e($u['role'] ?? '') ?>)</span></span>
      <a class="text-sm text-red-600 hover:underline" href="<?= url('logout') ?>">Logout</a>
    </div>
  </div>
</header>