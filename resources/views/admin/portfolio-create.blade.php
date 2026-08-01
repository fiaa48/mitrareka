<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Portofolio - Mitra Reka</title>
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
            --radius: 0.75rem;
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

        * { box-sizing: border-box; }
        body {
            background: var(--bg-body);
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.3s ease;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            margin: 0;
            min-height: 100vh;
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
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }

        .card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.08s ease-out;
            transform-style: preserve-3d;
            perspective: 800px;
            will-change: transform;
        }
        @media (min-width: 1025px) and (pointer: fine) {
            .card:hover {
                box-shadow: 0 16px 40px var(--shadow-color);
            }
        }
        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .card-header h2 {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-header h2 i { color: #1599d3; }
        .card-header .subtitle {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 1.2rem;
            border-radius: 100px;
            border: 1px solid var(--border-color);
            background: transparent;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            margin-bottom: 1.25rem;
        }
        .btn-back:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
            transform: translateX(-3px);
        }

        /* ─── Form ─── */
        .form-grid {
            display: grid;
            gap: 1.25rem;
            padding: 24px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        .form-group label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .form-group label i { color: #1599d3; font-size: 0.7rem; width: 1.2rem; }
        .form-group .required { color: #ef4444; margin-left: 2px; }

        .input-wrap {
            position: relative;
            border-radius: var(--radius);
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .input-wrap:focus-within {
            border-color: #1599d3;
            background: var(--bg-card);
            box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
        }
        .input-wrap input,
        .input-wrap select,
        .input-wrap textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            background: transparent;
            border: none;
            outline: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--text-primary);
            font-family: inherit;
            resize: vertical;
        }
        .input-wrap textarea { min-height: 80px; }
        .input-wrap select { appearance: none; cursor: pointer; }
        .input-wrap select option { background: var(--bg-card); color: var(--text-primary); }
        .input-wrap input::placeholder,
        .input-wrap textarea::placeholder {
            color: var(--text-muted);
            font-weight: 400;
            font-size: 0.85rem;
        }

        .checkbox-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 4px 0;
        }
        .checkbox-inline label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-primary);
            cursor: pointer;
        }
        .checkbox-inline input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #1599d3;
            cursor: pointer;
        }

        /* ─── File Input ─── */
        .file-input {
            padding: 0.5rem 0;
            font-size: 0.85rem;
            color: var(--text-secondary);
            cursor: pointer;
        }
        .file-input::-webkit-file-upload-button {
            padding: 0.4rem 1.2rem;
            border-radius: 100px;
            border: none;
            background: rgba(21,153,211,0.08);
            color: #1599d3;
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 0.8rem;
        }
        .file-input::-webkit-file-upload-button:hover {
            background: rgba(21,153,211,0.16);
            transform: scale(1.02);
        }

        /* ─── Image Preview (sama dengan edit) ─── */
        .image-preview {
            max-height: 200px;
            width: 100%;
            object-fit: cover;
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            margin-bottom: 0.5rem;
            background: var(--bg-body);
        }

        .image-preview-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .image-preview-wrapper .remove-image {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.9);
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 2;
        }
        .image-preview-wrapper .remove-image:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.7rem 1.6rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            text-decoration: none;
        }
        .btn:active { transform: scale(0.97); }

        .btn-primary {
            background: #07113d;
            color: #fff;
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }
        .btn-outline:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
        }

        .alert-error {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(239,68,68,0.05);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
            margin-bottom: 1.25rem;
        }
        .alert-error i { color: #ef4444; }

        .error-text {
            font-size: 0.75rem;
            font-weight: 700;
            color: #ef4444;
            margin-top: 0.2rem;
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
            .content-body { padding: 16px; }
        }

        @media (max-width: 640px) {
            .content-body { padding: 12px; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
            .card-header { flex-direction: column; align-items: stretch; }
            .card-header h2 { font-size: 0.95rem; }
            .form-grid { padding: 16px; gap: 1rem; }
            .btn-group { flex-direction: column; }
            .btn-group .btn { width: 100%; justify-content: center; }
            .btn-back { padding: 0.4rem 1rem; font-size: 0.75rem; }
            .checkbox-inline { flex-direction: column; gap: 0.5rem; }
            .image-preview { max-height: 150px; }
        }

        @media (min-width: 1025px) {
            .sidebar { transform: translateX(0) !important; }
            .sidebar-overlay { display: none !important; }
            .menu-trigger { display: none !important; }
        }

        .card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .btn-back { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .card, .btn-back { animation: none; opacity: 1; }
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-body); }
        ::-webkit-scrollbar-thumb { background: var(--text-muted); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-secondary); }
    </style>
