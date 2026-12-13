<?php
$user = auth();
$flashes = flash_all();
$currentPage = $_GET['page'] ?? 'dashboard';

$unread = 0;
try { $unread = $user ? \App\Models\Notification::unreadCount((int) $user['id']) : 0; }
catch (\Throwable $e) { $unread = 0; }

$avatarHtml = '<div class="topbar-avatar">' . strtoupper(substr($user['full_name'] ?? $user['username'] ?? 'U', 0, 1)) . '</div>';
if (!empty($user['photo'])) {
    $avatarHtml = '<img src="' . APP_URL . '/public/uploads/' . e($user['photo']) . '" alt="Profile" class="topbar-avatar" style="object-fit: cover;">';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e(APP_NAME) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
    :root {
        --drawer-width: 300px;
        --radius-drawer: 22px;
        --radius-card: 18px;
        --radius-pill: 999px;
        --radius-button: 14px;
        --easing: cubic-bezier(0.32, 0.72, 0, 1);
        --duration: 0.42s;
        --topbar-height: 60px;
        --topbar-margin: 12px;
        --bottomnav-height: 68px;
        --bg: #f4f6fb;
        --text: #0f172a;
        --text-muted: #64748b;
        --border: rgba(15, 23, 42, 0.08);
        --glass-bg: rgba(250, 250, 252, 0.95);
        --glass-border: rgba(255, 255, 255, 0.55);
        --overlay: rgba(20, 25, 40, 0.23);
        --accent: #4f46e5;
        --avatar-grad: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    }
    html.dark {
        --bg: #0a0e1a;
        --text: #f1f5f9;
        --text-muted: #94a3b8;
        --border: rgba(255, 255, 255, 0.06);
        --glass-bg: rgba(20, 27, 46, 0.98);
        --glass-border: rgba(255, 255, 255, 0.08);
        --overlay: rgba(0, 0, 0, 0.40);
    }
    *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    html, body { margin: 0; padding: 0; height: 100dvh; overflow: hidden; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--bg);
        color: var(--text);
        font-size: 15px;
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
    }
    button { font-family: inherit; cursor: pointer; border: none; background: none; color: inherit; padding: 0; }
    a { color: inherit; text-decoration: none; }

    .app-content { display: flex; flex-direction: column; height: 100dvh; transform: translateX(0); transition: transform var(--duration) var(--easing); }
    .app-content.is-open { transform: translateX(var(--drawer-width)); }

    .topbar-wrap { flex-shrink: 0; padding: var(--topbar-margin) var(--topbar-margin) 0; z-index: 40; display: flex; }
    .topbar { flex: 1; height: var(--topbar-height); display: flex; align-items: center; gap: 8px; padding: 0 8px 0 6px; background: var(--glass-bg); backdrop-filter: blur(24px) saturate(180%); border: 1px solid var(--glass-border); border-radius: var(--radius-pill); box-shadow: 0 4px 24px rgba(20, 30, 60, 0.08); }

    .hamburger, .icon-btn { width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: var(--radius-pill); }
    .hamburger svg, .icon-btn svg { width: 22px; height: 22px; stroke: var(--text); }

    .brand { display: flex; align-items: center; gap: 10px; padding: 0 4px; }
    .brand-logo { width: 34px; height: 34px; border-radius: var(--radius-pill); background: var(--avatar-grad); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 15px; }
    .brand-title { font-size: 14px; font-weight: 700; line-height: 1.1; }
    .topbar-spacer { flex: 1; }

    .badge { position: absolute; top: 6px; right: 6px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: var(--radius-pill); background: #ef4444; color: #fff; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; }

    .topbar-avatar { width: 36px; height: 36px; border-radius: var(--radius-pill); background: var(--avatar-grad); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; object-fit: cover; }

    .content-wrapper { flex: 1; overflow-y: auto; padding: 16px var(--topbar-margin) 16px; }
    .content { max-width: 1200px; margin: 0 auto; padding-bottom: 24px; }

    .flash { padding: 12px 16px; margin-bottom: 12px; border-radius: var(--radius-card); font-size: 14px; }
    .flash.error { background: #fef2f2; color: #991b1b; }
    .flash.success { background: #f0fdf4; color: #166534; }
    html.dark .flash.error { background: #450a0a; color: #fecaca; }
    html.dark .flash.success { background: #052e16; color: #bbf7d0; }

    .bottom-nav-wrapper { flex-shrink: 0; padding: 0 var(--topbar-margin) calc(var(--topbar-margin) + env(safe-area-inset-bottom)); display: flex; justify-content: center; }
    .bottom-nav { width: 100%; max-width: 500px; height: var(--bottomnav-height); background: var(--glass-bg); backdrop-filter: blur(24px) saturate(180%); border-radius: var(--radius-drawer); display: flex; align-items: center; justify-content: space-around; padding: 0 6px; box-shadow: 0 -4px 24px rgba(20, 30, 60, 0.08); border: 1px solid var(--glass-border); }

    .nav-item-b { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; padding: 6px 4px; border-radius: var(--radius-button); color: var(--text-muted); }
    .nav-item-b.active { color: var(--accent); }
    .nav-item-b svg { width: 22px; height: 22px; stroke: currentColor; }
    .nav-label { font-size: 10px; font-weight: 600; }

    @media (min-width: 768px) {
        .bottom-nav-wrapper { display: none; }
        .content-wrapper { padding-bottom: 32px; }
    }

    .drawer { position: fixed; top: 0; left: 0; bottom: 0; width: var(--drawer-width); z-index: 60; transform: translateX(calc(-100% - 20px)); transition: transform var(--duration) var(--easing); display: flex; flex-direction: column; background: var(--glass-bg); backdrop-filter: blur(28px) saturate(160%); border-right: 1px solid var(--border); overflow: hidden; }
    .drawer.is-open { transform: translateX(0); }
    .drawer-scroll { flex: 1; overflow-y: auto; }

    .overlay { position: fixed; inset: 0; z-index: 55; background: var(--overlay); backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: opacity var(--duration) var(--easing); }
    .overlay.is-open { opacity: 1; pointer-events: auto; }
    </style>
</head>

<body>

<div class="app-content" id="appContent">

    <div class="topbar-wrap">
        <div class="topbar">
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>

            <div class="brand">
                <div class="brand-logo">M</div>
                <div class="brand-title"><?= e(APP_NAME) ?></div>
            </div>

            <div class="topbar-spacer"></div>

            <a href="<?= url('notifications') ?>" class="icon-btn" style="position:relative">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
                </svg>
                <?php if ($unread): ?><span class="badge"><?= $unread > 9 ? '9+' : $unread ?></span><?php endif; ?>
            </a>

            <button id="themeToggle" class="icon-btn">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.4 15.4A9 9 0 018.6 3.6 9 9 0 0012 21a9 9 0 008.4-5.6z"/>
                </svg>
            </button>

            <a href="<?= url('settings', ['action' => 'profile']) ?>"><?= $avatarHtml ?></a>
        </div>
    </div>

    <div class="content-wrapper">
        <main class="content">
            <?php foreach ($flashes as $f): ?>
                <div class="flash <?= e($f['type'] ?? 'success') ?>"><?= e($f['msg'] ?? '') ?></div>
            <?php endforeach; ?>
            <?= $content ?? '' ?>
        </main>
    </div>

    <div class="bottom-nav-wrapper">
        <nav class="bottom-nav">
            <?php
            $bottomItems = [
                ['dashboard',     'Home',      'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['orders',        'Orders',    'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ['products',      'Products',  'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                ['notifications', 'Alerts',    'M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1'],
                ['settings',      'Profile',   'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ];
            foreach ($bottomItems as [$page, $label, $svg]):
                $active = $currentPage === $page;
            ?>
                <a href="<?= url($page) ?>" class="nav-item-b <?= $active ? 'active' : '' ?>">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= $svg ?>"/>
                    </svg>
                    <span class="nav-label"><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

</div>

<div class="overlay" id="overlay"></div>

<aside class="drawer" id="drawer">
    <div class="drawer-scroll">
        <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>
    </div>
</aside>

<script>
(function () {
    const appContent = document.getElementById('appContent');
    const drawer     = document.getElementById('drawer');
    const overlay    = document.getElementById('overlay');
    const hamburger  = document.getElementById('hamburger');
    const themeToggle= document.getElementById('themeToggle');
    let isOpen = false;

    function open()  { isOpen = true;  appContent.classList.add('is-open'); drawer.classList.add('is-open'); overlay.classList.add('is-open'); }
    function close() { isOpen = false; appContent.classList.remove('is-open'); drawer.classList.remove('is-open'); overlay.classList.remove('is-open'); }

    hamburger.addEventListener('click', () => isOpen ? close() : open());
    overlay.addEventListener('click', close);
    drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', close));

    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
})();
</script>
</body>
</html>
