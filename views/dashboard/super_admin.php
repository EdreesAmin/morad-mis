<?php
$labels = [
    'total_orders'     => ['label' => 'Total Orders',     'icon' => '📦'],
    'today_orders'     => ['label' => 'Today',            'icon' => '📅'],
    'pending_orders'   => ['label' => 'Pending',          'icon' => '⏳'],
    'total_customers'  => ['label' => 'Customers',        'icon' => '👥'],
    'total_employees'  => ['label' => 'Employees',        'icon' => '🧑‍💼'],
    'active_campaigns' => ['label' => 'Campaigns',        'icon' => '📣'],
    'revenue_month'    => ['label' => 'Revenue (Month)',  'icon' => '💰'],
];
$s = $stats ?? [];
?>

<style>
/* Skeleton Animation Styles */
.skeleton {
    background: #e2e8f0;
    background-image: linear-gradient(90deg, #e2e8f0 0px, #f1f5f9 40px, #e2e8f0 80px);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite linear;
    border-radius: 8px;
}
html.dark .skeleton {
    background: #1e293b;
    background-image: linear-gradient(90deg, #1e293b 0px, #334155 40px, #1e293b 80px);
}
@keyframes shimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

/* Hide real content initially */
#real-content { opacity: 0; transition: opacity 0.3s ease-in-out; }
#real-content.loaded { opacity: 1; }
#skeleton-content { transition: opacity 0.3s ease-in-out; }
#skeleton-content.hidden {
    opacity: 0; pointer-events: none; position: absolute;
    top: 0; left: 0; width: 100%; height: 0; overflow: hidden;
}
</style>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ═══════════════ SKELETON LOADING ═══════════════ -->
<div id="skeleton-content" class="space-y-6">
    <div class="mb-6 space-y-2">
        <div class="skeleton h-8 w-48"></div>
        <div class="skeleton h-4 w-64"></div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
        <?php for ($i = 0; $i < 7; $i++): ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm">
                <div class="skeleton w-8 h-8 mb-2 rounded-full"></div>
                <div class="skeleton h-3 w-16 mb-1"></div>
                <div class="skeleton h-6 w-24"></div>
            </div>
        <?php endfor; ?>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="skeleton h-72 w-full rounded-2xl"></div>
        <div class="skeleton h-72 w-full rounded-2xl"></div>
    </div>
</div>

<!-- ═══════════════ REAL CONTENT ═══════════════ -->
<div id="real-content" class="space-y-6">
    
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Dashboard</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Welcome back, <?= e(auth()['full_name'] ?? 'there') ?> · <?= date('l, F j, Y') ?>
        </p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
        <?php foreach ($labels as $key => $meta):
            $val = $s[$key] ?? 0;
            $isMoney = $key === 'revenue_month';
            $display = $isMoney ? number_format((float) $val, 2) : number_format((int) $val);
        ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="text-xl mb-1"><?= $meta['icon'] ?></div>
                <div class="text-xs text-slate-500 dark:text-slate-400 font-medium"><?= e($meta['label']) ?></div>
                <div class="text-xl md:text-2xl font-bold tabular-nums mt-0.5"><?= e($display) ?></div>
                <?php if ($isMoney): ?>
                    <div class="text-[10px] text-slate-400 mt-0.5">AFN</div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ═══════════════ CHARTS ═══════════════ -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mt-6">
        <!-- Chart 1: Order Status -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-slate-800 dark:text-slate-200">Order Status Distribution</h2>
                <span class="text-xs text-slate-400">Real-time</span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Revenue Trend -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-slate-800 dark:text-slate-200">Revenue Trend</h2>
                <span class="text-xs text-slate-400">Last 6 Months</span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Low Stock Cart / Cards -->
    <?php if (!empty($lowStock)): ?>
        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <span class="text-red-500">⚠️</span> Low Stock Alerts
                </h2>
                <a href="<?= url('inventory') ?>" class="text-sm font-medium text-indigo-600 hover:underline">Go to Inventory →</a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($lowStock as $l): ?>
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-red-100 dark:border-red-900/50 shadow-sm overflow-hidden group hover:border-red-300 dark:hover:border-red-700 transition-colors">
                        <div class="flex">
                            <div class="w-2 bg-red-500"></div>
                            <div class="p-4 flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-sm text-slate-800 dark:text-slate-100 line-clamp-1"><?= e($l['name'] ?? '') ?></h3>
                                        <p class="text-[11px] font-mono text-slate-400 mt-0.5"><?= e($l['sku'] ?? '') ?></p>
                                    </div>
                                    <div class="bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg px-2 py-1 text-center">
                                        <div class="text-[10px] font-semibold uppercase leading-none mb-0.5">Qty</div>
                                        <div class="text-lg font-black leading-none"><?= e((int) ($l['quantity_on_hand'] ?? 0)) ?></div>
                                    </div>
                                </div>
                                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-xs">
                                    <span class="text-slate-500">Alert Level: <?= e((int) ($l['stock_alert_amount'] ?? 0)) ?></span>
                                    <span class="text-red-500 font-medium flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Low
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Skeleton Loader Logic
    setTimeout(() => {
        document.getElementById('skeleton-content').classList.add('hidden');
        document.getElementById('real-content').classList.add('loaded');
        
        // 2. Render Charts AFTER revealing content so they size correctly
        renderCharts();
    }, 800); 
    
    function renderCharts() {
        // Detect Dark Mode for Chart text colors
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        
        // ─── Chart 1: Order Status (Doughnut) ───
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        <?= (int) ($s['pending_orders'] ?? 0) ?>, 
                        <?= (int) ($s['total_orders'] ?? 0) - (int) ($s['pending_orders'] ?? 0) ?>, 
                        0 // You can add cancelled logic here if you have the variable
                    ],
                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor, padding: 20, font: { family: 'system-ui', size: 12 } }
                    }
                }
            }
        });

        // ─── Chart 2: Revenue (Line) ───
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        
        // Create gradient for line fill
        const gradient = ctxRevenue.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)'); // Indigo with opacity
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], // Ideally passed from backend
                datasets: [{
                    label: 'Revenue (AFN)',
                    data: [
                        0, 0, 0, 0, 0, <?= (float) ($s['revenue_month'] ?? 0) ?>
                    ],
                    borderColor: '#4f46e5',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: isDark ? '#1e293b' : '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4 // Makes the line smooth/curved
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: textColor }
                    },
                    y: {
                        grid: { color: gridColor, drawBorder: false },
                        ticks: { color: textColor, callback: function(value) { return value >= 1000 ? (value/1000)+'k' : value; } }
                    }
                }
            }
        });
    }
});
</script>
