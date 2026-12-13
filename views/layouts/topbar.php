<?php 
use App\Models\Notification; 
$u = auth(); 
$unread = $u ? Notification::unreadCount((int) $u['id']) : 0; 
$userName = $u['username'] ?? 'User';
$userPhoto = $u['photo'] ?? null;
$userRole = $u['role_name'] ?? $u['role'] ?? '';
?>

<header class="sticky top-0 z-30 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
  <div class="flex items-center justify-between px-4 md:px-6 py-3">
    
    <!-- Left: Menu + App Name -->
    <div class="flex items-center gap-3">
      <button id="menuToggle" class="md:hidden p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" aria-label="Menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
      <h1 class="font-bold text-base md:text-lg text-slate-800 dark:text-white tracking-tight"><?= e(APP_NAME) ?></h1>
    </div>

    <!-- Right: Theme Toggle, Notifications, Avatar -->
    <div class="flex items-center gap-1 md:gap-3">
      
      <!-- Light/Dark Mode Toggle -->
      <button id="themeToggle" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-600 dark:text-slate-300" aria-label="Toggle Theme">
        <!-- Sun icon (shown in dark mode) -->
        <svg id="iconSun" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <!-- Moon icon (shown in light mode) -->
        <svg id="iconMoon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
      </button>

      <!-- Notification Bell -->
      <a href="<?= url('notifications') ?>" class="relative p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
        <svg class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <?php if ($unread > 0): ?>
          <span class="absolute top-1 right-1 min-w-[16px] h-4 flex items-center justify-center bg-red-500 text-white text-[9px] font-bold rounded-full px-1 border-2 border-white dark:border-slate-900">
            <?= $unread > 9 ? '9+' : $unread ?>
          </span>
        <?php endif; ?>
      </a>

      <!-- User Avatar -->
      <a href="<?= url('settings', ['action' => 'profile']) ?>" class="flex items-center gap-2 pl-2 ml-1 border-l border-slate-200 dark:border-slate-700">
        <div class="hidden md:block text-right">
          <div class="text-sm font-semibold text-slate-800 dark:text-white leading-tight"><?= e($userName) ?></div>
          <div class="text-[10px] font-medium text-slate-500 uppercase tracking-wider"><?= e($userRole) ?></div>
        </div>
        <div class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-sm overflow-hidden">
          <?php if ($userPhoto): ?>
            <img src="<?= APP_URL ?>/public/uploads/<?= e($userPhoto) ?>" class="w-full h-full object-cover" alt="<?= e($userName) ?>">
          <?php else: ?>
            <?= strtoupper(substr($userName, 0, 1)) ?>
          <?php endif; ?>
        </div>
      </a>
    </div>
  </div>
</header>

<script>
    // Theme Toggle Logic
    document.addEventListener('DOMContentLoaded', () => {
        const themeToggle = document.getElementById('themeToggle');
        const iconSun = document.getElementById('iconSun');
        const iconMoon = document.getElementById('iconMoon');
        const html = document.documentElement;

        function updateThemeIcon() {
            if (html.classList.contains('dark')) {
                iconSun.classList.remove('hidden');
                iconMoon.classList.add('hidden');
            } else {
                iconSun.classList.add('hidden');
                iconMoon.classList.remove('hidden');
            }
        }

        updateThemeIcon();

        themeToggle.addEventListener('click', () => {
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateThemeIcon();
        });
    });
</script>