</head>
<body>

    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- ─── SIDEBAR OVERLAY (mobile) ─── -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ─── SIDEBAR ─── -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <a href="/admin" class="brand-link">
                    <img src="{{ asset('images/mireka/logo-cap.svg') }}"
                         alt="Mitra Reka"
                         class="h-10 w-10 rounded object-contain">
                    <div class="brand-text">
                        Mitra Reka
                        <small>Infrastruktur</small>
                    </div>
                </a>
                <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Menu Utama</div>
                <a href="/admin"><i class="fas fa-chart-pie"></i> Dashboard</a>
                <a href="/admin/layanan"><i class="fas fa-cubes"></i> Layanan</a>
                <a href="/admin/portfolio" class="active"><i class="fas fa-images"></i> Portofolio</a>
                <a href="/admin/inventaris"><i class="fas fa-newspaper"></i> Inventaris</a>

                <div class="nav-label" style="margin-top:12px;">Manajemen</div>
                <a href="/admin/karyawan"><i class="fas fa-users"></i> Karyawan</a>
                <a href="/admin/absensi"><i class="fas fa-clipboard-check"></i> Absensi</a>
                <a href="/admin/pesan-masuk" style="justify-content:space-between;">
                    <span style="display:flex;align-items:center;gap:12px;"><i class="fas fa-envelope"></i> Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="badge-nav">{{ $unreadMessagesCount }}</span>
                    @endif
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
                        <span class="badge-dash">Website</span>
                        <h1>Tambah Portofolio</h1>
                    </div>
                </div>

                <div class="topbar-actions">
                    <!-- Search Icon (fungsional) -->
                    <button class="btn-icon" id="searchBtn" aria-label="Cari">
                        <i class="fas fa-search"></i>
                    </button>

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

                    <!-- Profile -->
                    <div class="relative">
                        <div class="avatar" id="profileBtn">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $adminProfile->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                            @else
                                {{ $initials }}
                            @endif
                        </div>
                        <div class="dropdown-menu" id="profileDropdown" style="right:0;left:auto;">
                            <div class="dropdown-header">Akun</div>
                            <a href="/admin/profil"><i class="fas fa-edit" style="color:#1599d3;"></i> Edit Profil</a>
                            <div class="divider"></div>
                            <form action="/admin/logout" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit"><i class="fas fa-sign-out-alt" style="color:#ef4444;"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ─── CONTENT ─── -->
            <div class="content-body">

                {{-- <!-- Back button (diaktifkan) -->
                <a href="/admin/portfolio" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Portofolio
                </a> --}}

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Data belum tersimpan. Cek lagi field yang wajib diisi dan format gambar.
                    </div>
                @endif

                <!-- Form Card -->
                <div class="card" id="formCard">
                    <div class="card-header">
                        <h2><i class="fas fa-plus-circle"></i> Tambah Portofolio</h2>
                        <span class="subtitle">Data yang dipublish akan otomatis muncul di halaman publik.</span>
                    </div>

                    <form action="/admin/portfolio" method="POST" enctype="multipart/form-data" class="form-grid">
                        @csrf

                        <!-- 2 kolom: Nama Project + Kategori -->
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Nama Project <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="title" value="{{ old('title') }}" placeholder="Contoh: Penyusunan DED Drainase Kawasan" required>
                            </div>
                            @error('title') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Kategori Bidang <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="category" value="{{ old('category') }}" placeholder="Contoh: Perencanaan Infrastruktur" required>
                            </div>
                            @error('category') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Klien, provinsi, dan lokasi detail -->
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Klien</label>
                            <div class="input-wrap">
                                <input name="client" value="{{ old('client') }}" placeholder="Nama instansi/perusahaan">
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-map"></i> Provinsi</label>
                            <div class="input-wrap">
                                <select name="province">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('province') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Lokasi</label>
                            <div class="input-wrap">
                                <input name="location" value="{{ old('location') }}" placeholder="Kota / kabupaten / wilayah">
                            </div>
                        </div>

                        <!-- 2 kolom: Tahun + Urutan -->
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Tahun</label>
                            <div class="input-wrap">
                                <input name="year" value="{{ old('year') }}" placeholder="2026" type="number" min="1900" max="2099">
                            </div>
                        </div>

                        <!-- Deskripsi (full-width) -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Deskripsi Project <span class="required">*</span></label>
                            <div class="input-wrap">
                                <textarea name="description" rows="5" placeholder="Ceritakan lingkup pekerjaan, output, atau nilai pengalaman project." required>{{ old('description') }}</textarea>
                            </div>
                            @error('description') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- ════════════════════════════════════════════════════════════ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-image"></i> Foto Latar Detail</label>
                            <div class="input-wrap"><input type="file" name="cover_image" accept="image/*"></div>
                            <small style="display:block;margin-top:8px;color:var(--text-muted)">Opsional. Foto ini menjadi foto utama pada halaman detail Portofolio di website.</small>
                            @error('cover_image') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- GAMBAR PROJECT (DESAIN SAMA DENGAN EDIT)                 -->
                        <!-- ════════════════════════════════════════════════════════════ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-images"></i> Galeri Project <span class="required">*</span></label>

                            <!-- Preview (akan muncul setelah upload) -->
                            <div id="imagePreviewContainer" style="display:none;">
                                <div id="imagePreview" class="image-preview-wrapper" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px;padding:10px;height:auto;"></div>
                            </div>

                            <!-- Input file (sama seperti di edit) -->
                            <input type="file" name="images[]" id="imageInput" accept="image/*" class="file-input" multiple required>
                            <small id="imageHelp" style="display:block;margin-top:8px;color:var(--text-muted)">Maksimal 5 gambar, ukuran maksimal 4 MB per gambar.</small>

                            @error('images') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Checkbox: Tampilkan + Unggulan (full-width) -->
                        <div class="checkbox-inline" style="grid-column:1/-1;">
                            <label>
                                <input type="checkbox" name="is_published" value="1" checked>
                                Tampilkan di website
                            </label>
                            <label>
                                <input type="checkbox" name="is_featured" value="1">
                                Jadikan unggulan
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="btn-group" style="grid-column:1/-1;padding-top:0.25rem;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="/admin/portfolio" class="btn btn-outline">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>

                    </form>
                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── SCRIPTS ─── -->
    <script>
        (function() {
            'use strict';

            // ── Sidebar ──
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
                    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
                    if (!isOpen) dropdown.classList.add('show');
                });
            }
            toggleDropdown(notifBtn, notifDropdown);
            toggleDropdown(profileBtn, profileDropdown);

            document.addEventListener('click', function() {
                document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
            });

            // ── Search Button ──
            const searchBtn = document.getElementById('searchBtn');
            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    alert('🔍 Fitur pencarian akan segera hadir.');
                });
            }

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

            // ── Preview Gambar (sama seperti edit) ──
            const imageInput = document.getElementById('imageInput');
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImg = document.getElementById('imagePreview');
            const imageHelp = document.getElementById('imageHelp');

            imageInput.addEventListener('change', function(e) {
                const files = [...this.files].slice(0, 5);
                if (files.length < this.files.length) alert('Maksimal upload adalah 5 gambar.');
                const transfer = new DataTransfer(); files.forEach(file => transfer.items.add(file)); this.files = transfer.files;
                previewImg.innerHTML = '';
                files.forEach(file => { const image = document.createElement('img'); image.src = URL.createObjectURL(file); image.alt = 'Preview gambar project'; image.style.cssText = 'width:100%;height:110px;object-fit:cover;border-radius:8px'; previewImg.appendChild(image); });
                previewContainer.style.display = files.length ? 'block' : 'none';
                imageHelp.textContent = files.length + '/5 gambar dipilih.';
            });

            // ── 3D Tilt effect pada card ──
            const card = document.getElementById('formCard');
            if (card && !('ontouchstart' in window) && window.innerWidth > 1024) {
                let isHovering = false;
                card.addEventListener('mouseenter', () => { isHovering = true; });
                card.addEventListener('mouseleave', () => {
                    isHovering = false;
                    card.style.transform = 'rotateX(0deg) rotateY(0deg) translateZ(0px)';
                });
                card.addEventListener('mousemove', function(e) {
                    if (!isHovering) return;
                    const rect = this.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    const rotateX = y * -2;
                    const rotateY = x * 3;
                    this.style.transition = 'transform 0.05s ease-out';
                    this.style.transform =
                        `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(3px)`;
                });
            }

        })();
    </script>

</body>
</html>
