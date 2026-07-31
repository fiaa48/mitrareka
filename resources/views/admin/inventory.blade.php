<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventaris - Mitra Reka</title>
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
        }

        /* ─── Cards ─── */
        .stat-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px 24px;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background 0.3s, border-color 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px var(--shadow-color);
        }
        .stat-card .stat-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
        }
        .stat-card .stat-label i { margin-right: 6px; font-size: 0.75rem; }
        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            margin-top: 2px;
            line-height: 1.1;
            color: var(--text-primary);
        }

        /* ─── Filter Frame ─── */
        .filter-frame {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px 24px;
            margin-top: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: background 0.3s, border-color 0.3s;
        }
        .filter-frame .filter-grid {
            display: grid;
            grid-template-columns: 1fr 200px auto auto;
            gap: 16px;
            align-items: end;
        }
        .filter-frame .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .filter-frame .form-group label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .filter-frame input,
        .filter-frame select {
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
            width: 100%;
        }
        .filter-frame input:focus,
        .filter-frame select:focus {
            border-color: #1599d3;
            box-shadow: 0 0 0 3px rgba(21,153,211,0.10);
            outline: none;
        }
        .filter-frame .btn-group-filter {
            display: flex;
            gap: 8px;
        }
        .filter-frame .btn-filter {
            padding: 10px 24px;
            background: #07113d;
            color: #fff;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 48px;
            justify-content: center;
            min-width: 120px;
        }
        .filter-frame .btn-filter:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }
        .filter-frame .btn-reset {
            padding: 10px 24px;
            background: transparent;
            color: var(--text-secondary);
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 48px;
            justify-content: center;
            text-decoration: none;
        }
        .filter-frame .btn-reset:hover {
            background: var(--hover-bg);
            transform: translateY(-2px);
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
            flex-wrap: wrap;
            gap: 12px;
        }
        .card-header h2 {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .btn-primary {
            background: #07113d;
            color: #fff;
            padding: 0.5rem 1.2rem;
            border-radius: 0.75rem;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }

        /* ─── Table ─── */
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
            text-align: left;
        }
        thead {
            background: var(--bg-body);
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }
        th {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
        }
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: var(--text-primary);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--hover-bg); }

        .badge-status {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.2rem 0.7rem;
            border-radius: 100px;
            letter-spacing: 0.04em;
            display: inline-block;
        }
        .badge-tersedia {
            background: rgba(21,153,211,0.10);
            color: #0c62a2;
        }
        .badge-perbaikan {
            background: #fee9e7;
            color: #b91c1c;
        }
        .badge-hilang {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-edit {
            padding: 0.25rem 0.9rem;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
        }
        .btn-delete {
            padding: 0.25rem 0.9rem;
            border-radius: 6px;
            border: 1px solid #fca5a5;
            background: transparent;
            font-size: 0.75rem;
            font-weight: 700;
            color: #dc2626;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .btn-delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        .item-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .item-info .image {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        .item-info .image-placeholder {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--bg-body);
            font-size: 0.6rem;
            color: var(--text-muted);
        }
        .item-info .details .code {
            font-size: 0.65rem;
            font-weight: 700;
            color: #1599d3;
            text-transform: uppercase;
        }
        .item-info .details .name {
            font-weight: 700;
        }
        .item-info .details .note {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* ─── Pagination ─── */
        .pagination-wrap {
            padding: 12px 24px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: center;
        }
        .pagination-wrap nav {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }
        .pagination-wrap .page-link {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-secondary);
            transition: all 0.15s;
        }
        .pagination-wrap .page-link:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
        }
        .pagination-wrap .page-link.active {
            background: #1599d3;
            color: #fff;
            border-color: #1599d3;
        }

        /* ─── Alert ─── */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(21,153,211,0.20);
            background: rgba(21,153,211,0.06);
            font-weight: 600;
            font-size: 0.85rem;
            color: #0c62a2;
            margin-bottom: 24px;
        }

        /* ─── MODAL KONFIRMASI HAPUS ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 100;
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 32px 36px;
            max-width: 440px;
            width: 90%;
            box-shadow: 0 24px 64px rgba(0,0,0,0.25);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn {
            0% { opacity: 0; transform: scale(0.92) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-box .modal-icon {
            text-align: center;
            font-size: 3rem;
            color: #dc2626;
            margin-bottom: 12px;
        }
        .modal-box .modal-title {
            font-size: 1.2rem;
            font-weight: 800;
            text-align: center;
            color: var(--text-primary);
        }
        .modal-box .modal-desc {
            font-size: 0.9rem;
            color: var(--text-secondary);
            text-align: center;
            margin-top: 8px;
            line-height: 1.6;
        }
        .modal-box .modal-desc .sub {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: block;
            margin-top: 4px;
        }
        .modal-box .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            justify-content: center;
        }
        .modal-box .modal-actions .btn {
            padding: 0.6rem 1.8rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .modal-box .modal-actions .btn-cancel {
            background: var(--bg-body);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }
        .modal-box .modal-actions .btn-cancel:hover {
            background: var(--hover-bg);
        }
        .modal-box .modal-actions .btn-danger {
            background: #dc2626;
            color: #fff;
        }
        .modal-box .modal-actions .btn-danger:hover {
            background: #b91c1c;
            transform: scale(1.02);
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
        }

        @media (max-width: 768px) {
            .content-body { padding: 16px; }
            .stat-card .stat-value { font-size: 1.6rem; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
            .card-header { flex-direction: column; align-items: stretch; }
            .btn-primary { justify-content: center; }
            table { min-width: 480px; }
            td, th { padding: 10px 12px; }
            .filter-frame .filter-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .filter-frame .btn-filter,
            .filter-frame .btn-reset {
                width: 100%;
                height: 44px;
                justify-content: center;
            }
            .filter-frame .btn-group-filter {
                flex-direction: column;
                gap: 8px;
            }
            .filter-frame { margin-top: 16px; margin-bottom: 16px; }
            .modal-box { padding: 24px 20px; }
        }

        @media (min-width: 1025px) {
            .sidebar { transform: translateX(0) !important; }
            .sidebar-overlay { display: none !important; }
            .menu-trigger { display: none !important; }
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

        /* ─── Animasi ─── */
        .stat-card { opacity: 0; animation: fadeUp 0.4s ease forwards; }
        .stat-card:nth-child(1) { animation-delay: 0.04s; }
        .stat-card:nth-child(2) { animation-delay: 0.08s; }
        .stat-card:nth-child(3) { animation-delay: 0.12s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.18s; }
        .filter-frame { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.10s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .card-section, .filter-frame { animation: none; opacity: 1; }
        }
    </style>
