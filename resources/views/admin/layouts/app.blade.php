<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Mitra Reka')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* --- CSS Variables for Theme --- */
        :root {
            --bg-body: #f4f7fb;
            --bg-card: #ffffff;
            --bg-sidebar: #07113d;
            --text-primary: #111827;
            --text-secondary: #4b5565;
            --text-muted: #8a99b0;
            --border-color: rgba(0,0,0,0.06);
            --shadow-color: rgba(7,17,61,0.06);
            --hover-bg: rgba(0,0,0,0.02);
            --input-bg: #f1f4f9;
            --sidebar-text: rgba(255,255,255,0.7);
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: rgba(255,255,255,0.12);
            --sidebar-border: rgba(255,255,255,0.08);
            --topbar-bg: rgba(255,255,255,0.80);
            --badge-new-bg: #1599d3;
            --badge-new-text: #07113d;
            --accent: #1599d3;
            --accent-dark: #0f7fb3;
        }
        .dark {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: rgba(255,255,255,0.06);
            --shadow-color: rgba(0,0,0,0.3);
            --hover-bg: rgba(255,255,255,0.03);
            --input-bg: #1e293b;
            --topbar-bg: rgba(15,23,42,0.85);
            --badge-new-bg: #1599d3;
            --badge-new-text: #ffffff;
        }

        /* --- Base --- */
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif !important; 
            background: var(--bg-body);
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.3s ease;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* --- Sidebar --- */
        .sidebar {
            background: var(--bg-sidebar);
            color: #fff;
            width: 280px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--sidebar-border);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow-y: auto;
            height: 100vh;
            position: sticky;
            top: 0;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 10px; }

        .sidebar-brand {
            padding: 20px 24px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-brand .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
        }
        .sidebar-brand .brand-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #1599d3, #0f7fb3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 900;
            color: #fff;
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }
        .sidebar-brand .brand-text {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .sidebar-brand .brand-text small {
            display: block;
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
        }
        .sidebar-close {
            background: none;
            border: none;
            color: rgba(255,255,255,0.5);
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .sidebar-close:hover { background: rgba(255,255,255,0.08); color: #fff; }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .sidebar-nav .nav-label {
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.25);
            padding: 8px 12px 4px;
        }
        .sidebar-nav a,
        .sidebar-nav button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--sidebar-text);
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            width: 100%;
            text-align: left;
            transition: background 0.15s, color 0.15s;
            font-family: inherit;
        }
        .sidebar-nav a i,
        .sidebar-nav button i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }
        .sidebar-nav a:hover,
        .sidebar-nav button:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .sidebar-nav a.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: inset 3px 0 0 #1599d3;
        }
        .sidebar-nav .badge-nav {
            margin-left: auto;
            background: #1599d3;
            color: #07113d;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 0.1rem 0.6rem;
            border-radius: 100px;
            line-height: 1.5;
        }

        /* --- Topbar --- */
        .topbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.02);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        :root.dark .topbar {
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.25);
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }
        .menu-trigger {
            display: none;
            background: rgba(148, 163, 184, 0.1);
            border: 1px solid rgba(148, 163, 184, 0.2);
            font-size: 1.1rem;
            color: var(--text-primary);
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .menu-trigger:hover { 
            background: var(--hover-bg); 
            border-color: rgba(148, 163, 184, 0.3);
        }

        .topbar-title {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .topbar-title .breadcrumb-elegant {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .topbar-title .breadcrumb-elegant i {
            font-size: 0.55rem;
            opacity: 0.5;
        }
        .topbar-title .breadcrumb-elegant .active {
            color: #1599d3;
        }
        .topbar-title h1 {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            white-space: nowrap;
            color: var(--text-primary);
            margin: 0;
            line-height: 1.2;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .topbar-actions .btn-icon {
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            border-radius: 50%;
            color: var(--text-secondary);
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .topbar-actions .btn-icon:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
        }
        .topbar-actions .btn-icon:active { transform: scale(0.92); }
        .topbar-actions .btn-icon .dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 2px solid var(--bg-card);
            transition: border-color 0.3s;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1599d3, #0f7fb3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #fff;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 12px rgba(21,153,211,0.15);
            flex-shrink: 0;
        }
        .avatar:hover { transform: scale(1.05); box-shadow: 0 6px 24px rgba(21,153,211,0.25); }

        /* --- Dropdown --- */
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 220px;
            background: var(--bg-card);
            border-radius: 12px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.12);
            border: 1px solid var(--border-color);
            padding: 6px 0;
            z-index: 60;
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s;
        }
        .dropdown-menu.show { display: block; animation: dropIn 0.2s ease; }
        @keyframes dropIn {
            0% { opacity: 0; transform: translateY(-6px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .dropdown-menu .dropdown-header {
            padding: 6px 16px 4px;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }
        .dropdown-menu a,
        .dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background 0.15s;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .dropdown-menu a:hover,
        .dropdown-menu button:hover { background: var(--hover-bg); }
        .dropdown-menu .divider {
            height: 1px;
            background: var(--border-color);
            margin: 4px 12px;
        }

        /* --- Main Content --- */
        .main-content {
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-body { font-family: 'Plus Jakarta Sans', sans-serif !important; 
            padding: 24px;
            flex: 1;
        }

        /* --- Cards --- */
        .stat-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px 24px 24px;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background 0.3s, border-color 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
            transform-style: preserve-3d;
            perspective: 600px;
        }
        .stat-card:hover {
            transform: translateY(-6px) rotateX(1.5deg) rotateY(0.5deg);
            box-shadow: 0 16px 40px var(--shadow-color);
        }
        .stat-card .stat-icon {
            display: inline-flex;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 12px;
            transition: transform 0.3s ease;
        }
        .stat-card:hover .stat-icon { transform: scale(1.08) rotate(-4deg); }
        .stat-card .stat-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-secondary);
        }
        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            margin-top: 2px;
            line-height: 1.1;
            color: var(--text-primary);
        }
        .stat-card .stat-desc {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* --- Theme Toggle --- */
        .theme-toggle {
            background: none;
            border: none;
            font-size: 1.15rem;
            cursor: pointer;
            color: var(--text-secondary);
            transition: color 0.2s, transform 0.2s;
            padding: 6px 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-toggle:hover {
            color: var(--text-primary);
            background: var(--hover-bg);
        }
        .theme-toggle:active { transform: scale(0.9); }
        
        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 50;
                transform: translateX(-100%);
                width: 280px;
                height: 100vh;
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.3);
                z-index: 40;
                backdrop-filter: blur(4px);
            }
            .sidebar-overlay.active { display: block; }
            .menu-trigger { display: flex; }
            .topbar { padding: 12px 16px; }
            .topbar-title h1 { font-size: 1.2rem; }
        }
        @media (max-width: 640px) {
            .content-body { font-family: 'Plus Jakarta Sans', sans-serif !important;  padding: 16px; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased text-[var(--text-primary)]">
    @php
        // Provide safe defaults if not provided by controller
        if (!isset($unreadMessagesCount)) {
            $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        }
        if (!isset($recentUnreadMessages)) {
            $recentUnreadMessages = \App\Models\ContactMessage::query()->whereNull('read_at')->latest()->take(4)->get();
        }
        if (!isset($adminProfile)) {
            $adminProfile = \App\Models\AdminProfile::current();
        }
    @endphp

    <div class="min-h-screen lg:flex">
        <!-- --- SIDEBAR OVERLAY --- -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- --- SIDEBAR --- -->
        @include('admin.partials.sidebar')

        <!-- --- MAIN --- -->
        <main class="main-content">
            <!-- --- TOPBAR --- -->
            @include('admin.partials.topbar')

            <!-- --- CONTENT --- -->
            <div class="content-body">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- --- LAYOUT SCRIPTS --- -->
    <script>
        (function() {
            'use strict';
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('sidebarOpen');
            const closeBtn = document.getElementById('sidebarClose');

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar();
            });
            const mq = window.matchMedia('(min-width: 1024px)');
            mq.addEventListener('change', function(e) {
                if (e.matches && sidebar.classList.contains('open')) closeSidebar();
            });

            function toggleDropdown(btn, dropdown) {
                if (!btn || !dropdown) return;
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('show');
                    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
                    if (!isOpen) dropdown.classList.add('show');
                });
            }
            toggleDropdown(document.getElementById('notifBtn'), document.getElementById('notifDropdown'));
            toggleDropdown(document.getElementById('profileBtn'), document.getElementById('profileDropdown'));

            document.addEventListener('click', function() {
                document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
            });

            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;
            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            
            function updateIcon(theme) {
                if (!themeIcon) return;
                themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
            updateIcon(savedTheme);

            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    const current = html.classList.contains('dark') ? 'dark' : 'light';
                    const next = current === 'dark' ? 'light' : 'dark';
                    html.className = next;
                    localStorage.setItem('theme', next);
                    updateIcon(next);
                });
            }
        })();
    </script>
    
    <x-confirm-dialog />

    <!-- --- PAGE SPECIFIC SCRIPTS --- -->
    @stack('scripts')
</body>
</html>


