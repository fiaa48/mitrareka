<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Admin - Mitra Reka</title>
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

        /* ─── Profile Card ─── */
        .profile-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 2rem 2.25rem;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        .profile-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        .profile-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .avatar-wrapper {
            position: relative;
            flex-shrink: 0;
        }
        .avatar-wrapper .avatar-img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 16px rgba(7,17,61,0.10);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .avatar-wrapper .avatar-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #1599d3, #0f7fb3);
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            box-shadow: 0 4px 16px rgba(21,153,211,0.20);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .avatar-wrapper:hover .avatar-img,
        .avatar-wrapper:hover .avatar-placeholder {
            transform: scale(1.04) rotate(-2deg);
            box-shadow: 0 8px 28px rgba(21,153,211,0.25);
        }
        .profile-title .label {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #1599d3;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .profile-title h1 {
            font-size: 1.6rem;
            font-weight: 900;
            margin: 0.1rem 0 0;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        /* ─── Alert ─── */
        .alert {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1.25rem;
            animation: alertSlide 0.4s ease;
        }
        @keyframes alertSlide {
            0% { opacity: 0; transform: translateY(-8px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .alert-success {
            background: rgba(21,153,211,0.06);
            border: 1px solid rgba(21,153,211,0.15);
            color: #0f7fb3;
        }
        .alert-success i { color: #1599d3; }
        .alert-error {
            background: rgba(239,68,68,0.05);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
        }
        .alert-error i { color: #ef4444; }

        /* ─── Form ─── */
        .profile-form {
            margin-top: 1.5rem;
            display: grid;
            gap: 1.25rem;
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

        .input-wrap {
            position: relative;
            border-radius: 0.75rem;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .input-wrap:focus-within {
            border-color: #1599d3;
            background: var(--bg-card);
            box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
        }
        .input-wrap .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            pointer-events: none;
            transition: color 0.3s;
        }
        .input-wrap:focus-within .input-icon { color: #1599d3; }
        .input-wrap input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            background: transparent;
            border: none;
            outline: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--text-primary);
            font-family: inherit;
        }
        .input-wrap input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
            font-size: 0.85rem;
        }

        /* ─── File Upload ─── */
        .file-upload {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .file-upload input[type="file"] {
            flex: 1;
            min-width: 180px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            padding: 0.5rem 0;
            cursor: pointer;
        }
        .file-upload input[type="file"]::file-selector-button {
            padding: 0.5rem 1.2rem;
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
        .file-upload input[type="file"]::file-selector-button:hover {
            background: rgba(21,153,211,0.16);
            transform: scale(1.02);
        }

        /* ─── Buttons ─── */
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
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            text-decoration: none;
        }
        .btn:active { transform: scale(0.97); }

        .btn-primary {
            background: linear-gradient(145deg, #1599d3, #0f7fb3);
            color: #fff;
            box-shadow: 0 4px 16px rgba(21,153,211,0.20);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(21,153,211,0.30);
        }

        .btn-outline {
            background: transparent;
            color: #1599d3;
            border: 2px solid #1599d3;
        }
        .btn-outline:hover {
            background: #1599d3;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(21,153,211,0.15);
        }

        .btn-danger {
            background: transparent;
            color: #ef4444;
            border: 2px solid #ef4444;
        }
        .btn-danger:hover {
            background: #ef4444;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(239,68,68,0.15);
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border-color);
            margin: 1.25rem 0 0.75rem;
        }

        /* ─── Modal ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7,17,61,0.45);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .modal-overlay.active { display: flex; }

        .modal-box {
            background: var(--bg-card);
            border-radius: 1.25rem;
            max-width: 440px;
            width: 100%;
            padding: 2rem 2rem 1.75rem;
            box-shadow: 0 30px 80px rgba(7,17,61,0.20);
            animation: modalPop 0.3s ease;
        }
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.94) translateY(16px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
        .modal-header h2 {
            font-size: 1.3rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin: 0;
            color: var(--text-primary);
        }
        .modal-header h2 i { color: #1599d3; }
        .modal-close {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
        }
        .modal-close:hover { color: var(--text-primary); transform: rotate(90deg); }

        .toggle-pwd {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.95rem;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 4px;
            transition: color 0.3s, background 0.3s;
        }
        .toggle-pwd:hover { color: #1599d3; background: rgba(21,153,211,0.04); }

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
        }

        @media (max-width: 640px) {
            .content-body { padding: 16px; }
            .profile-card { padding: 1.25rem; }
            .profile-user { flex: 1; }
            .avatar-wrapper .avatar-img,
            .avatar-wrapper .avatar-placeholder { width: 56px; height: 56px; font-size: 1.1rem; }
            .profile-title h1 { font-size: 1.2rem; }
            .btn-group { flex-direction: column; }
            .btn-group .btn { width: 100%; justify-content: center; }
            .file-upload { flex-direction: column; align-items: stretch; }
            .modal-box { padding: 1.5rem; margin: 0.5rem; }
        }

        @media (min-width: 1025px) {
            .sidebar { transform: translateX(0) !important; }
            .sidebar-overlay { display: none !important; }
            .menu-trigger { display: none !important; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
            .avatar-wrapper:hover .avatar-img,
            .avatar-wrapper:hover .avatar-placeholder { transform: none !important; }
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
    </style>
</head>
<body>

    @php
        $adminPhoto = $adminProfile->photoUrl();
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        $canEditCompanyContact = $canEditCompanyContact ?? $adminProfile->isSatria();
        $profileAddresses = old('addresses', $adminProfile->contactAddresses());
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- ─── SIDEBAR OVERLAY (mobile) ─── -->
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
                <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Menu Utama</div>

                <a href="/admin">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="/admin/layanan">
                    <i class="fas fa-cubes"></i> Layanan
                </a>
                <a href="/admin/portfolio">
                    <i class="fas fa-images"></i> Portofolio
                </a>
                <a href="/admin/inventaris">
                    <i class="fas fa-newspaper"></i> Inventaris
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
                {{-- <div style="border-top:1px solid var(--sidebar-border);margin-top:12px;padding-top:12px;">
                    <a href="/" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Lihat Website
                    </a>
                </div> --}}
            </nav>
        </aside>

        <!-- ─── MAIN ─── -->
        <main class="main-content">

            <!-- ─── TOPBAR ─── -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-trigger" id="sidebarOpen"><i class="fas fa-bars"></i></button>
                    <div class="topbar-title">
                        <span class="badge-dash">Profil</span>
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
                        $photoUrl = $photoPath ? asset('storage/' . $photoPath) . '?v=' . time() : null;
                        $initials = strtoupper(substr($adminProfile->name, 0, 2));
                    @endphp
                    <!-- Profile -->
                    <div class="relative">
                        <div class="avatar" id="profileBtn">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $adminProfile->name }}" class="avatar-img">
                            @else
                                <span class="avatar-placeholder">{{ $initials }}</span>
                            @endif</div>
                        <div class="dropdown-menu" id="profileDropdown" style="right:0;left:auto;">
                            <div class="dropdown-header">Akun</div>
                            {{-- <a href="/admin/pengaturan"><i class="fas fa-user-cog"></i> Pengaturan</a> --}}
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

                <div class="profile-card">

                    <!-- ─── HEADER ─── -->
                    <div class="profile-header">
                        <div class="profile-user">
                            <div class="avatar-wrapper">
                                @if ($adminPhoto)
                                    <img src="{{ $adminPhoto }}" alt="{{ $adminProfile->name }}" class="avatar-img">
                                @else
                                    <span class="avatar-placeholder">{{ $initials }}</span>
                                @endif
                                <label class="badge-upload" for="photoInput" style="position:absolute;bottom:0;right:0;width:28px;height:28px;border-radius:50%;background:#1599d3;color:#fff;border:2px solid #fff;display:flex;align-items:center;justify-content:center;font-size:0.7rem;cursor:pointer;transition:transform 0.3s,background 0.3s;box-shadow:0 2px 8px rgba(21,153,211,0.30);">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>
                            <div class="profile-title">
                                <span class="label"><i class="fas fa-id-badge"></i> Profil Admin</span>
                                <h1>{{ $adminProfile->name }}</h1>
                            </div>
                        </div>
                        <a href="/admin" class="btn-back" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1.2rem;border-radius:100px;border:1px solid var(--border-color);background:transparent;font-size:0.8rem;font-weight:700;color:var(--text-secondary);text-decoration:none;transition:all 0.3s ease;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                    <!-- ─── ALERTS ─── -->
                    @if (session('status'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- ─── FORM ─── -->
                    <form action="/admin/profil" method="POST" enctype="multipart/form-data" class="profile-form" id="profileForm">
                        @csrf

                        <!-- Foto Profil -->
                        <div class="form-group">
                            <label for="photoInput"><i class="fas fa-image"></i> Foto Profil</label>
                            <div class="file-upload">
                                <input type="file" name="photo" id="photoInput" accept="image/*">
                                <span class="text-xs text-[#8a99b0]" id="fileName">Tidak ada file dipilih</span>
                            </div>
                        </div>

                        <!-- Username Login -->
                        <div class="form-group">
                            <label for="usernameInput"><i class="fas fa-user-lock"></i> Username Login</label>
                            <div class="input-wrap">
                                <i class="fas fa-user-lock input-icon"></i>
                                <input type="text" name="username" id="usernameInput"
                                       value="{{ old('username', $adminProfile->loginUsername()) }}"
                                       placeholder="Username untuk masuk admin" required>
                            </div>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="nameInput"><i class="fas fa-user"></i> Nama Admin</label>
                            <div class="input-wrap">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="name" id="nameInput"
                                       value="{{ old('name', $adminProfile->name) }}"
                                       placeholder="Nama lengkap admin" required>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="form-group">
                            <label for="roleInput"><i class="fas fa-user-tag"></i> Peran</label>
                            <div class="input-wrap">
                                <i class="fas fa-user-tag input-icon"></i>
                                <input type="text" name="role" id="roleInput"
                                       value="{{ old('role', $adminProfile->role) }}"
                                       placeholder="Misal: Super Admin" required>
                            </div>
                        </div>

                        @if ($canEditCompanyContact)
                            <hr class="divider">

                            <div class="form-group">
                                <label for="emailInput"><i class="fas fa-envelope"></i> Email Perusahaan</label>
                                <div class="input-wrap">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" name="email" id="emailInput"
                                           value="{{ old('email', $adminProfile->email) }}"
                                           placeholder="admin@mitra-reka.com" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="whatsappInput"><i class="fab fa-whatsapp"></i> No WhatsApp Perusahaan</label>
                                <div class="input-wrap">
                                    <i class="fab fa-whatsapp input-icon"></i>
                                    <input type="text" name="whatsapp_phone" id="whatsappInput"
                                           value="{{ old('whatsapp_phone', $adminProfile->whatsappPhone()) }}"
                                           placeholder="+62 821 1555 2333" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="instagramInput"><i class="fab fa-instagram"></i> Instagram PT</label>
                                <div class="input-wrap">
                                    <i class="fab fa-instagram input-icon"></i>
                                    <input type="text" name="instagram_url" id="instagramInput"
                                           value="{{ old('instagram_url', $adminProfile->instagram_url) }}"
                                           placeholder="https://instagram.com/mitrarekainfrastruktur atau @username">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="tiktokInput"><i class="fab fa-tiktok"></i> TikTok PT</label>
                                <div class="input-wrap">
                                    <i class="fab fa-tiktok input-icon"></i>
                                    <input type="text" name="tiktok_url" id="tiktokInput"
                                           value="{{ old('tiktok_url', $adminProfile->tiktok_url) }}"
                                           placeholder="https://tiktok.com/@mitrarekainfrastruktur atau @username">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bankInput"><i class="fas fa-building-columns"></i> Relasi Bank</label>
                                <div class="input-wrap">
                                    <i class="fas fa-building-columns input-icon"></i>
                                    <input type="text" name="bank_relation" id="bankInput"
                                           value="{{ old('bank_relation', $adminProfile->bankRelation()) }}"
                                           placeholder="Bank Mandiri Cabang ...">
                                </div>
                            </div>

                            <div class="form-group" id="addressesWrap">
                                <label><i class="fas fa-map-location-dot"></i> Alamat</label>
                                @foreach ($profileAddresses as $index => $address)
                                    <div class="grid gap-2 rounded-xl border border-[var(--border-color)] bg-[var(--input-bg)] p-3 address-row" style="margin-bottom:0.75rem;">
                                        <input type="text" name="addresses[{{ $index }}][label]" value="{{ $address['label'] ?? 'Alamat Kantor' }}" placeholder="Label alamat" style="width:100%;border:0;background:transparent;outline:0;font-weight:700;color:var(--text-primary);">
                                        <input type="text" name="addresses[{{ $index }}][address]" value="{{ $address['address'] ?? '' }}" placeholder="Isi alamat lengkap" style="width:100%;border:0;background:transparent;outline:0;color:var(--text-primary);">
                                        <button type="button" class="btn btn-outline remove-address" style="padding:0.45rem 0.8rem;justify-self:start;">Hapus Alamat</button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline" id="addAddressBtn" style="justify-self:start;">
                                <i class="fas fa-plus"></i> Tambah Alamat
                            </button>
                        @endif

                        <!-- Tombol Aksi -->
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Profil
                            </button>
                            <button type="button" class="btn btn-outline" id="openModalBtn">
                                <i class="fas fa-key"></i> Ganti Kata Sandi
                            </button>
                        </div>
                    </form>

                    {{-- <!-- ─── LOGOUT ─── -->
                    <hr class="divider">
                    <div>
                        <form action="/admin/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div> --}}

                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── MODAL GANTI KATA SANDI ─── -->
    <div class="modal-overlay" id="passwordModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2><i class="fas fa-key"></i> Ganti Kata Sandi</h2>
                <button class="modal-close" id="closeModalBtn" aria-label="Tutup modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="passwordForm" action="/admin/profil/password" method="POST" class="modal-body">
                @csrf
                @method('PUT')

                <!-- Kata Sandi Lama -->
                <div class="form-group" style="margin-bottom:1rem;">
                    <label for="current_password"><i class="fas fa-lock"></i> Kata Sandi Lama</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="current_password" id="current_password"
                               placeholder="Masukkan kata sandi saat ini" required>
                        <button type="button" class="toggle-pwd" data-target="current_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Kata Sandi Baru -->
                <div class="form-group" style="margin-bottom:1rem;">
                    <label for="new_password"><i class="fas fa-lock"></i> Kata Sandi Baru</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="new_password" id="new_password"
                               placeholder="Buat kata sandi baru" required>
                        <button type="button" class="toggle-pwd" data-target="new_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="form-group" style="margin-bottom:1.5rem;">
                    <label for="new_password_confirmation"><i class="fas fa-lock"></i> Konfirmasi Kata Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                               placeholder="Ulangi kata sandi baru" required>
                        <button type="button" class="toggle-pwd" data-target="new_password_confirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="btn-group" style="margin-top:0;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        <i class="fas fa-check"></i> Perbarui
                    </button>
                    <button type="button" class="btn btn-outline" id="closeModalBtn2" style="flex:1;justify-content:center;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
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

            // ── Modal Password ──
            const modal = document.getElementById('passwordModal');
            const openModalBtn = document.getElementById('openModalBtn');
            const closeBtns = document.querySelectorAll('#closeModalBtn, #closeModalBtn2');

            function openModal() {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
                document.getElementById('passwordForm').reset();
            }
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (openModalBtn) openModalBtn.addEventListener('click', openModal);
            closeBtns.forEach(btn => btn.addEventListener('click', closeModal));

            modal.addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
            });

            // ── Toggle Password Visibility ──
            document.querySelectorAll('.toggle-pwd').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                    }
                });
            });

            // ── File Upload Preview ──
            const photoInput = document.getElementById('photoInput');
            const fileNameDisplay = document.getElementById('fileName');

            if (photoInput && fileNameDisplay) {
                photoInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        fileNameDisplay.textContent = this.files[0].name;
                    } else {
                        fileNameDisplay.textContent = 'Tidak ada file dipilih';
                    }
                });
            }

            // ── Redirect after successful save (via server-side flash) ──
            // Jika ada session 'redirect_to_dashboard', redirect ke dashboard
            @if (session('redirect_to_dashboard'))
                window.location.href = '/admin';
            @endif

        })();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addressesWrap = document.getElementById('addressesWrap');
            const addAddressBtn = document.getElementById('addAddressBtn');
            let addressIndex = addressesWrap ? addressesWrap.querySelectorAll('.address-row').length : 0;

            function bindAddressRemove(row) {
                const button = row.querySelector('.remove-address');
                if (button) {
                    button.addEventListener('click', () => row.remove());
                }
            }

            if (addressesWrap) {
                addressesWrap.querySelectorAll('.address-row').forEach(bindAddressRemove);
            }

            if (addAddressBtn && addressesWrap) {
                addAddressBtn.addEventListener('click', function() {
                    const row = document.createElement('div');
                    row.className = 'grid gap-2 rounded-xl border border-[var(--border-color)] bg-[var(--input-bg)] p-3 address-row';
                    row.style.marginBottom = '0.75rem';
                    row.innerHTML = `
                        <input type="text" name="addresses[${addressIndex}][label]" value="Alamat Kantor" placeholder="Label alamat" style="width:100%;border:0;background:transparent;outline:0;font-weight:700;color:var(--text-primary);">
                        <input type="text" name="addresses[${addressIndex}][address]" value="" placeholder="Isi alamat lengkap" style="width:100%;border:0;background:transparent;outline:0;color:var(--text-primary);">
                        <button type="button" class="btn btn-outline remove-address" style="padding:0.45rem 0.8rem;justify-self:start;">Hapus Alamat</button>
                    `;
                    addressIndex += 1;
                    bindAddressRemove(row);
                    addressesWrap.appendChild(row);
                });
            }
        });
    </script>
</body>
</html>
