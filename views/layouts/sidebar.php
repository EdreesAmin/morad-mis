<?php
$role    = auth_role();
$user    = auth();
$current = $_GET['page'] ?? 'dashboard';

$navSections = [
    [
        ['dashboard', 'Dashboard', '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>', ['super_admin','admin','manager','employee']],
        ['orders', 'Orders', '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>', ['super_admin','admin','manager','employee']],
        ['products', 'Products', '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>', ['super_admin','admin','manager','employee']],
        ['customers', 'Customers', '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.4-1.9M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.9M7 20H2v-2a3 3 0 015.4-1.9M7 20v-2c0-.7.1-1.3.4-1.9m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>', ['super_admin','admin','manager','employee']],
        ['notifications', 'Notifications', '<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>', ['super_admin','admin','manager','employee']],
    ],
    [
        ['inventory', 'Inventory', '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>', ['super_admin','admin','manager']],
        ['delivery-companies', 'Deliveries', '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.6a1 1 0 01.7.3l3.4 3.4a1 1 0 01.3.7V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>', ['super_admin','admin','manager']],
        ['campaigns', 'Campaigns', '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5.9V19.2a1.8 1.8 0 01-3.4.6L5.5 13.7M18 13a3 3 0 100-6M5.4 13.7A4 4 0 017 6h1.8c4.1 0 7.6-1.2 9.2-3v14c-1.5-1.8-5.1-3-9.2-3H7a4 4 0 01-1.6-.3"/>', ['super_admin','admin','manager']],
    ],
    [
        ['expenses', 'Expenses', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1M12 8V7m0 1v8m0 0v1m0-1c-1.1 0-2.1-.4-2.6-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>', ['super_admin','admin','manager']],
        ['payroll', 'Payroll', '<path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>', ['super_admin','admin','manager']],
        ['reports', 'Reports', '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>', ['super_admin','admin','manager']],
    ],
    [
        ['employees', 'Employees', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.4a4 4 0 110 5.3M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.2M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>', ['super_admin','admin','manager']],
        ['users', 'Users', '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>', ['super_admin','admin']],
        ['settings', 'Settings', '<path stroke-linecap="round" stroke-linejoin="round" d="M10.3 4.3c.4-1.8 2.9-1.8 3.4 0a1.7 1.7 0 002.6 1.1c1.5-.9 3.3.8 2.4 2.4a1.7 1.7 0 001 2.6c1.8.4 1.8 2.9 0 3.4a1.7 1.7 0 00-1 2.6c.9 1.5-.8 3.3-2.4 2.4a1.7 1.7 0 00-2.6 1c-.4 1.8-2.9 1.8-3.4 0a1.7 1.7 0 00-2.6-1c-1.5.9-3.3-.8-2.4-2.4a1.7 1.7 0 00-1-2.6c-1.8-.4-1.8-2.9 0-3.4a1.7 1.7 0 001-2.6c-.9-1.5.8-3.3 2.4-2.4.9.6 2.2.1 2.6-1zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>', ['super_admin','admin','manager','employee']],
    ]
];
?>

<!-- Profile Header -->
<div class="px-5 pt-8 pb-6 text-center border-b border-slate-200/50 dark:border-slate-700/50">
    <div class="relative inline-block mb-3">
        <?php if (!empty($user['photo'])): ?>
            <img src="<?= APP_URL ?>/public/uploads/<?= e($user['photo']) ?>" alt="Profile" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white dark:border-slate-800 mx-auto">
        <?php else: ?>
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold shadow-md mx-auto">
                <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?>
            </div>
        <?php endif; ?>
        <!-- Small camera icon badge -->
        <div class="absolute bottom-0 right-0 bg-indigo-100 dark:bg-indigo-900 rounded-full p-1.5 border-2 border-white dark:border-slate-900 shadow-sm">
            <svg class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
    </div>
    
    <h2 class="font-bold text-lg text-slate-800 dark:text-slate-100 leading-tight">
        <?= e(explode(' ', $user['full_name'] ?? 'User')[0]) ?>
    </h2>
    
    <div class="mt-2 flex items-center justify-center gap-2">
        <a href="<?= url('settings', ['action' => 'profile']) ?>" class="text-xs text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 font-medium">
            View profile
        </a>
        <span class="bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">New</span>
    </div>
</div>

<!-- Navigation Menu -->
<div class="px-2 py-4 space-y-6">
    <?php foreach ($navSections as $sectionItems): ?>
        <?php 
        // Filter by role
        $visible = array_filter($sectionItems, fn($i) => in_array($role, $i[3], true));
        if (empty($visible)) continue;
        ?>
        <div class="space-y-1">
            <?php foreach ($visible as [$page, $title, $svgPath, $roles]): ?>
                <a href="<?= url($page) ?>" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-colors <?= $current === $page ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' ?>">
                    <svg class="w-5 h-5 flex-shrink-0 <?= $current === $page ? 'opacity-100' : 'opacity-70' ?>" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <?= $svgPath ?>
                    </svg>
                    <span class="flex-1 truncate"><?= e($title) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Logout Button -->
<div class="px-2 pb-6 mt-4">
    <a href="<?= url('logout') ?>" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors">
        <svg class="w-5 h-5 flex-shrink-0 opacity-70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        <span class="flex-1 truncate">Logout</span>
    </a>
</div>
