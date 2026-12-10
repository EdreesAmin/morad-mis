<?php
use App\Models\Notification;

$user = auth();
$unread = $user ? Notification::unreadCount((int) $user['id']) : 0;
$flashes = flash_all();
$currentPage = $_GET['page'] ?? 'dashboard';

// Determine Avatar Image or Letter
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
    <meta name="theme-color" content="#f4f6fb" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0a0e1a" media="(prefers-color-scheme: dark)">
    <title><?= e(APP_NAME) ?></title>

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
    /* ═══════════════ DESIGN TOKENS ═══════════════ */
    :root {
        --drawer-width: 300px;
        --drawer-inset: 10px;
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
        --surface: #ffffff;
        --text: #0f172a;
        --text-muted: #64748b;
        --text-dim: #94a3b8;
        --border: rgba(15, 23, 42, 0.08);
        --border-strong: rgba(255, 255, 255, 0.55);

        --glass-bg: rgba(250, 250, 252, 0.78);
        --glass-border: rgba(255, 255, 255, 0.55);
        --glass-shadow: 0 12px 40px rgba(20, 30, 60, 0.14);
        --overlay: rgba(20, 25, 40, 0.23);

        --accent: #4f46e5;
        --accent-2: #6366f1;
        --accent-soft: rgba(79, 70, 229, 0.10);
        --avatar-grad: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        --avatar-glow: 0 6px 20px rgba(99, 102, 241, 0.45);
    }

    html.dark {
        --bg: #0a0e1a;
        --surface: #131a2e;
        --text: #f1f5f9;
        --text-muted: #94a3b8;
        --text-dim: #64748b;
        --border: rgba(255, 255, 255, 0.06);
        --border-strong: rgba(255, 255, 255, 0.10);
        --glass-bg: rgba(20, 27, 46, 0.72);
        --glass-border: rgba(255, 255, 255, 0.08);
        --glass-shadow: 0 12px 40px rgba(0, 0, 0, 0.55);
        --overlay: rgba(0, 0, 0, 0.40);
        --accent-soft: rgba(129, 140, 248, 0.12);
    }

    @media (max-width: 767px) {
        :root {
            --drawer-width: 280px;
            --topbar-margin: 10px;
        }
    }

    /* ═══════════════ RESET & APP LAYOUT ═══════════════ */
    *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    
    html, body { margin: 0; padding: 0; height: 100dvh; overflow: hidden; }
    
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--bg);
        color: var(--text);
        font-size: 15px;
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
        transition: background 0.3s ease, color 0.3s ease;
    }
    button { font-family: inherit; cursor: pointer; border: none; background: none; color: inherit; padding: 0; }
    a { color: inherit; text-decoration: none; }

    /* ═══════════════ APP CONTENT ═══════════════ */
    .app-content {
        display: flex;
        flex-direction: column;
        height: 100dvh;
        transform: translateX(0);
        transition: transform var(--duration) var(--easing);
        will-change: transform;
    }
    .app-content.is-open { transform: translateX(var(--drawer-width)); }

    /* ═══════════════ TOPBAR ═══════════════ */
    .topbar-wrap {
        flex-shrink: 0; 
        padding: var(--topbar-margin) var(--topbar-margin) 0;
        z-index: 40;
        display: flex;
        pointer-events: none;
    }
    .topbar {
        pointer-events: auto;
        flex: 1;
        height: var(--topbar-height);
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 8px 0 6px;
        background: var(--glass-bg);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-pill);
        box-shadow: 0 4px 24px rgba(20, 30, 60, 0.08);
    }
    html.dark .topbar { box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4); }

    .hamburger, .icon-btn {
        width: 44px; height: 44px;
        display: flex; align-items: center; justify-content: center;
        border-radius: var(--radius-pill);
        transition: transform 0.15s ease, background 0.15s ease;
        position: relative;
    }
    .icon-btn { width: 40px; height: 40px; }
    .hamburger:hover, .icon-btn:hover { background: rgba(15, 23, 42, 0.05); }
    html.dark .hamburger:hover, html.dark .icon-btn:hover { background: rgba(255, 255, 255, 0.06); }
    .hamburger:active, .icon-btn:active { transform: scale(0.94); }
    .hamburger svg, .icon-btn svg { width: 22px; height: 22px; stroke: var(--text); }
    .icon-btn svg { width: 20px; height: 20px; }

    .brand { display: flex; align-items: center; gap: 10px; padding: 0 4px; min-width: 0; }
    .brand-logo {
        width: 34px; height: 34px;
        border-radius: var(--radius-pill);
        background: var(--avatar-grad);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 15px;
        box-shadow: var(--avatar-glow);
        flex-shrink: 0;
    }
    .brand-text { min-width: 0; overflow: hidden; }
    .brand-title { font-size: 14px; font-weight: 700; line-height: 1.1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .brand-sub { font-size: 10px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .topbar-spacer { flex: 1; }

    .badge {
        position: absolute; top: 6px; right: 6px;
        min-width: 16px; height: 16px; padding: 0 4px;
        border-radius: var(--radius-pill);
        background: #ef4444; color: #fff;
        font-size: 10px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }

    .topbar-avatar {
        width: 36px; height: 36px;
        border-radius: var(--radius-pill);
        background: var(--avatar-grad);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 14px;
        box-shadow: var(--avatar-glow);
        margin-right: 2px;
        flex-shrink: 0;
    }

    /* ═══════════════ SCROLLABLE MAIN CONTENT ═══════════════ */
    .content-wrapper {
        flex: 1;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 16px var(--topbar-margin) 16px;
    }
    
    .content {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 24px;
    }

    .flash {
        padding: 12px 16px;
        margin-bottom: 12px;
        border-radius: var(--radius-card);
        font-size: 14px;
        border: 1px solid transparent;
    }
    .flash.error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
    .flash.success { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
    html.dark .flash.error { background: #450a0a; color: #fecaca; border-color: #7f1d1d; }
    html.dark .flash.success { background: #052e16; color: #bbf7d0; border-color: #14532d; }

    /* ═══════════════ SIMPLE BOTTOM NAV ═══════════════ */
    .bottom-nav-wrapper {
        flex-shrink: 0;
        padding: 0 var(--topbar-margin) calc(var(--topbar-margin) + env(safe-area-inset-bottom));
        position: relative;
        z-index: 45;
        display: flex;
        justify-content: center;
    }

    .bottom-nav {
        width: 100%;
        max-width: 500px;
        height: var(--bottomnav-height);
        background: var(--glass-bg);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border-radius: var(--radius-drawer);
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding: 0 6px;
        box-shadow: 0 -4px 24px rgba(20, 30, 60, 0.08), 0 4px 24px rgba(20, 30, 60, 0.08);
    }
    html.dark .bottom-nav {
        box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.4), 0 4px 24px rgba(0, 0, 0, 0.4);
    }

    .nav-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        padding: 6px 4px;
        border-radius: var(--radius-button);
        color: var(--text-muted);
        transition: color 0.15s ease, transform 0.1s ease;
        position: relative;
        min-width: 0;
    }
    .nav-item:active { transform: scale(0.95); }
    .nav-item.active { color: var(--accent); }
    .nav-item svg { width: 22px; height: 22px; stroke: currentColor; transition: transform 0.15s ease; }
    .nav-item.active svg { transform: translateY(-1px); }
    .nav-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.01em;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }
    .nav-item.active::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background: var(--accent);
        border-radius: 0 0 3px 3px;
    }
    .nav-item .bottom-badge {
        position: absolute;
        top: 2px;
        right: calc(50% - 16px);
        min-width: 15px;
        height: 15px;
        padding: 0 4px;
        border-radius: var(--radius-pill);
        background: #ef4444;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @media (min-width: 768px) {
        .bottom-nav-wrapper { display: none; }
        .content-wrapper { padding-bottom: 32px; }
    }

/* ═══════════════ DRAWER ═══════════════ */
.drawer {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: var(--drawer-width);
    z-index: 60;
    transform: translateX(calc(-100% - 20px));
    transition: transform var(--duration) var(--easing);
    will-change: transform;
    display: flex;
    flex-direction: column;
    background: var(--glass-bg); /* Full dark/light glass */
    backdrop-filter: blur(28px) saturate(160%);
    -webkit-backdrop-filter: blur(28px) saturate(160%);
    border-right: 1px solid var(--border-strong);
    box-shadow: var(--glass-shadow);
    overflow: hidden;
}
.drawer.is-open { transform: translateX(0); }

.drawer > * { min-height: 0; }
.drawer-scroll { flex: 1 1 auto; min-height: 0; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; }
.drawer-scroll::-webkit-scrollbar { width: 0; }

/* Hide the old greeting / new order button */
.drawer-head, .drawer-foot { display: none; }

    /* ═══════════════ DRAWER ═══════════════ */
    .drawer {
        position: fixed;
        top: var(--drawer-inset);
        left: var(--drawer-inset);
        bottom: var(--drawer-inset);
        width: var(--drawer-width);
        z-index: 60;
        transform: translateX(calc(-100% - 20px));
        transition: transform var(--duration) var(--easing);
        will-change: transform;
        display: flex;
        flex-direction: column;
        background: var(--glass-bg);
        backdrop-filter: blur(28px) saturate(160%);
        -webkit-backdrop-filter: blur(28px) saturate(160%);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-drawer);
        box-shadow: var(--glass-shadow);
        overflow: hidden;
    }
    .drawer.is-open { transform: translateX(0); }

    .drawer > * { min-height: 0; }
    .drawer-head { flex-shrink: 0; padding: 20px 18px 14px; border-bottom: 1px solid var(--border); }
    .drawer-scroll { flex: 1 1 auto; min-height: 0; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; padding: 8px 10px 12px; }
    .drawer-scroll::-webkit-scrollbar { width: 0; }
    .drawer-foot { flex-shrink: 0; padding: 14px; border-top: 1px solid var(--border); }
    .drawer-scroll > *:last-child { margin-bottom: 4px; }

    .drawer-greeting { font-size: 13px; font-weight: 600; color: var(--text); margin: 0 0 14px; }

    .new-action {
        width: 100%;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 12px 14px;
        background: var(--accent); color: #fff;
        border-radius: var(--radius-button);
        font-weight: 600; font-size: 14px;
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .new-action:hover { box-shadow: 0 8px 24px rgba(79, 70, 229, 0.45); }
    .new-action:active { transform: scale(0.98); }
    .new-action svg { width: 18px; height: 18px; stroke: #fff; flex-shrink: 0; }

    .section-label {
        padding: 12px 10px 6px;
        font-size: 11px; font-weight: 700; letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-dim);
    }

    .nav-item-drawer {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 12px;
        border-radius: var(--radius-button);
        font-size: 14px; font-weight: 500;
        color: var(--text);
        transition: background 0.15s ease, transform 0.1s ease;
        cursor: pointer;
    }
    .nav-item-drawer:hover { background: var(--accent-soft); }
    .nav-item-drawer:active { transform: scale(0.98); }
    .nav-item-drawer.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }
    .nav-item-drawer svg { width: 20px; height: 20px; stroke: currentColor; flex-shrink: 0; opacity: 0.75; }
    .nav-item-drawer.active svg { opacity: 1; }
    .nav-text { flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .user-row {
        display: flex; align-items: center; gap: 10px;
        padding: 8px;
        border-radius: var(--radius-button);
        transition: background 0.15s ease;
    }
    .user-row:hover { background: var(--accent-soft); }
    .user-avatar {
        width: 40px; height: 40px;
        border-radius: var(--radius-pill);
        background: var(--avatar-grad);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 15px;
        box-shadow: var(--avatar-glow);
        flex-shrink: 0;
        object-fit: cover;
    }
    .user-meta { min-width: 0; flex: 1; }
    .user-name { font-size: 13px; font-weight: 700; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .user-email { font-size: 11px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    /* ═══════════════ OVERLAY ═══════════════ */
    .overlay {
        position: fixed;
        inset: 0;
        z-index: 55;
        background: var(--overlay);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        opacity: 0;
        pointer-events: none;
        transition: opacity var(--duration) var(--easing);
    }
    .overlay.is-open { opacity: 1; pointer-events: auto; }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>
</head>

<body>

<!-- ═══════════════ APP CONTENT WRAPPER ═══════════════ -->
<div class="app-content" id="appContent">
    
    <!-- TOPBAR (Static) -->
    <div class="topbar-wrap">
        <div class="topbar">
            <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>

            <div class="brand">
                <div class="brand-logo">M</div>
                <div class="brand-text">
                    <div class="brand-title"><?= e(APP_NAME) ?></div>
                    <div class="brand-sub"><?= e(ucwords(str_replace('_', ' ', $user['role'] ?? ''))) ?></div>
                </div>
            </div>

            <div class="topbar-spacer"></div>

            <a href="<?= url('notifications') ?>" class="icon-btn" aria-label="Notifications">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
                </svg>
                <?php if ($unread): ?>
                    <span class="badge"><?= $unread > 9 ? '9+' : $unread ?></span>
                <?php endif; ?>
            </a>

            <button id="themeToggle" class="icon-btn" aria-label="Toggle theme">
                <svg class="theme-sun" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.4 6.4l-.7-.7M6.3 6.3l-.7-.7m12.7 0l-.7.7M6.3 17.7l-.7.7M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg class="theme-moon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M20.4 15.4A9 9 0 018.6 3.6 9 9 0 0012 21a9 9 0 008.4-5.6z"/>
                </svg>
            </button>

            <?= $avatarHtml ?>
        </div>
    </div>

    <!-- MAIN CONTENT (Scrollable area) -->
    <div class="content-wrapper" id="scrollableContent">
        <main class="content">
            <?php foreach ($flashes as $f): ?>
                <div class="flash <?= e($f['type'] ?? 'success') ?>"><?= e($f['msg'] ?? '') ?></div>
            <?php endforeach; ?>

            <?= $content ?>
        </main>
    </div>

    <!-- BOTTOM NAV (Simple, clean) -->
    <div class="bottom-nav-wrapper">
        <nav class="bottom-nav" role="navigation" aria-label="Main navigation">
            <?php
            $bottomItems = [
                ['dashboard',     'Home',      '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
                ['orders',        'Orders',    '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>'],
                ['products',      'Products',  '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
                ['notifications', 'Alerts',    '<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>'],
                ['settings',      'Profile',   '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
            ];
            foreach ($bottomItems as [$page, $label, $svg]):
                $active = $currentPage === $page;
            ?>
                <a href="<?= url($page) ?>" class="nav-item <?= $active ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24"><?= $svg ?></svg>
                    <span class="nav-label"><?= e($label) ?></span>
                    <?php if ($page === 'notifications' && $unread): ?>
                        <span class="bottom-badge"><?= $unread > 9 ? '9+' : $unread ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

</div>

<!-- ═══════════════ OVERLAY ═══════════════ -->
<div class="overlay" id="overlay"></div>

<!-- ═══════════════ DRAWER ═══════════════ -->
<aside class="drawer" id="drawer" role="navigation" aria-label="Main navigation">

    <div class="drawer-head">
        <p class="drawer-greeting">Hello, <?= e(explode(' ', $user['full_name'] ?? 'there')[0]) ?> 👋</p>

        <a href="<?= url('orders', ['action' => 'create']) ?>" class="new-action">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
            </svg>
            New Order
        </a>
    </div>

    <div class="drawer-scroll">
        <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>
    </div>

    <div class="drawer-foot">
        <a href="<?= url('settings', ['action' => 'profile']) ?>" class="user-row">
            <?php if (!empty($user['photo'])): ?>
                <img src="<?= APP_URL ?>/public/uploads/<?= e($user['photo']) ?>" class="user-avatar" alt="Profile">
            <?php else: ?>
                <div class="user-avatar"><?= strtoupper(substr($user['full_name'] ?? $user['username'] ?? 'U', 0, 1)) ?></div>
            <?php endif; ?>
            <div class="user-meta">
                <div class="user-name"><?= e($user['full_name'] ?? '') ?></div>
                <div class="user-email"><?= e($user['username'] ?? '') ?> · <?= e($user['role'] ?? '') ?></div>
            </div>
        </a>
    </div>
</aside>

<script>
(function () {
    'use strict';

    const appContent = document.getElementById('appContent');
    const drawer    = document.getElementById('drawer');
    const overlay   = document.getElementById('overlay');
    const hamburger = document.getElementById('hamburger');
    const themeToggle = document.getElementById('themeToggle');

    let isOpen = false;

    function openDrawer() {
        if (isOpen) return;
        isOpen = true;
        appContent.classList.add('is-open');
        drawer.classList.add('is-open');
        overlay.classList.add('is-open');
        hamburger.setAttribute('aria-expanded', 'true');
    }

    function closeDrawer() {
        if (!isOpen) return;
        isOpen = false;
        appContent.classList.remove('is-open');
        drawer.classList.remove('is-open');
        overlay.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
    }

    hamburger.addEventListener('click', () => isOpen ? closeDrawer() : openDrawer());
    overlay.addEventListener('click', closeDrawer);

    drawer.querySelectorAll('a.nav-item-drawer, a.new-action, a.user-row').forEach(a => {
        a.addEventListener('click', () => closeDrawer());
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) closeDrawer();
    });

    /* Swipe-to-close */
    let startX = 0, startY = 0, deltaX = 0, dragging = false;
    const THRESH = 80;
    const drawerW = () => getComputedStyle(document.documentElement).getPropertyValue('--drawer-width').trim();

    drawer.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        startY = e.touches[0].clientY;
        deltaX = 0;
        dragging = false;
    }, { passive: true });

    drawer.addEventListener('touchmove', (e) => {
        const dx = e.touches[0].clientX - startX;
        const dy = e.touches[0].clientY - startY;
        if (Math.abs(dx) > Math.abs(dy) && dx < 0) {
            dragging = true;
            deltaX = dx;
            drawer.style.transition = 'none';
            appContent.style.transition = 'none';
            drawer.style.transform = `translateX(${dx}px)`;
            appContent.style.transform = `translateX(calc(${drawerW()} + ${dx}px))`;
        }
    }, { passive: true });

    drawer.addEventListener('touchend', () => {
        if (!dragging) return;
        drawer.style.transition = '';
        appContent.style.transition = '';
        drawer.style.transform = '';
        appContent.style.transform = '';
        if (Math.abs(deltaX) > THRESH) closeDrawer();
        dragging = false;
        deltaX = 0;
    });

    /* Theme toggle */
    function applyThemeUI() {
        const isDark = document.documentElement.classList.contains('dark');
        themeToggle.querySelector('.theme-sun').style.display  = isDark ? '' : 'none';
        themeToggle.querySelector('.theme-moon').style.display = isDark ? 'none' : '';
    }
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        applyThemeUI();
    });
    applyThemeUI();
})();
</script>
</body>
</html>
