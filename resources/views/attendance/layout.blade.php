<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi Karyawan') · Mitra Reka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* ─── Root Variables ─── */
        :root {
            --bg-body: #f4f7fb;
            --bg-card: #ffffff;
            --bg-sidebar: #07113d;
            --text-primary: #111827;
            --text-secondary: #4b5565;
            --text-muted: #8a99b0;
            --border-color: rgba(0,0,0,0.06);
            --shadow-color: rgba(7,17,61,0.06);
            --shadow-hover: rgba(7,17,61,0.12);
            --hover-bg: rgba(0,0,0,0.02);
            --input-bg: #f1f4f9;
            --sidebar-text: #ffffff;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: rgba(255,255,255,0.12);
            --sidebar-border: rgba(255,255,255,0.08);
            --topbar-bg: rgba(255,255,255,0.82);
            --accent: #1599d3;
            --accent-dark: #0f7fb3;
            --accent-orange: #f39a1e;
            --radius: 16px;
            --sidebar-width: 260px;
        }

        * { box-sizing: border-box; }
        html { background: var(--bg-body); }
        body {
            margin: 0;
            background: var(--bg-body);
            color: var(--text-primary);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ─── App Shell ─── */
        .app-shell {
            min-height: 100vh;
            display: flex;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            position: sticky;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            padding: 20px 14px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        padding 0.3s ease,
                        transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: visible; /* PENTING: agar tombol collapse tidak terpotong */
            z-index: 20;
            flex-shrink: 0;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 10px; }

        /* ─── Compact Mode ─── */
        .sidebar.compact {
            width: 72px;
            padding-inline: 10px;
        }
        .sidebar.compact .brand-copy,
        .sidebar.compact .nav-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
            transition: opacity 0.25s ease;
        }
        .sidebar.compact .brand {
            justify-content: center;
            gap: 0;
        }
        .sidebar.compact .brand-link img {
            width: 32px;
            height: 32px;
        }

        /* ─── Brand / Logo ─── */
        .brand {
            height: 56px;
            padding: 0 6px 16px 6px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--sidebar-border);
            margin-bottom: 16px;
        }
        .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            white-space: nowrap;
        }
        .brand-link img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            padding: 6px;
            object-fit: contain;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(255,255,255,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .brand-link:hover img {
            transform: scale(1.05);
            box-shadow: 0 4px 16px rgba(255,255,255,0.25);
        }
        .brand-copy {
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
            transition: opacity 0.25s ease, width 0.25s ease;
        }
        .brand-copy small {
            display: block;
            font-size: 0.55rem;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
            margin-top: 2px;
        }
        .sidebar.compact .brand-copy {
            opacity: 0;
            width: 0;
        }

        /* ─── Navigation ─── */
        .sidebar-nav {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 0 2px;
        }
        .sidebar-nav .nav-label {
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            padding: 8px 10px 4px;
            transition: opacity 0.25s ease;
        }
        .sidebar.compact .nav-label {
            opacity: 0;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.875rem;
            white-space: nowrap;
            transition: background 0.2s, color 0.2s, transform 0.2s;
            border: none;
            background: transparent;
            cursor: pointer;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }
        .nav-link:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
            transform: translateX(3px);
        }
        .nav-link.active {
            background: var(--sidebar-active);
            color: #ffffff;
            box-shadow: inset 3px 0 0 #1599d3;
        }
        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            flex-shrink: 0;
            color: #ffffff;
        }
        .nav-link .nav-label {
            transition: opacity 0.25s ease;
            color: #ffffff;
        }
        .sidebar.compact .nav-link {
            justify-content: center;
            padding-inline: 6px;
        }
        .sidebar.compact .nav-link:hover {
            transform: none;
        }
        .sidebar.compact .nav-link .nav-label {
            opacity: 0;
            width: 0;
        }

        /* ─── Logout ─── */
        .nav-link.logout {
            margin-top: auto;
            border-top: 1px solid var(--sidebar-border);
            padding-top: 16px;
            margin-top: 8px;
            border-radius: 0;
        }
        .nav-link.logout:hover {
            background: rgba(239,68,68,0.10);
            color: #f87171;
        }
        .nav-link.logout:hover i {
            color: #f87171;
        }

        /* ─── Collapse Button ─── POSISI KANAN TIDAK NEMPEL ─── */
        .collapse-btn {
            position: absolute;
            right: -14px; /* agak ke kanan, tidak nempel */
            top: 32px;
            width: 34px;
            height: 34px;
            border: 1.5px solid rgba(255,255,255,0.15);
            border-radius: 50%;
            background: #0a1a4a;
            color: rgba(255,255,255,0.6);
            box-shadow: 0 4px 12px rgba(7,17,61,0.25);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
            transition: all 0.25s ease;
            padding: 0;
            line-height: 1;
            flex-shrink: 0;
        }
        .collapse-btn i {
            font-size: 1.2rem; /* lebih besar agar full */
            line-height: 1;
            display: block;
        }
        .collapse-btn:hover {
            color: #fff;
            border-color: #1599d3;
            background: #1599d3;
            transform: scale(1.08);
        }
        .collapse-btn:active {
            transform: scale(0.92);
        }

        /* ─── Main Content ─── */
        .page {
            width: calc(100% - var(--sidebar-width));
            max-width: 1400px;
            padding: 24px clamp(20px, 3vw, 48px) 40px;
            margin: 0 auto;
            transition: width 0.3s ease;
            animation: pageIn 0.4s ease both;
        }
        .sidebar.compact + .page {
            width: calc(100% - 72px);
        }

        @keyframes pageIn {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ─── Mobile Top Bar ─── */
        .mobile-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0 16px;
            margin-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
        }
        .mobile-bar strong {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .mobile-menu {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background: var(--bg-card);
            color: var(--text-primary);
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }
        .mobile-menu:hover {
            background: var(--hover-bg);
            transform: scale(1.04);
        }

        /* ─── Overlay ─── */
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7,17,61,0.45);
            backdrop-filter: blur(4px);
            z-index: 15;
        }
        .overlay.active {
            display: block;
        }

        /* ─── Toast ─── */
        .toast-stack {
            position: fixed;
            z-index: 60;
            right: 24px;
            top: 22px;
            display: grid;
            gap: 10px;
            width: min(380px, calc(100vw - 32px));
        }
        .toast {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 14px 18px;
            border-radius: 14px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            box-shadow: 0 16px 40px rgba(7,17,61,0.12);
            animation: toastIn 0.3s ease;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .toast.success {
            border-left: 4px solid #22c55e;
        }
        .toast.error {
            border-left: 4px solid #ef4444;
        }
        .toast i {
            font-size: 1.1rem;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .toast.success i { color: #22c55e; }
        .toast.error i { color: #ef4444; }
        .toast strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        .toast p {
            margin: 3px 0 0;
            font-size: 0.8rem;
            line-height: 1.5;
            color: var(--text-secondary);
        }
        @keyframes toastIn {
            0% { opacity: 0; transform: translateX(20px) scale(0.96); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }

        /* ─── Responsive ─── */
        @media (max-width: 900px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 280px !important;
                height: 100vh;
                padding: 20px 14px;
                transform: translateX(-100%);
                box-shadow: 20px 0 40px rgba(7,17,61,0.12);
                overflow-y: auto;
                overflow-x: visible;
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .sidebar.compact .brand-copy,
            .sidebar.compact .nav-label {
                opacity: 1;
                width: auto;
            }
            .sidebar.compact .nav-link {
                justify-content: flex-start;
                padding-inline: 12px;
            }
            .sidebar.compact .brand {
                justify-content: flex-start;
                gap: 12px;
            }
            .sidebar.compact .brand-link img {
                width: 40px;
                height: 40px;
            }
            .collapse-btn {
                display: none;
            }
            .overlay.active {
                display: block;
            }
            .page,
            .sidebar.compact + .page {
                width: 100%;
                padding: 16px 16px 80px;
            }
            .mobile-bar {
                display: flex;
            }
        }

        @media (max-width: 480px) {
            .page {
                padding: 12px 12px 80px;
            }
            .toast-stack {
                right: 12px;
                top: 12px;
                width: calc(100vw - 24px);
            }
        }

        /* ─── Reduce Motion ─── */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
            .sidebar { transition: none; }
        }

        /* ─── General Utilities ─── */
        .muted { color: var(--text-muted); }
        .text-primary { color: var(--text-primary); }
        .text-secondary { color: var(--text-secondary); }
        .bg-body { background: var(--bg-body); }
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.3s ease,
                        border-color 0.3s;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px var(--shadow-hover);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: inherit;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn:active { transform: scale(0.96); }
        .btn-primary {
            background: #07113d;
            color: #fff;
            box-shadow: 0 4px 14px rgba(7,17,61,0.15);
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(21,153,211,0.25);
        }
        .btn-primary:active { transform: scale(0.96); }
        .btn-outline {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }
        .btn-outline:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
            border-color: #1599d3;
        }
        .btn-success {
            background: #22c55e;
            color: #fff;
            box-shadow: 0 4px 14px rgba(34,197,94,0.20);
        }
        .btn-success:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(34,197,94,0.30);
        }
        .btn-danger {
            background: #ef4444;
            color: #fff;
        }
        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        .btn-warning {
            background: #f39a1e;
            color: #fff;
            box-shadow: 0 4px 14px rgba(243,154,30,0.20);
        }
        .btn-warning:hover {
            background: #d98212;
            transform: translateY(-2px);
        }

        .text-accent { color: var(--accent); }
        .text-orange { color: var(--accent-orange); }
        .rounded-2xl { border-radius: var(--radius); }
        .border { border: 1px solid var(--border-color); }
        .shadow-sm { box-shadow: 0 2px 8px var(--shadow-color); }
        .shadow-md { box-shadow: 0 8px 24px var(--shadow-color); }
    </style>
    @yield('styles')
</head>

<body x-data="employeeApp()">
    <div class="app-shell">

        <!-- ─── Overlay ─── -->
        <div class="overlay" :class="{ 'active': mobileOpen }" @click="mobileOpen = false"></div>

        <!-- ─── Sidebar ─── -->
        <aside class="sidebar" :class="{ 'compact': compact, 'mobile-open': mobileOpen }">

            <!-- Collapse Button -->
            <button class="collapse-btn" type="button" @click="toggleCompact()" :aria-label="compact ? 'Perluas sidebar' : 'Ciutkan sidebar'">
                <i class="fa-solid" :class="compact ? 'fa-arrow-right' : 'fa-arrow-left'"></i>
            </button>

            <!-- Brand / Logo -->
            <div class="brand">
                <a href="{{ route('attendance.dashboard') }}" class="brand-link">
                    <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Mitra Reka">
                    <span class="brand-copy">
                        Mitra Reka
                        <small>Infrastruktur</small>
                    </span>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <span class="nav-label">Menu Karyawan</span>

                <a class="nav-link {{ request()->routeIs('attendance.dashboard') ? 'active' : '' }}"
                   href="{{ route('attendance.dashboard') }}">
                    <i class="fa-solid fa-chart-simple"></i>
                    <span class="nav-label">Dashboard</span>
                </a>

                <a class="nav-link {{ request()->routeIs('attendance.method', 'attendance.office', 'attendance.field') ? 'active' : '' }}"
                   href="{{ route('attendance.method') }}">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span class="nav-label">Absen</span>
                </a>

                <a class="nav-link {{ request()->routeIs('attendance.history') ? 'active' : '' }}"
                   href="{{ route('attendance.history') }}">
                    <i class="fa-regular fa-clock"></i>
                    <span class="nav-label">Riwayat Absensi</span>
                </a>

                <a class="nav-link {{ request()->routeIs('attendance.profile') ? 'active' : '' }}"
                   href="{{ route('attendance.profile') }}">
                    <i class="fa-regular fa-user"></i>
                    <span class="nav-label">Profil</span>
                </a>
            </nav>

            <!-- ─── Logout ─── -->
            <form action="/absensi/logout" method="POST">
                @csrf
                <button class="nav-link logout" type="submit">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span class="nav-label">Keluar</span>
                </button>
            </form>

        </aside>

        <!-- ─── Main Content ─── -->
        <main class="page">

            <!-- Mobile Bar -->
            <div class="mobile-bar">
                <button class="mobile-menu" @click="mobileOpen = true" aria-label="Buka menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <strong>Absensi Karyawan</strong>
                <span style="width:40px"></span>
            </div>

            <!-- Content -->
            @yield('content')

        </main>

    </div>

    <!-- ─── Toast Stack ─── -->
    <div class="toast-stack" aria-live="polite">
        @if(session('status'))
            <div class="toast success" x-data x-init="setTimeout(() => { $el.style.opacity = '0'; $el.style.transform = 'translateX(20px)'; setTimeout(() => $el.remove(), 300); }, 4500)">
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>Berhasil</strong>
                    <p>{{ session('status') }}</p>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="toast error" x-data x-init="setTimeout(() => { $el.style.opacity = '0'; $el.style.transform = 'translateX(20px)'; setTimeout(() => $el.remove(), 300); }, 5500)">
                <i class="fa-regular fa-circle-exclamation"></i>
                <div>
                    <strong>Perlu Perhatian</strong>
                    <p>{{ $errors->first() }}</p>
                </div>
            </div>
        @endif
    </div>

    <!-- ─── Scripts ─── -->
    <script>
        function employeeApp() {
            return {
                compact: false,
                mobileOpen: false,
                init() {
                    const saved = localStorage.getItem('sidebar_compact');
                    if (saved !== null) {
                        this.compact = saved === 'true';
                    }
                },
                toggleCompact() {
                    this.compact = !this.compact;
                    localStorage.setItem('sidebar_compact', String(this.compact));
                }
            }
        }

        // Toast helper
        window.showToast = function(message, type = 'success') {
            const stack = document.querySelector('.toast-stack');
            if (!stack) return;
            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            const icon = type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check';
            const title = type === 'error' ? 'Perlu Perhatian' : 'Berhasil';
            toast.innerHTML = `
                <i class="fa-regular ${icon}"></i>
                <div>
                    <strong>${title}</strong>
                    <p>${message}</p>
                </div>
            `;
            stack.append(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(20px)';
                setTimeout(() => toast.remove(), 300);
            }, 4500);
        };

        // Close mobile sidebar on link click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 900) {
                        const app = document.querySelector('[x-data]')?._x_dataStack?.[0];
                        if (app) app.mobileOpen = false;
                    }
                });
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
