<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Layanan - Mitra Reka</title>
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
            --card-shadow: 0 8px 30px rgba(0,0,0,0.04);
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
            --card-shadow: 0 8px 30px rgba(0,0,0,0.3);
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
        .sidebar { background: var(--bg-sidebar); color: #fff; width: 280px; flex-shrink: 0; display: flex; flex-direction: column; border-right: 1px solid var(--sidebar-border); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); overflow-y: auto; height: 100vh; position: sticky; top: 0; }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 10px; }
        .sidebar-brand { padding: 20px 24px; border-bottom: 1px solid var(--sidebar-border); display: flex; align-items: center; justify-content: space-between; }
        .sidebar-brand .brand-link { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #fff; }
        .sidebar-brand .brand-text { font-size: 1rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2; }
        .sidebar-brand .brand-text small { display: block; font-size: 0.6rem; font-weight: 400; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.5); }
        .sidebar-close { background: none; border: none; color: rgba(255,255,255,0.5); font-size: 1.2rem; cursor: pointer; padding: 4px 8px; border-radius: 6px; transition: background 0.2s; }
        .sidebar-close:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-nav { padding: 16px 12px; flex: 1; display: flex; flex-direction: column; gap: 2px; }
        .sidebar-nav .nav-label { font-size: 0.6rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.25); padding: 8px 12px 4px; }
        .sidebar-nav a, .sidebar-nav button { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--sidebar-text); text-decoration: none; border: none; background: transparent; cursor: pointer; width: 100%; text-align: left; transition: background 0.15s, color 0.15s; font-family: inherit; }
        .sidebar-nav a i, .sidebar-nav button i { width: 20px; text-align: center; font-size: 1rem; }
        .sidebar-nav a:hover, .sidebar-nav button:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar-nav a.active { background: var(--sidebar-active); color: #fff; box-shadow: inset 3px 0 0 #1599d3; }
        .sidebar-nav .badge-nav { margin-left: auto; background: #1599d3; color: #07113d; font-size: 0.6rem; font-weight: 800; padding: 0.1rem 0.6rem; border-radius: 100px; line-height: 1.5; }

        /* ─── Topbar ─── */
        .topbar { background: var(--topbar-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-color); padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; position: sticky; top: 0; z-index: 30; transition: background 0.3s, border-color 0.3s; }
        .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .menu-trigger { display: none; background: none; border: none; font-size: 1.3rem; color: var(--text-primary); cursor: pointer; padding: 6px 10px; border-radius: 8px; transition: background 0.2s; }
        .menu-trigger:hover { background: var(--hover-bg); }
        .topbar-title { display: flex; align-items: center; gap: 12px; }
        .topbar-title .badge-dash { font-size: 0.6rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #0c62a2; background: rgba(21,153,211,0.10); padding: 2px 12px; border-radius: 100px; display: inline-block; }
        .topbar-title h1 { font-size: 1.5rem; font-weight: 900; white-space: nowrap; color: var(--text-primary); }
        .topbar-actions { display: flex; align-items: center; gap: 4px; }
        .topbar-actions .btn-icon { width: 40px; height: 40px; border: none; background: transparent; border-radius: 50%; color: var(--text-secondary); font-size: 1.1rem; cursor: pointer; transition: background 0.2s, color 0.2s, transform 0.15s; display: flex; align-items: center; justify-content: center; position: relative; }
        .topbar-actions .btn-icon:hover { background: var(--hover-bg); color: var(--text-primary); }
        .topbar-actions .btn-icon:active { transform: scale(0.92); }
        .topbar-actions .btn-icon .dot { position: absolute; top: 8px; right: 8px; width: 8px; height: 8px; border-radius: 50%; background: #ef4444; border: 2px solid var(--bg-card); transition: border-color 0.3s; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #1599d3, #0f7fb3); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; color: #fff; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 2px 12px rgba(21,153,211,0.15); flex-shrink: 0; }
        .avatar:hover { transform: scale(1.05); box-shadow: 0 6px 24px rgba(21,153,211,0.25); }

        .dropdown-menu { display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 220px; background: var(--bg-card); border-radius: 12px; box-shadow: 0 16px 48px rgba(0,0,0,0.12); border: 1px solid var(--border-color); padding: 6px 0; z-index: 60; overflow: hidden; transition: background 0.3s, border-color 0.3s; }
        .dropdown-menu.show { display: block; animation: dropIn 0.2s ease; }
        @keyframes dropIn { 0% { opacity: 0; transform: translateY(-6px) scale(0.96); } 100% { opacity: 1; transform: translateY(0) scale(1); } }
        .dropdown-menu .dropdown-header { padding: 6px 16px 4px; font-size: 0.6rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); }
        .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; padding: 8px 16px; color: var(--text-primary); text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: background 0.15s; width: 100%; background: none; border: none; cursor: pointer; font-family: inherit; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: var(--hover-bg); }
        .dropdown-menu .divider { height: 1px; background: var(--border-color); margin: 4px 12px; }

        .main-content { flex: 1; min-height: 100vh; display: flex; flex-direction: column; }
        .content-body { padding: 24px; flex: 1; max-width: 900px; margin: 0 auto; width: 100%; }

        /* ─── Card ─── */
        .card { background: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); box-shadow: var(--card-shadow); overflow: hidden; transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.08s ease-out; transform-style: preserve-3d; perspective: 800px; will-change: transform; }
        @media (min-width: 1025px) and (pointer: fine) { .card:hover { box-shadow: 0 16px 40px var(--shadow-color); } }
        .card-header { padding: 16px 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .card-header h2 { font-size: 1.05rem; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 8px; }
        .card-header h2 i { color: #1599d3; }
        .card-header .subtitle { font-size: 0.8rem; color: var(--text-muted); }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 0.5rem 1.2rem; border-radius: 100px; border: 1px solid var(--border-color); background: transparent; font-size: 0.8rem; font-weight: 700; color: var(--text-secondary); text-decoration: none; transition: all 0.3s ease; margin-bottom: 1.25rem; }
        .btn-back:hover { background: var(--hover-bg); color: var(--text-primary); transform: translateX(-3px); }

        /* ─── Form ─── */
        .form-grid { display: grid; gap: 1.25rem; padding: 24px; }
        .form-group { display: flex; flex-direction: column; gap: 0.3rem; }
        .form-group label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-secondary); display: flex; align-items: center; gap: 0.4rem; }
        .form-group label i { color: #1599d3; font-size: 0.7rem; width: 1.2rem; }
        .form-group .required { color: #ef4444; margin-left: 2px; }

        .input-wrap { position: relative; border-radius: var(--radius); background: var(--input-bg); border: 1px solid var(--border-color); transition: all 0.3s ease; overflow: hidden; }
        .input-wrap:focus-within { border-color: #1599d3; background: var(--bg-card); box-shadow: 0 0 0 4px rgba(21,153,211,0.06); }
        .input-wrap input, .input-wrap select, .input-wrap textarea { width: 100%; padding: 0.75rem 1rem; background: transparent; border: none; outline: none; font-size: 0.92rem; font-weight: 500; color: var(--text-primary); font-family: inherit; resize: vertical; }
        .input-wrap textarea { min-height: 80px; }
        .input-wrap select { appearance: none; cursor: pointer; }
        .input-wrap select option { background: var(--bg-card); color: var(--text-primary); }
        .input-wrap input::placeholder, .input-wrap textarea::placeholder { color: var(--text-muted); font-weight: 400; font-size: 0.85rem; }

        .checkbox-group { display: flex; align-items: center; gap: 10px; padding: 4px 0; }
        .checkbox-group input[type="checkbox"] { width: 18px; height: 18px; accent-color: #1599d3; cursor: pointer; }
        .checkbox-group label { font-size: 0.85rem; font-weight: 600; color: var(--text-primary); cursor: pointer; }

        /* ─── FILE INPUT ─── */
        .file-input-wrapper { position: relative; display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
        .file-input-wrapper input[type="file"] { position: absolute; opacity: 0; width: 0.1px; height: 0.1px; overflow: hidden; z-index: -1; }
        .file-input-wrapper .file-label { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.2rem; border-radius: 100px; background: rgba(21,153,211,0.08); color: #1599d3; font-weight: 700; font-size: 0.8rem; cursor: pointer; transition: all 0.3s ease; border: 1px solid transparent; }
        .file-input-wrapper .file-label:hover { background: rgba(21,153,211,0.16); transform: scale(1.02); }
        .file-input-wrapper .file-label i { font-size: 0.9rem; }
        .file-input-wrapper .file-name { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        /* ─── IMAGE GALLERY ─── */
        .image-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 0.75rem; margin-bottom: 0.75rem; }
        .image-item { position: relative; aspect-ratio: 4 / 3; border-radius: var(--radius); border: 1px solid var(--border-color); overflow: hidden; background: var(--bg-body); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .image-item:hover { transform: scale(1.02); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .image-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .image-item .delete-btn { position: absolute; top: 6px; right: 6px; width: 28px; height: 28px; border-radius: 50%; background: rgba(239, 68, 68, 0.9); color: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; transition: all 0.2s ease; z-index: 2; opacity: 0.8; }
        .image-item .delete-btn:hover { background: #dc2626; transform: scale(1.15); opacity: 1; }
        .image-item .delete-btn i { font-size: 12px; }
        .image-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; padding: 1.5rem; border: 2px dashed var(--border-color); border-radius: var(--radius); background: var(--input-bg); color: var(--text-muted); font-size: 0.85rem; text-align: center; min-height: 120px; transition: border-color 0.3s, background 0.3s; }
        .image-placeholder i { font-size: 2rem; opacity: 0.4; }

        /* ─── PDF Preview ─── */
        .pdf-preview { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1rem; border-radius: var(--radius); border: 1px solid var(--border-color); background: var(--input-bg); transition: all 0.3s ease; }
        .pdf-preview:hover { border-color: #1599d3; background: var(--bg-card); }
        .pdf-preview i { font-size: 1.8rem; color: #dc2626; }
        .pdf-preview .pdf-info { flex: 1; }
        .pdf-preview .pdf-info .pdf-name { font-weight: 600; color: var(--text-primary); }
        .pdf-preview .pdf-info .pdf-size { font-size: 0.75rem; color: var(--text-muted); }
        .pdf-preview .pdf-link { color: #1599d3; font-weight: 600; font-size: 0.85rem; text-decoration: none; transition: color 0.2s; display: inline-flex; align-items: center; gap: 4px; }
        .pdf-preview .pdf-link:hover { color: #0c62a2; text-decoration: underline; }

        .btn-group { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.6rem; padding: 0.7rem 1.6rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 700; border: none; cursor: pointer; transition: all 0.3s ease; font-family: inherit; text-decoration: none; }
        .btn:active { transform: scale(0.97); }
        .btn-primary { background: #07113d; color: #fff; }
        .btn-primary:hover { background: #1599d3; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(21,153,211,0.25); }
        .btn-outline { background: transparent; color: var(--text-secondary); border: 1px solid var(--border-color); }
        .btn-outline:hover { background: var(--hover-bg); color: var(--text-primary); }

        .alert-error { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.25rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 600; background: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.12); color: #b91c1c; margin-bottom: 1.25rem; }
        .alert-error i { color: #ef4444; }
        .error-text { font-size: 0.75rem; font-weight: 700; color: #ef4444; margin-top: 0.2rem; }

        .theme-toggle { background: none; border: none; font-size: 1.15rem; cursor: pointer; color: var(--text-secondary); transition: color 0.2s, transform 0.2s; padding: 6px 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .theme-toggle:hover { color: var(--text-primary); background: var(--hover-bg); }
        .theme-toggle:active { transform: scale(0.9); }

        /* ─── Responsive ─── */
        @media (max-width: 1024px) { .sidebar { position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; transform: translateX(-100%); width: 280px; height: 100vh; } .sidebar.open { transform: translateX(0); } .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: 40; backdrop-filter: blur(4px); } .sidebar-overlay.active { display: block; } .menu-trigger { display: flex; } .topbar { padding: 12px 16px; } .topbar-title h1 { font-size: 1.2rem; } .content-body { padding: 16px; } }
        @media (max-width: 640px) { .content-body { padding: 12px; } .topbar-title .badge-dash { display: none; } .topbar-title h1 { font-size: 1rem; } .card-header { flex-direction: column; align-items: stretch; } .card-header h2 { font-size: 0.95rem; } .form-grid { padding: 16px; gap: 1rem; } .btn-group { flex-direction: column; } .btn-group .btn { width: 100%; justify-content: center; } .image-gallery { grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); } .file-input-wrapper { flex-direction: column; align-items: stretch; } .pdf-preview { flex-wrap: wrap; } }
        @media (min-width: 1025px) { .sidebar { transform: translateX(0) !important; } .sidebar-overlay { display: none !important; } .menu-trigger { display: none !important; } }

        .card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .btn-back { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp { 0% { opacity: 0; transform: translateY(12px); } 100% { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { .card, .btn-back { animation: none; opacity: 1; } }
    </style>
</head>
<body>

    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $itemsText = old('items', implode("\n", $service->items ?? []));
        $oldImages = $service->imagePaths();
        $imageUrlFor = function (string $path) {
            if (str_starts_with($path, 'http')) {
                return $path;
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        };

        // Gunakan nama asli PDF jika ada, fallback ke basename
        $pdfName = $service->pdf_original_name ?? ($service->pdf_path ? basename($service->pdf_path) : null);
        $pdfSize = $service->pdf_path ? Storage::disk('public')->size($service->pdf_path) : null;
    @endphp

    <div class="min-h-screen lg:flex">
        <!-- ─── SIDEBAR OVERLAY ─── -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ─── SIDEBAR ─── -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <a href="/admin" class="brand-link">
                    <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Mitra Reka" class="h-10 w-10 rounded object-contain">
                    <div class="brand-text">Mitra Reka <small>Infrastruktur</small></div>
                </a>
                <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Menu Utama</div>
                <a href="/admin"><i class="fas fa-chart-pie"></i> Dashboard</a>
                <a href="/admin/layanan" class="active"><i class="fas fa-cubes"></i> Layanan</a>
                <a href="/admin/portfolio"><i class="fas fa-images"></i> Portofolio</a>
                <a href="/admin/inventaris"><i class="fas fa-newspaper"></i> Inventaris</a>
                <div class="nav-label" style="margin-top:12px;">Manajemen</div>
                <a href="/admin/karyawan"><i class="fas fa-users"></i> Karyawan</a>
                <a href="/admin/absensi"><i class="fas fa-clipboard-check"></i> Absensi</a>
                <a href="/admin/pesan-masuk" style="justify-content:space-between;">
                    <span style="display:flex;align-items:center;gap:12px;"><i class="fas fa-envelope"></i> Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0) <span class="badge-nav">{{ $unreadMessagesCount }}</span> @endif
                </a>
            </nav>
        </aside>

        <!-- ─── MAIN ─── -->
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-trigger" id="sidebarOpen"><i class="fas fa-bars"></i></button>
                    <div class="topbar-title">
                        <span class="badge-dash">Website</span>
                        <h1>Edit Layanan</h1>
                    </div>
                </div>
                <div class="topbar-actions">
                    <button class="theme-toggle" id="themeToggle"><i class="fas fa-moon" id="themeIcon"></i></button>
                    <div class="relative">
                        <button class="btn-icon" id="notifBtn"><i class="fas fa-bell"></i>@if ($unreadMessagesCount > 0)<span class="dot"></span>@endif</button>
                        <div class="dropdown-menu" id="notifDropdown">
                            <div class="dropdown-header">Notifikasi</div>
                            <a href="/admin/pesan-masuk"><i class="fas fa-envelope" style="color:#1599d3;"></i> {{ $unreadMessagesCount }} pesan baru</a>
                            <div class="divider"></div>
                            <a href="/admin/pesan-masuk"><i class="fas fa-inbox"></i> Lihat semua</a>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="avatar" id="profileBtn">
                            @if ($photoUrl) <img src="{{ $photoUrl }}" alt="{{ $adminProfile->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ $initials }} @endif
                        </div>
                        <div class="dropdown-menu" id="profileDropdown" style="right:0;left:auto;">
                            <div class="dropdown-header">Akun</div>
                            <a href="/admin/profil"><i class="fas fa-edit" style="color:#1599d3;"></i> Edit Profil</a>
                            <div class="divider"></div>
                            <form action="/admin/logout" method="POST" style="margin:0;">@csrf <button type="submit"><i class="fas fa-sign-out-alt" style="color:#ef4444;"></i> Logout</button></form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content-body">
                @if ($errors->any())
                    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> Data belum tersimpan. Cek lagi field wajib dan format gambar.</div>
                @endif

                <div class="card" id="formCard">
                    <div class="card-header">
                        <h2><i class="fas fa-edit"></i> Edit Layanan</h2>
                        <span class="subtitle">Perubahan akan langsung tampil di halaman publik.</span>
                    </div>

                    <form action="/admin/layanan/{{ $service->id }}" method="POST" enctype="multipart/form-data" class="form-grid">
                        @csrf @method('PUT')

                        <!-- Jenis Layanan + Kode -->
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Jenis Layanan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <select name="type" required>
                                    <option value="construction" @selected(old('type', $service->type) === 'construction')>Konstruksi</option>
                                    <option value="non_construction" @selected(old('type', $service->type) === 'non_construction')>Non-Konstruksi</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-barcode"></i> Kode</label>
                            <div class="input-wrap">
                                <input name="code" value="{{ old('code', $service->code) }}" placeholder="Contoh: RK001">
                            </div>
                        </div>

                        <!-- Masa Berlaku & Penerbit -->
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Masa Berlaku</label>
                            <div class="input-wrap">
                                <input type="text" name="masa_berlaku" value="{{ old('masa_berlaku', $service->masa_berlaku) }}" placeholder="Contoh: 23-12-2026 atau 5 Tahun">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-building"></i> Penerbit</label>
                            <div class="input-wrap">
                                <input type="text" name="penerbit" value="{{ old('penerbit', $service->penerbit) }}" placeholder="Contoh: LPJK">
                            </div>
                        </div>

                        <!-- Nama Layanan -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-heading"></i> Nama Layanan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="title" value="{{ old('title', $service->title) }}" placeholder="Contoh: Jasa Rekayasa Transportasi" required>
                            </div>
                            @error('title') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Ringkasan -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Ringkasan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <textarea name="summary" rows="3" placeholder="Deskripsi singkat layanan." required>{{ old('summary', $service->summary) }}</textarea>
                            </div>
                            @error('summary') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Detail Poin -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-list-ul"></i> Detail Poin Layanan</label>
                            <div class="input-wrap">
                                <textarea name="items" rows="5" placeholder="Tulis satu poin per baris.">{{ $itemsText }}</textarea>
                            </div>
                        </div>

                        <!-- ═══ GAMBAR ═══ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-image"></i> Galeri Gambar</label>

                            @if (count($oldImages) > 0)
                                <div class="image-gallery" id="imageGallery">
                                    @foreach ($oldImages as $index => $path)
                                        @php $url = $imageUrlFor($path); @endphp
                                        <div class="image-item" data-path="{{ $path }}">
                                            <img src="{{ $url }}" alt="Gambar {{ $loop->iteration }}">
                                            <button type="button" class="delete-btn" onclick="removeImage(this, '{{ $path }}')" aria-label="Hapus gambar">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="image-placeholder" id="imagePlaceholder">
                                    <i class="fas fa-image"></i>
                                    <span>Belum ada gambar</span>
                                </div>
                            @endif

                            <div id="deletedImagesContainer"></div>
                            <div id="newImageGalleryContainer"></div>

                            <div class="file-input-wrapper" style="margin-top:0.5rem;">
                                <label for="imageUpload" class="file-label">
                                    <i class="fas fa-upload"></i> Pilih Gambar
                                </label>
                                <input type="file" name="image[]" id="imageUpload" accept="image/*" multiple>
                                <span class="file-name" id="fileNames">Tidak ada file dipilih</span>
                            </div>
                            <span style="font-size:0.7rem;color:var(--text-muted);">Kosongkan jika tidak ingin menambah gambar. Jika diisi, gambar baru akan ditambahkan ke galeri.</span>
                            @error('image') <span class="error-text">{{ $message }}</span> @enderror
                            @error('image.*') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- ═══ PDF (IKON MATA DIHAPUS) ═══ -->
                        {{-- <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-file-pdf"></i> Dokumen PDF</label>

                            @if ($service->pdf_path)
                                <div class="pdf-preview">
                                    <i class="fas fa-file-pdf"></i>
                                    <div class="pdf-info">
                                        <div class="pdf-name">{{ $pdfName ?: 'Dokumen PDF' }}</div>
                                        <div class="pdf-size">{{ $pdfSize ? number_format($pdfSize / 1024, 1) . ' KB' : '' }}</div>
                                    </div>
                                    <a href="{{ $service->pdfUrl() }}#toolbar=0&navpanes=0&scrollbar=1" target="_blank" class="pdf-link">
                                        Lihat
                                    </a>
                                </div>
                            @else
                                <div class="image-placeholder" style="min-height:80px; flex-direction:row; gap:0.8rem; padding:1rem;">
                                    <i class="fas fa-file-pdf" style="color:#dc2626; font-size:1.5rem;"></i>
                                    <span>Belum ada PDF</span>
                                </div>
                            @endif

                            <div class="file-input-wrapper" style="margin-top:0.5rem;">
                                <label for="pdfUpload" class="file-label">
                                    <i class="fas fa-upload"></i> Pilih PDF
                                </label>
                                <input type="file" name="pdf" id="pdfUpload" accept="application/pdf,.pdf">
                                <span class="file-name" id="pdfFileName">Tidak ada file dipilih</span>
                            </div>
                            <span style="font-size:0.7rem;color:var(--text-muted);">Kosongkan jika tidak ingin mengganti PDF. PDF ini akan tampil di halaman Legalitas melalui tombol Lihat PDF.</span>
                            @error('pdf') <span class="error-text">{{ $message }}</span> @enderror
                        </div> --}}

                        <!-- Checkbox Publish -->
                        <div class="checkbox-group" style="grid-column:1/-1;">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) id="publishCheck">
                            <label for="publishCheck">Tampilkan di website</label>
                        </div>

                        <!-- Tombol -->
                        <div class="btn-group" style="grid-column:1/-1;padding-top:0.25rem;">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            <a href="/admin/layanan" class="btn btn-outline"><i class="fas fa-times"></i> Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function() {
            'use strict';

            // ── Sidebar ──
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('sidebarOpen');
            const closeBtn = document.getElementById('sidebarClose');
            function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.style.overflow = ''; }
            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar(); });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { if (e.matches && sidebar.classList.contains('open')) closeSidebar(); });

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
            document.addEventListener('click', () => { document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show')); });

            // ── Theme ──
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;
            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            themeToggle.addEventListener('click', function() {
                const current = html.classList.contains('dark') ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                html.className = next;
                localStorage.setItem('theme', next);
                themeIcon.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            });

            // ── File input ──
            const imageUpload = document.getElementById('imageUpload');
            const fileNamesSpan = document.getElementById('fileNames');
            const newGalleryContainer = document.getElementById('newImageGalleryContainer');
            let selectedFiles = [];

            function syncImageInput() {
                const dataTransfer = new DataTransfer();
                selectedFiles.forEach(file => dataTransfer.items.add(file));
                imageUpload.files = dataTransfer.files;
                fileNamesSpan.textContent = selectedFiles.length
                    ? selectedFiles.map(file => file.name).join(', ')
                    : 'Tidak ada file dipilih';
            }

            function renderNewGallery() {
                if (!newGalleryContainer) return;

                if (selectedFiles.length === 0) {
                    newGalleryContainer.innerHTML = '';
                    return;
                }

                let html = '<div class="image-gallery" style="margin-top:0.75rem;">';
                selectedFiles.forEach((file, index) => {
                    html += `
                        <div class="image-item" data-file-index="${index}">
                            <img src="${URL.createObjectURL(file)}" alt="Gambar baru ${index + 1}">
                            <button type="button" class="delete-btn" onclick="removePreviewImage(${index})" aria-label="Hapus gambar baru">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                });
                html += '</div>';
                newGalleryContainer.innerHTML = html;
            }

            window.removePreviewImage = function(index) {
                selectedFiles.splice(index, 1);
                syncImageInput();
                renderNewGallery();
            };

            if (imageUpload && fileNamesSpan) {
                imageUpload.addEventListener('change', function() {
                    selectedFiles = selectedFiles.concat(Array.from(this.files));
                    syncImageInput();
                    renderNewGallery();
                });
            }
            const pdfUpload = document.getElementById('pdfUpload');
            const pdfFileNameSpan = document.getElementById('pdfFileName');
            if (pdfUpload && pdfFileNameSpan) {
                pdfUpload.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        pdfFileNameSpan.textContent = this.files[0].name;
                    } else {
                        pdfFileNameSpan.textContent = 'Tidak ada file dipilih';
                    }
                });
            }

            // ── Hapus gambar ──
            window.removeImage = function(button, imagePath) {
                const container = button.closest('.image-item');
                if (container) {
                    container.remove();
                    const deletedContainer = document.getElementById('deletedImagesContainer');
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'deleted_images[]';
                    hiddenInput.value = imagePath;
                    deletedContainer.appendChild(hiddenInput);
                    const gallery = document.getElementById('imageGallery');
                    if (gallery && gallery.children.length === 0) {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'image-placeholder';
                        placeholder.id = 'imagePlaceholder';
                        placeholder.innerHTML = '<i class="fas fa-image"></i><span>Belum ada gambar</span>';
                        gallery.parentNode.insertBefore(placeholder, gallery.nextSibling);
                        gallery.remove();
                    }
                }
            };

            // ── 3D Tilt ──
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
                    this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(3px)`;
                });
            }
        })();
    </script>
</body>
</html>
