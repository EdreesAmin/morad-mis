<?php 
$currentPage = $_GET['page'] ?? 'dashboard';
$u = auth();
$userName = $u['username'] ?? 'User';
$userPhoto = $u['photo'] ?? null;

$unreadCount = 0;
if ($u) {
    $unreadCount = \App\Models\Notification::unreadCount((int) $u['id']);
}
?>

<!-- Floating Bottom Nav (z-30 so it sits BELOW the sidebar overlay at z-40) -->
<div class="fixed bottom-4 inset-x-0 z-30 md:hidden flex justify-center px-4 pb-[env(safe-area-inset-bottom)] pointer-events-none">
    <!-- Dynamic container: Light mode = white with border; Dark mode = dark slate -->
    <nav class="pointer-events-auto bg-white dark:bg-[#0f172a]/95 backdrop-blur-xl border border-slate-200 dark:border-slate-700/60 rounded-[2rem] shadow-xl dark:shadow-2xl flex items-center justify-between px-2 py-2 w-full max-w-[340px]">
        
        <!-- Orders -->
        <a href="<?= url('orders') ?>" class="relative flex flex-col items-center justify-center w-[72px] h-14 rounded-full transition-all duration-300 
            <?= $currentPage === 'orders' 
                ? 'bg-slate-100 text-blue-600 dark:bg-[#1e293b] dark:text-[#38bdf8]' 
                : 'text-slate-500 dark:text-slate-400' ?>">
            <div class="relative">
                <svg class="w-6 h-6 <?= $currentPage === 'orders' ? 'fill-transparent dark:fill-[#38bdf8]' : 'fill-transparent' ?>" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <?php if ($unreadCount > 0): ?>
                    <span class="absolute -top-1.5 -right-2.5 bg-blue-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white dark:border-[#0f172a] min-w-[18px] text-center">
                        <?= $unreadCount > 9 ? '9+' : $unreadCount ?>
                    </span>
                <?php endif; ?>
            </div>
            <span class="text-[10px] font-semibold mt-1">Orders</span>
        </a>

        <!-- Customers -->
        <a href="<?= url('customers') ?>" class="flex flex-col items-center justify-center w-[72px] h-14 rounded-full transition-all duration-300 
            <?= $currentPage === 'customers' 
                ? 'bg-slate-100 text-slate-900 dark:bg-[#1e293b] dark:text-white' 
                : 'text-slate-500 dark:text-slate-400' ?>">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="text-[10px] font-semibold mt-1">Customers</span>
        </a>

        <!-- Settings -->
        <a href="<?= url('settings') ?>" class="flex flex-col items-center justify-center w-[72px] h-14 rounded-full transition-all duration-300 
            <?= $currentPage === 'settings' 
                ? 'bg-slate-100 text-slate-900 dark:bg-[#1e293b] dark:text-white' 
                : 'text-slate-500 dark:text-slate-400' ?>">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="text-[10px] font-semibold mt-1">Settings</span>
        </a>

        <!-- Profile -->
        <a href="<?= url('settings', ['action' => 'profile']) ?>" class="flex flex-col items-center justify-center w-[72px] h-14 rounded-full transition-all duration-300 
            <?= $currentPage === 'profile' ? 'bg-slate-100 dark:bg-[#1e293b]' : '' ?>">
            <?php if ($userPhoto): ?>
                <img src="<?= APP_URL ?>/public/uploads/<?= e($userPhoto) ?>" class="w-7 h-7 rounded-full object-cover border-2 <?= $currentPage === 'profile' ? 'border-slate-400 dark:border-white' : 'border-transparent' ?>">
            <?php else: ?>
                <div class="w-7 h-7 rounded-full bg-red-500 flex items-center justify-center text-white text-[11px] font-bold border-2 <?= $currentPage === 'profile' ? 'border-slate-400 dark:border-white' : 'border-transparent' ?>">
                    <?= strtoupper(substr($userName, 0, 1)) ?>
                </div>
            <?php endif; ?>
            <span class="text-[10px] font-semibold mt-1 <?= $currentPage === 'profile' ? 'text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400' ?>">Profile</span>
        </a>
    </nav>
</div>
