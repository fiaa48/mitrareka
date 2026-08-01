<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        /* ─── CSS Variables for Theme ─── */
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

        /* ─── Base ─── */
        * { box-sizing: border-box; }
        body {
            background: var(--bg-body);
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.3s ease;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* ─── Sidebar ─── */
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

        /* ─── Topbar ─── */
        .topbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
            transition: background 0.3s, border-color 0.3s;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .menu-trigger {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-primary);
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .menu-trigger:hover { background: var(--hover-bg); }

        .topbar-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-title .badge-dash {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #0c62a2;
            background: rgba(21,153,211,0.10);
            padding: 2px 12px;
            border-radius: 100px;
            display: inline-block;
        }
        .topbar-title h1 {
            font-size: 1.5rem;
            font-weight: 900;
            white-space: nowrap;
            color: var(--text-primary);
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

        /* ─── Dropdown ─── */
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

        /* ─── Cards ─── */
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

        /* ─── Main Content ─── */
        .main-content {
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-body {
            padding: 24px;
            flex: 1;
        }

        /* ─── Card Section ─── */
        .card-section {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h2 {
            font-size: 1.05rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-primary);
        }
        .card-header .card-action {
            font-size: 0.8rem;
            font-weight: 600;
            color: #1599d3;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s;
        }
        .card-header .card-action:hover { color: #0f7fb3; }
        .card-header .card-action i { transition: transform 0.2s; }
        .card-header .card-action:hover i { transform: translateX(3px); }

        /* ─── Message Item ─── */
        .msg-item {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: grid;
            grid-template-columns: 200px 1fr auto;
            gap: 16px;
            transition: background 0.15s;
        }
        .msg-item:hover { background: var(--hover-bg); }
        .msg-item:last-child { border-bottom: none; }
        .msg-item .msg-name {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .msg-item .msg-name .badge-new {
            font-size: 0.55rem;
            font-weight: 800;
            text-transform: uppercase;
            background: var(--badge-new-bg);
            color: var(--badge-new-text);
            padding: 0.05rem 0.6rem;
            border-radius: 100px;
            letter-spacing: 0.04em;
        }
        .msg-item .msg-company { font-size: 0.8rem; color: var(--text-secondary); }
        .msg-item .msg-email { font-size: 0.8rem; font-weight: 600; color: #1599d3; }
        .msg-item .msg-preview {
            font-size: 0.85rem;
            color: var(--text-secondary);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .msg-item .msg-meta {
            text-align: right;
            font-size: 0.75rem;
            color: var(--text-muted);
            white-space: nowrap;
        }
        .msg-item .msg-meta .date { font-weight: 700; color: var(--text-primary); }

        /* ─── Attendance ─── */
        .attendance-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 20px 24px;
        }
        .attendance-box .number {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1;
            color: var(--text-primary);
        }
        .attendance-box .number small {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-left: 4px;
        }
        .attendance-box .desc {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        .attendance-box .desc strong { color: var(--text-primary); }
        .btn-att {
            background: #07113d;
            color: #fff;
            padding: 8px 20px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            font-family: inherit;
            text-decoration: none;
        }
        .btn-att:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }

        /* ─── Website Access Card ─── */
        .website-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px 24px;
            box-shadow: 0 2px 8px var(--shadow-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            transition: background 0.3s, border-color 0.3s;
            margin-bottom: 24px;
        }
        .website-card .left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .website-card .left i {
            font-size: 2rem;
            color: #1599d3;
        }
        .website-card .left h3 {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .website-card .left p {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        .btn-website {
            background: #1599d3;
            color: #fff;
            padding: 10px 24px;
            border-radius: 100px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            font-size: 0.9rem;
        }
        .btn-website:hover {
            background: #0f7fb3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }

        /* ─── Responsive ─── */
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
            .msg-item { grid-template-columns: 1fr; gap: 6px; }
            .msg-item .msg-meta { text-align: left; display: flex; gap: 12px; }
        }

        @media (max-width: 640px) {
            .content-body { padding: 16px; }
            .stat-card { padding: 16px; }
            .stat-card .stat-value { font-size: 1.6rem; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
            .attendance-box { flex-direction: column; align-items: stretch; }
            .btn-att { justify-content: center; }
            .card-header { padding: 12px 16px; flex-wrap: wrap; gap: 8px; }
            .card-header h2 { font-size: 0.95rem; }
            .msg-item { padding: 12px 16px; }
            .website-card { flex-direction: column; align-items: stretch; text-align: center; }
            .website-card .left { flex-direction: column; }
            .btn-website { justify-content: center; }
        }

        /* ─── Animations ─── */
        .stat-card {
            opacity: 0;
            animation: fadeUp 0.5s ease forwards;
        }
        .stat-card:nth-child(1) { animation-delay: 0.04s; }
        .stat-card:nth-child(2) { animation-delay: 0.08s; }
        .stat-card:nth-child(3) { animation-delay: 0.12s; }
        .stat-card:nth-child(4) { animation-delay: 0.16s; }
        .stat-card:nth-child(5) { animation-delay: 0.20s; }

        .card-section {
            opacity: 0;
            animation: fadeUp 0.5s ease forwards;
            animation-delay: 0.25s;
        }
        .website-card {
            opacity: 0;
            animation: fadeUp 0.5s ease forwards;
            animation-delay: 0.10s;
        }

        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .stat-card, .card-section, .website-card { animation: none; opacity: 1; }
            .stat-card:hover { transform: none !important; }
        }

        /* ─── Theme Toggle ─── */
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
    </style>
</head>
<body>

    @php
        $employeesCount = \App\Models\Employee::query()->count();
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $messagesCount = \App\Models\ContactMessage::query()->count();
        $todayAttendances = \App\Models\Attendance::query()->whereDate('attendance_date', today())->count();
        $managedServicesCount = \App\Models\ServiceOffering::query()->count();
        $constructionServicesCount = $managedServicesCount > 0 ? \App\Models\ServiceOffering::query()->where('type', 'construction')->count() : count(config('mireka.construction_services'));
        $nonConstructionServicesCount = $managedServicesCount > 0 ? \App\Models\ServiceOffering::query()->where('type', 'non_construction')->count() : count(config('mireka.non_construction_services'));
        $servicesCount = $constructionServicesCount + $nonConstructionServicesCount;
        $managedPortfolioCount = \App\Models\PortfolioProject::query()->count();
        $portfolioCount = $managedPortfolioCount > 0 ? $managedPortfolioCount : 4;
        $newsCount = \App\Models\InventoryItem::query()->count();
        $recentMessages = \App\Models\ContactMessage::query()->latest()->limit(5)->get();
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- ─── SIDEBAR OVERLAY ─── -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ─── SIDEBAR ─── -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <a href="/admin" class="brand-link">
                    <span style="display:flex;width:44px;height:44px;flex:0 0 44px;align-items:center;justify-content:center;overflow:hidden;border-radius:50%;background:#fff;"><img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Mitra Reka" style="width:36px;height:36px;object-fit:contain;"></span>
                    <div class="brand-text">
                        Mitra Reka
                        <small>Infrastruktur</small>
                    </div>
                </a>
                <button class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Menu Utama</div>

                <a href="/admin" class="active">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                @include('admin.partials.service-sidebar-menu')
                <a href="/admin/portfolio">
                    <i class="fas fa-images"></i> Portofolio
                </a>
                <a href="/admin/inventaris">
                    <i class="fas fa-newspaper"></i> Inventaris
                </a>
                <a href="{{ route('admin.company-profile.edit') }}">
                    <i class="fas fa-building"></i> Profil Perusahaan
                </a>
                <a href="{{ route('admin.legalities.edit') }}">
                    <i class="fas fa-file-shield"></i> Legalitas
                </a>

                <div class="nav-label" style="margin-top:12px;">Manajemen</div>

                <a href="/admin/karyawan">
                    <i class="fas fa-users"></i> Karyawan
                </a>
                <a href="/admin/absensi">
                    <i class="fas fa-clipboard-check"></i> Absensi
                </a>
                <a href="/admin/pesan-masuk" style="justify-content:space-between;">
                    <span style="display:flex;align-items:center;gap:12px;"><i class="fas fa-envelope"></i> Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="badge-nav">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="/admin/admins">
                    <i class="fas fa-user-shield"></i> Manajemen Admin
                </a>
            </nav>
        </aside>

        <!-- ─── MAIN ─── -->
        <main class="main-content">

            <!-- ─── TOPBAR ─── -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-trigger" id="sidebarOpen"><i class="fas fa-bars"></i></button>
                    <div class="topbar-title">
                        <span class="badge-dash">Dashboard</span>
                        <h1>Admin Mitra Reka</h1>
                    </div>
                </div>

                <div class="topbar-actions">
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>

                    <!-- Notifications -->
                    <div class="relative">
                        <button class="btn-icon" id="notifBtn">
                            <i class="fas fa-bell"></i>
                            @if ($unreadMessagesCount > 0)
                                <span class="dot"></span>
                            @endif
                        </button>
                        <div class="dropdown-menu" id="notifDropdown">
                            <div class="dropdown-header">Notifikasi</div>
                            <a href="/admin/pesan-masuk"><i class="fas fa-envelope" style="color:#1599d3;"></i> {{ $unreadMessagesCount }} pesan baru</a>
                            <div class="divider"></div>
                            <a href="/admin/pesan-masuk"><i class="fas fa-inbox"></i> Lihat semua</a>
                        </div>
                    </div>
                    @php
                        $adminProfile = \App\Models\AdminProfile::current();
                        $photoPath = $adminProfile->photo_path;
                        // Buat URL dengan timestamp sebagai cache buster
                        $photoUrl = $photoPath ? asset('storage/' . $photoPath) . '?v=' . time() : null;
                        $initials = strtoupper(substr($adminProfile->name, 0, 2));
                    @endphp
                    <!-- Profile -->
                    <div class="relative">
                        <div class="avatar" id="profileBtn" style="width:40px;height:40px;border-radius:50%;overflow:hidden;background:linear-gradient(135deg,#1599d3,#0f7fb3);display:flex;align-items:center;justify-content:center;cursor:pointer;">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $adminProfile->name }}"
                                style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        @else
                            <span style="color:#fff;font-weight:700;font-size:0.85rem;">{{ $initials }}</span>
                        @endif
                    </div>
                        <div class="dropdown-menu" id="profileDropdown" style="right:0;left:auto;">
                            <div class="dropdown-header">Akun</div>
                            {{-- <a href="/admin/pengaturan"><i class="fas fa-user-cog"></i> Pengaturan</a> --}}
                            <a href="/admin/profil"><i class="fas fa-edit"></i> Edit Profil</a>
                            <div class="divider"></div>
                            <form action="/admin/logout" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit"><i class="fas fa-sign-out-alt" style="color:#ef4444;"></i> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ─── CONTENT ─── -->
            <div class="content-body">

                <!-- ── Website Access Card ── -->
                <div class="website-card">
                    <div class="left">
                        <i class="fas fa-globe"></i>
                        <div>
                            <h3>Lihat Website</h3>
                            <p>Kunjungi halaman depan Mitra Reka untuk melihat tampilan publik</p>
                        </div>
                    </div>
                    <a href="/" target="_blank" class="btn-website">
                        <i class="fas fa-external-link-alt"></i> Kunjungi
                    </a>
                </div>

                <!-- ── Stats ── -->
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
                    <a href="/admin/layanan" class="stat-card">
                        <div class="stat-icon" style="background:rgba(21,153,211,0.10);color:#1599d3;"><i class="fas fa-cubes"></i></div>
                        <div class="stat-label">Total Layanan</div>
                        <div class="stat-value">{{ $servicesCount }}</div>
                        <div class="stat-desc">{{ $constructionServicesCount }} konstruksi, {{ $nonConstructionServicesCount }} non</div>
                    </a>

                    <a href="/admin/portfolio" class="stat-card">
                        <div class="stat-icon" style="background:rgba(16,185,129,0.10);color:#10b981;"><i class="fas fa-images"></i></div>
                        <div class="stat-label">Portofolio</div>
                        <div class="stat-value">{{ $portfolioCount }}</div>
                        <div class="stat-desc">Dokumentasi proyek</div>
                    </a>

                    <a href="/admin/inventaris" class="stat-card">
                        <div class="stat-icon" style="background:rgba(139,92,246,0.10);color:#8b5cf6;"><i class="fas fa-newspaper"></i></div>
                        <div class="stat-label">Inventaris</div>
                        <div class="stat-value">{{ $newsCount }}</div>
                        <div class="stat-desc">Data barang tercatat</div>
                    </a>

                    <a href="/admin/karyawan" class="stat-card">
                        <div class="stat-icon" style="background:rgba(245,158,11,0.10);color:#f59e0b;"><i class="fas fa-users"></i></div>
                        <div class="stat-label">Karyawan</div>
                        <div class="stat-value">{{ $employeesCount }}</div>
                        <div class="stat-desc">Data terdaftar</div>
                    </a>

                    <a href="/admin/pesan-masuk" class="stat-card">
                        <div class="stat-icon" style="background:rgba(236,72,153,0.10);color:#ec4899;"><i class="fas fa-envelope"></i></div>
                        <div class="stat-label">Pesan Masuk</div>
                        <div class="stat-value">{{ $messagesCount }}</div>
                        <div class="stat-desc">{{ $unreadMessagesCount }} belum dibaca</div>
                    </a>
                </div>

                <!-- ── Two Columns: Messages + Attendance ── -->
                <div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-6 mt-4">

                    <!-- Recent Messages -->
                    <section class="card-section">
                        <div class="card-header">
                            <h2><i class="fas fa-inbox" style="color:#1599d3;"></i> Aktivitas Terbaru</h2>
                            <a href="/admin/pesan-masuk" class="card-action">
                                Lihat semua <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div>
                            @forelse ($recentMessages as $message)
                                <div class="msg-item">
                                    <div>
                                        <div class="msg-name">
                                            {{ $message->name }}
                                            @if (! $message->read_at)
                                                <span class="badge-new">Baru</span>
                                            @endif
                                        </div>
                                        <div class="msg-company">{{ $message->company ?: 'Tanpa perusahaan' }}</div>
                                        <div class="msg-email">{{ $message->email }}</div>
                                    </div>
                                    <div class="msg-preview">{{ $message->message ?: 'Pengunjung memulai chat dengan MIRA.' }}</div>
                                    <div class="msg-meta">
                                        <div class="date">{{ $message->created_at->format('d M Y') }}</div>
                                        <div>{{ $message->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-12 text-center text-secondary" style="color:var(--text-muted);">
                                    <i class="fas fa-inbox" style="font-size:2.5rem;opacity:0.3;display:block;margin-bottom:12px;"></i>
                                    <p class="font-semibold" style="color:var(--text-primary);">Belum ada pesan masuk</p>
                                    <p style="font-size:0.85rem;">Data dari MIRA akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    <!-- Right: Attendance only -->
                    <aside>
                        <section class="card-section" style="padding:0;">
                            <div style="padding:16px 24px 0;">
                                <h2 style="font-size:1.05rem;font-weight:800;display:flex;align-items:center;gap:10px;color:var(--text-primary);">
                                    <i class="fas fa-clipboard-check" style="color:#1599d3;"></i> Absensi Hari Ini
                                </h2>
                            </div>
                            <div class="attendance-box">
                                <div>
                                    <div class="number">{{ $todayAttendances }} <small>/ {{ $employeesCount }}</small></div>
                                    <div class="desc">dari <strong>{{ $employeesCount }}</strong> karyawan</div>
                                </div>
                                <a href="/admin/absensi" class="btn-att">
                                    Buka <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </section>
                    </aside>

                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── SCRIPTS ─── -->
    <script>
        (function() {
            'use strict';

            // ── Sidebar toggle ──
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('sidebarOpen');
            const closeBtn = document.getElementById('sidebarClose');

            // Fungsi untuk membuka sidebar
            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Fungsi untuk menutup sidebar
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            // Event listener untuk tombol buka
            if (openBtn) {
                openBtn.addEventListener('click', openSidebar);
            }

            // Event listener untuk tombol close (icon X)
            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }

            // Event listener untuk overlay
            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Tutup sidebar dengan tombol Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                    closeSidebar();
                }
            });

            // Tutup sidebar saat resize ke desktop
            const mq = window.matchMedia('(min-width: 1024px)');
            mq.addEventListener('change', function(e) {
                if (e.matches && sidebar.classList.contains('open')) {
                    closeSidebar();
                }
            });

            // ── Dropdowns ──
            const notifBtn = document.getElementById('notifBtn');
            const notifDropdown = document.getElementById('notifDropdown');
            const profileBtn = document.getElementById('profileBtn');
            const profileDropdown = document.getElementById('profileDropdown');

            function toggleDropdown(btn, dropdown) {
                if (!btn || !dropdown) return;
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('show');
                    // Tutup semua dropdown lain
                    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
                    if (!isOpen) dropdown.classList.add('show');
                });
            }
            toggleDropdown(notifBtn, notifDropdown);
            toggleDropdown(profileBtn, profileDropdown);

            // Tutup dropdown saat klik di luar
            document.addEventListener('click', function() {
                document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
            });

            // ── Theme Toggle ──
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;

            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            updateIcon(savedTheme);

            themeToggle.addEventListener('click', function() {
                const current = html.classList.contains('dark') ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                html.className = next;
                localStorage.setItem('theme', next);
                updateIcon(next);
            });

            function updateIcon(theme) {
                themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }

        })();
    </script>

</body>
</html>