</head>
<body>

    @php
        // ———— FALLBACK UNTUK SEMUA VARIABEL ————
        try {
            $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        } catch (\Exception $e) {
            $unreadMessagesCount = 0;
        }
        try {
            $availableCount = \App\Models\InventoryItem::where('status', 'tersedia')->count();
        } catch (\Exception $e) {
            $availableCount = 0;
        }
        try {
            $maintenanceCount = \App\Models\InventoryItem::where('status', 'perbaikan')->count();
        } catch (\Exception $e) {
            $maintenanceCount = 0;
        }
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
                <a href="/admin/portfolio"><i class="fas fa-images"></i> Portofolio</a>
                <a href="/admin/inventaris" class="active"><i class="fas fa-newspaper"></i> Inventaris</a>

                <div class="nav-label" style="margin-top:12px;">Manajemen</div>
                <a href="/admin/karyawan"><i class="fas fa-users"></i> Karyawan</a>
                <a href="/admin/absensi"><i class="fas fa-clipboard-check"></i> Absensi</a>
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
                        <span class="badge-dash">Website</span>
                        <h1>Inventaris</h1>
                    </div>
                </div>

                <div class="topbar-actions">
                    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>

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

                <!-- Alert -->
                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle text-[#1599d3]"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- ─── STATISTIK 3 KOLOM ─── -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-cubes text-[#1599d3]"></i> Total Barang</div>
                        <div class="stat-value">{{ $articles->total() }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-check-circle text-[#22c55e]"></i> Tersedia</div>
                        <div class="stat-value">{{ $availableCount }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-tools text-[#f59e0b]"></i> Perbaikan</div>
                        <div class="stat-value">{{ $maintenanceCount }}</div>
                    </div>
                </div>

                <!-- ─── FILTER ─── -->
                <div class="filter-frame">
                    <form method="GET" class="filter-grid">
                        <div class="form-group">
                            <label for="search"><i class="fas fa-search"></i> Cari</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Kode, nama, lokasi, atau keterangan">
                        </div>
                        <div class="form-group">
                            <label for="category"><i class="fas fa-tag"></i> Kategori</label>
                            <select name="category" id="category">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="btn-group-filter">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="/admin/inventaris" class="btn-reset">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- ─── TABLE CARD ─── -->
                <div class="card-section">
                    <div class="card-header">
                        <h2><i class="fas fa-list-ul" style="color:#1599d3;margin-right:0.5rem;"></i> Daftar Inventaris</h2>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end;">
                            <a href="/admin/inventaris/create" class="btn-primary">
                                <i class="fas fa-plus"></i> Tambah Inventaris
                            </a>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($articles as $article)
                                    <tr>
                                        <td>
                                            <div class="item-info">
                                                @if ($article->imageUrl())
                                                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="image">
                                                @else
                                                    <div class="image-placeholder">—</div>
                                                @endif
                                                <div class="details">
                                                    <div class="code">{{ $article->inventory_code }}</div>
                                                    <div class="name">{{ $article->name }}</div>
                                                    <div class="note">{{ $article->additional_notes ?: '-' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight:600; font-size:0.75rem;">{{ $article->category }}</div>
                                            <div style="font-size:0.65rem; color:var(--text-muted);">{{ optional($article->procurement_date)->format('d M Y') ?: '-' }}</div>
                                        </td>
                                        <td style="font-weight:800;">{{ $article->quantity }}</td>
                                        <td style="font-weight:600; font-size:0.8rem; color:var(--text-secondary);">{{ $article->condition }}</td>
                                        <td style="font-weight:600; font-size:0.8rem; color:var(--text-secondary);">{{ $article->location ?: '-' }}</td>
                                        <td>
                                            <span class="badge-status
                                                @if($article->status === 'tersedia') badge-tersedia
                                                @elseif($article->status === 'perbaikan') badge-perbaikan
                                                @elseif($article->status === 'hilang') badge-hilang
                                                @endif">
                                                {{ str_replace('_', ' ', $article->status) }}
                                            </span>
                                        </td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            <a href="/admin/inventaris/{{ $article->slug }}/edit" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                            <button type="button" class="btn-delete" onclick="openDeleteModal('{{ $article->slug }}', '{{ $article->name }}')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                            <form id="delete-form-{{ $article->slug }}" action="/admin/inventaris/{{ $article->slug }}" method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="padding:32px 16px;text-align:center;color:var(--text-muted);">
                                            <i class="fas fa-box-open" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3;"></i>
                                            <p style="font-weight:600;">Belum ada inventaris</p>
                                            <p style="font-size:0.85rem;">Tambahkan barang pertama melalui tombol di atas.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrap">
                        {{ $articles->links() }}
                    </div>
                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── MODAL KONFIRMASI HAPUS ─── -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-icon">
                <i class="fas fa-trash-alt"></i>
            </div>
            <div class="modal-title">Konfirmasi Hapus</div>
            <div class="modal-desc" id="deleteModalDesc">
                Apakah Anda yakin ingin menghapus inventaris <strong id="deleteItemName"></strong> secara permanen?
                <span class="sub">Data yang dihapus tidak dapat dikembalikan.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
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

            // ── MODAL KONFIRMASI HAPUS ──
            let deleteSlug = null;
            const deleteModal = document.getElementById('deleteModal');
            const deleteNameSpan = document.getElementById('deleteItemName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

            window.openDeleteModal = function(slug, name) {
                deleteSlug = slug;
                deleteNameSpan.textContent = name;
                deleteModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeleteModal = function() {
                deleteModal.classList.remove('active');
                document.body.style.overflow = '';
                deleteSlug = null;
            };

            confirmDeleteBtn.addEventListener('click', function() {
                if (deleteSlug) {
                    document.getElementById('delete-form-' + deleteSlug).submit();
                }
            });

            // Close modal when clicking overlay
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && deleteModal.classList.contains('active')) {
                    closeDeleteModal();
                }
            });

        })();
    </script>

</body>
</html>
