<?php
$currentUser = \App\Core\Auth::user();
$currentRole = \App\Core\Auth::roleSlug() ?? 'employee';
$currentPage = $_GET['page'] ?? 'dashboard';
$baseUrl     = 'index.php?page=';

$avatarChar = strtoupper(substr($currentUser['full_name'] ?? 'U', 0, 1));
$avatarImg  = !empty($currentUser['photo']) ? APP_URL . '/public/uploads/' . $currentUser['photo'] : null;
$userName   = explode(' ', $currentUser['full_name'] ?? 'User')[0];
?>

<div class="px-5 pt-8 pb-6 text-center border-b border-slate-200/50 dark:border-slate-700/50">
    <div class="relative inline-block mb-3">
        <?php if ($avatarImg): ?>
            <img src="<?= htmlspecialchars($avatarImg) ?>" alt="Profile" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white dark:border-slate-800 mx-auto">
        <?php else: ?>
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold shadow-md mx-auto">
                <?= $avatarChar ?>
            </div>
        <?php endif; ?>
    </div>
    
    <h2 class="font-bold text-lg text-slate-800 dark:text-slate-100 leading-tight">
        <?= htmlspecialchars($userName) ?>
    </h2>
    
    <div class="mt-2 flex items-center justify-center gap-2">
        <a href="<?= $baseUrl ?>settings&action=profile" class="text-xs text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 font-medium">
            View profile
        </a>
    </div>
</div>

<div class="px-2 py-4 space-y-1">

    <?php 
    $menuItems = [
        ['dashboard', 'Dashboard', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['orders', 'Orders', 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
        ['products', 'Products', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['customers', 'Customers', 'M17 20h5v-2a3 3 0 00-5.4-1.9M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.9M7 20H2v-2a3 3 0 015.4-1.9M7 20v-2c0-.7.1-1.3.4-1.9m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['inventory', 'Inventory', 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2'],
        ['delivery-companies', 'Deliveries', 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.6a1 1 0 01.7.3l3.4 3.4a1 1 0 01.3.7V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
        ['campaigns', 'Campaigns', 'M11 5.9V19.2a1.8 1.8 0 01-3.4.6L5.5 13.7M18 13a3 3 0 100-6M5.4 13.7A4 4 0 017 6h1.8c4.1 0 7.6-1.2 9.2-3v14c-1.5-1.8-5.1-3-9.2-3H7a4 4 0 01-1.6-.3'],
        ['expenses', 'Expenses', 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1M12 8V7m0 1v8m0 0v1m0-1c-1.1 0-2.1-.4-2.6-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['payroll', 'Payroll', 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
        ['reports', 'Reports', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['employees', 'Employees', 'M12 4.4a4 4 0 110 5.3M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.2M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['users', 'Users', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['settings', 'Settings', 'M10.3 4.3c.4-1.8 2.9-1.8 3.4 0a1.7 1.7 0 002.6 1.1c1.5-.9 3.3.8 2.4 2.4a1.7 1.7 0 001 2.6c1.8.4 1.8 2.9 0 3.4a1.7 1.7 0 00-1 2.6c.9 1.5-.8 3.3-2.4 2.4a1.7 1.7 0 00-2.6 1c-.4 1.8-2.9 1.8-3.4 0a1.7 1.7 0 00-2.6-1c-1.5.9-3.3-.8-2.4-2.4a1.7 1.7 0 00-1-2.6c-1.8-.4-1.8-2.9 0-3.4a1.7 1.7 0 001-2.6c-.9-1.5.8-3.3 2.4-2.4.9.6 2.2.1 2.6-1zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
    ];

    if (in_array($currentRole, ['super_admin', 'admin'])) {
        $visiblePages = ['dashboard', 'orders', 'products', 'customers', 'inventory', 'delivery-companies', 'campaigns', 'expenses', 'payroll', 'reports', 'employees', 'users', 'settings'];
    } elseif ($currentRole === 'manager') {
        $visiblePages = ['dashboard', 'orders', 'products', 'customers', 'inventory', 'delivery-companies', 'campaigns', 'expenses', 'payroll', 'reports', 'employees'];
    } else {
        $visiblePages = ['dashboard', 'orders', 'products', 'customers'];
    }

    foreach ($menuItems as $item) {
        $page = $item[0];
        $label = $item[1];
        $icon = $item[2];
        if (!in_array($page, $visiblePages)) continue;
        $isActive = ($currentPage === $page);
        ?>
        <a href="<?= $baseUrl . $page ?>" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-colors <?= $isActive ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' ?>">
            <svg class="w-5 h-5 flex-shrink-0 <?= $isActive ? 'opacity-100' : 'opacity-70' ?>" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= $icon ?>"/>
            </svg>
            <span class="flex-1 truncate"><?= htmlspecialchars($label) ?></span>
        </a>
        <?php
    }
    ?>

</div>

<div class="px-2 pb-6 mt-4 border-t border-slate-200/50 dark:border-slate-700/50 pt-4">
    <a href="index.php?page=logout" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors">
        <svg class="w-5 h-5 flex-shrink-0 opacity-70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        <span class="flex-1 truncate">Logout</span>
    </a>
</div>
