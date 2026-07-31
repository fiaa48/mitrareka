<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Karyawan - Mitra Reka</title>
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

        /* ─── Main ─── */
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

        /* ─── Stat Cards ─── */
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
            gap: 0.3rem;
        }
        .stat-card .stat-label i { font-size: 0.8rem; }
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
            grid-template-columns: 1fr 180px auto;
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
        .filter-frame .form-group label i { color: #1599d3; font-size: 0.7rem; }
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
            background: var(--bg-card);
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

        /* ─── Table Card ─── */
        .card-section {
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
            .card-section:hover {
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

        /* Tombol aksi */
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

        .btn-deactivate {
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
        .btn-deactivate:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        .btn-activate {
            padding: 0.25rem 0.9rem;
            border-radius: 6px;
            border: 1px solid #22c55e;
            background: transparent;
            font-size: 0.75rem;
            font-weight: 700;
            color: #22c55e;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .btn-activate:hover {
            background: #f0fdf4;
            border-color: #16a34a;
        }

        .btn-delete {
            padding: 0.25rem 0.9rem;
            border-radius: 6px;
            border: 1px solid #dc2626;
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
            background: #fee9e7;
            border-color: #b91c1c;
        }

        .badge-status {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.2rem 0.7rem;
            border-radius: 100px;
            letter-spacing: 0.04em;
            display: inline-block;
        }
        .badge-active {
            background: rgba(21,153,211,0.10);
            color: #0c62a2;
        }
        .badge-inactive {
            background: rgba(239,68,68,0.08);
            color: #b91c1c;
        }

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

        .alert-success {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(21,153,211,0.06);
            border: 1px solid rgba(21,153,211,0.15);
            color: #0f7fb3;
            margin-bottom: 1.25rem;
        }
        .alert-success i { color: #1599d3; }

        /* ─── Info Box ─── */
        .info-box {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            padding: 16px 24px;
            margin-top: 24px;
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 24px;
            font-size: 0.85rem;
            color: var(--text-secondary);
            align-items: center;
        }
        .info-box .step {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1 1 220px;
        }
        .info-box .step i {
            color: #1599d3;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }
        .info-box .step .text {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 2px 6px;
        }
        .info-box .step .text strong {
            color: var(--text-primary);
            font-weight: 700;
        }
        .info-box .step .text .sep {
            color: var(--text-muted);
        }
        .info-box .step .text .highlight {
            color: #1599d3;
            font-weight: 700;
        }

        /* ─── MODAL ─── */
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
        .modal-box .modal-actions .btn-warning {
            background: #f59e0b;
            color: #fff;
        }
        .modal-box .modal-actions .btn-warning:hover {
            background: #d97706;
            transform: scale(1.02);
        }
        .modal-box .modal-actions .btn-success {
            background: #22c55e;
            color: #fff;
        }
        .modal-box .modal-actions .btn-success:hover {
            background: #16a34a;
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
            .content-body { padding: 16px; }
        }

        @media (max-width: 768px) {
            .content-body { padding: 16px; }
            .stat-card .stat-value { font-size: 1.6rem; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
            .card-header { flex-direction: column; align-items: stretch; }
            .card-header h2 { font-size: 0.95rem; }
            .btn-primary { justify-content: center; }
            table { min-width: 520px; }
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
            .info-box {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding: 14px 18px;
            }
            .info-box .step { flex: 1 1 auto; }
            .modal-box { padding: 24px 20px; }
            .action-group {
                display: flex;
                flex-direction: column;
                gap: 6px;
                align-items: stretch;
            }
            .action-group .btn-edit,
            .action-group .btn-deactivate,
            .action-group .btn-activate,
            .action-group .btn-delete {
                text-align: center;
                justify-content: center;
            }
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
        .stat-card:nth-child(4) { animation-delay: 0.16s; }
        .filter-frame { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.18s; }
        .info-box { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.2s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.25s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .filter-frame, .info-box, .card-section { animation: none; opacity: 1; }
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.3rem;
            justify-content: flex-end;
            align-items: center;
        }
        .action-group .btn-edit,
        .action-group .btn-deactivate,
        .action-group .btn-activate,
        .action-group .btn-delete {
            white-space: nowrap;
        }
    </style>
</head>
<body>

    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $totalEmployees = $employees->count();
        $activeCount = $employees->where('is_active', true)->count();
        $inactiveCount = $employees->where('is_active', false)->count();
        $totalAttendance = $employees->sum('attendances_count');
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
                <a href="/admin/inventaris"><i class="fas fa-newspaper"></i> Inventaris</a>

                <div class="nav-label" style="margin-top:12px;">Manajemen</div>
                <a href="/admin/karyawan" class="active"><i class="fas fa-users"></i> Karyawan</a>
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
                        <span class="badge-dash">Admin</span>
                        <h1>Kelola Karyawan</h1>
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

                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-users text-[#1599d3]"></i> Total Karyawan</div>
                        <div class="stat-value">{{ $totalEmployees }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-check-circle text-[#22c55e]"></i> Aktif</div>
                        <div class="stat-value">{{ $activeCount }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-user-slash text-[#f59e0b]"></i> Nonaktif</div>
                        <div class="stat-value">{{ $inactiveCount }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label"><i class="fas fa-clipboard-check text-[#8b5cf6]"></i> Total Absensi</div>
                        <div class="stat-value">{{ $totalAttendance }}</div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="info-box">
                    <div class="step">
                        <i class="fas fa-user-plus"></i>
                        <div class="text">
                            <strong>1.</strong>
                            <span>Tambah karyawan</span>
                            <span class="sep">—</span>
                            <span>isi kode, nama, jabatan, PIN.</span>
                        </div>
                    </div>
                    <div class="step">
                        <i class="fas fa-share-alt"></i>
                        <div class="text">
                            <strong>2.</strong>
                            <span>Berikan akses</span>
                            <span class="sep">—</span>
                            <span>kirim kode karyawan dan PIN ke orang tersebut.</span>
                        </div>
                    </div>
                    <div class="step">
                        <i class="fas fa-qrcode"></i>
                        <div class="text">
                            <strong>3.</strong>
                            <span>Absensi</span>
                            <span class="sep">—</span>
                            <span>karyawan login di</span>
                            <strong class="highlight">/absensi</strong>
                            <span>lalu scan QR dari admin.</span>
                        </div>
                    </div>
                </div>

                <!-- ─── FILTER ─── -->
                <div class="filter-frame">
                    <form method="GET" action="{{ route('karyawan.index') }}" class="filter-grid">
                        <div class="form-group">
                            <label for="search"><i class="fas fa-search"></i> Cari</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Kode, nama, atau jabatan...">
                        </div>
                        <div class="form-group">
                            <label for="status"><i class="fas fa-circle"></i> Status</label>
                            <select name="status" id="status">
                                <option value="">Semua Status</option>
                                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                            </select>
                        </div>
                        <div class="btn-group-filter">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('karyawan.index') }}" class="btn-reset">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- ─── TABLE ─── -->
                <div class="card-section">
                    <div class="card-header">
                        <h2><i class="fas fa-list-ul"></i> Daftar Karyawan</h2>
                        <a href="/admin/karyawan/create" class="btn-primary">
                            <i class="fas fa-plus"></i> Tambah Karyawan
                        </a>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                    <th>Absensi</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td><strong>{{ $employee->employee_code }}</strong></td>
                                        <td>{{ $employee->name }}</td>
                                        <td style="color:var(--text-secondary);">{{ $employee->position ?? '-' }}</td>
                                        <td>
                                            <span class="badge-status {{ $employee->is_active ? 'badge-active' : 'badge-inactive' }}">
                                                {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td style="color:var(--text-secondary);">{{ $employee->attendances_count }} data</td>
                                        <td>
                                            <div class="action-group">
                                                <a href="/admin/karyawan/{{ $employee->id }}/edit" class="btn-edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                @if ($employee->is_active)
                                                    <button type="button" class="btn-deactivate" onclick="openDeactivateModal('{{ $employee->id }}', '{{ $employee->name }}')">
                                                        <i class="fas fa-user-slash"></i> Nonaktifkan
                                                    </button>
                                                    <form id="deactivate-form-{{ $employee->id }}" action="{{ route('karyawan.deactivate', $employee->id) }}" method="POST" style="display:none;">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                @else
                                                    <button type="button" class="btn-activate" onclick="openActivateModal('{{ $employee->id }}', '{{ $employee->name }}')">
                                                        <i class="fas fa-check-circle"></i> Aktifkan
                                                    </button>
                                                    <form id="activate-form-{{ $employee->id }}" action="{{ route('karyawan.activate', $employee->id) }}" method="POST" style="display:none;">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                @endif

                                                <button type="button" class="btn-delete" onclick="openDeleteModal('{{ $employee->id }}', '{{ $employee->name }}')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                                <form id="delete-form-{{ $employee->id }}" action="/admin/karyawan/{{ $employee->id }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding:32px 16px;text-align:center;color:var(--text-muted);">
                                            <i class="fas fa-users" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3;"></i>
                                            <p style="font-weight:600;">Belum ada karyawan</p>
                                            <p style="font-size:0.85rem;">Tambahkan karyawan pertama melalui tombol di atas.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── MODAL NONAKTIFKAN ─── -->
    <div class="modal-overlay" id="deactivateModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#f59e0b;">
                <i class="fas fa-user-slash"></i>
            </div>
            <div class="modal-title">Konfirmasi Nonaktifkan</div>
            <div class="modal-desc" id="deactivateModalDesc">
                Apakah Anda yakin ingin menonaktifkan karyawan <strong id="deactivateEmployeeName"></strong>?
                <span class="sub">Karyawan yang dinonaktifkan tidak dapat login absensi.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeDeactivateModal()">Batal</button>
                <button type="button" class="btn btn-warning" id="confirmDeactivateBtn">
                    <i class="fas fa-user-slash"></i> Nonaktifkan
                </button>
            </div>
        </div>
    </div>

    <!-- ─── MODAL AKTIFKAN ─── -->
    <div class="modal-overlay" id="activateModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#22c55e;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="modal-title">Konfirmasi Aktifkan</div>
            <div class="modal-desc" id="activateModalDesc">
                Apakah Anda yakin ingin mengaktifkan kembali karyawan <strong id="activateEmployeeName"></strong>?
                <span class="sub">Karyawan yang diaktifkan dapat login absensi kembali.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeActivateModal()">Batal</button>
                <button type="button" class="btn btn-success" id="confirmActivateBtn">
                    <i class="fas fa-check-circle"></i> Aktifkan
                </button>
            </div>
        </div>
    </div>

    <!-- ─── MODAL HAPUS ─── -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#dc2626;">
                <i class="fas fa-trash-alt"></i>
            </div>
            <div class="modal-title">Konfirmasi Hapus</div>
            <div class="modal-desc" id="deleteModalDesc">
                Apakah Anda yakin ingin menghapus karyawan <strong id="deleteEmployeeName"></strong> secara permanen?
                <span class="sub">Data absensi yang terkait juga akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.</span>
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

            // ── 3D Tilt effect on table card ──
            const card = document.querySelector('.card-section');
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

            // ── MODAL NONAKTIFKAN ──
            let deactivateId = null;
            const deactivateModal = document.getElementById('deactivateModal');
            const deactivateNameSpan = document.getElementById('deactivateEmployeeName');
            const confirmDeactivateBtn = document.getElementById('confirmDeactivateBtn');

            window.openDeactivateModal = function(id, name) {
                deactivateId = id;
                deactivateNameSpan.textContent = name;
                deactivateModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeactivateModal = function() {
                deactivateModal.classList.remove('active');
                document.body.style.overflow = '';
                deactivateId = null;
            };

            confirmDeactivateBtn.addEventListener('click', function() {
                if (deactivateId) {
                    document.getElementById('deactivate-form-' + deactivateId).submit();
                }
            });

            // ── MODAL AKTIFKAN ──
            let activateId = null;
            const activateModal = document.getElementById('activateModal');
            const activateNameSpan = document.getElementById('activateEmployeeName');
            const confirmActivateBtn = document.getElementById('confirmActivateBtn');

            window.openActivateModal = function(id, name) {
                activateId = id;
                activateNameSpan.textContent = name;
                activateModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeActivateModal = function() {
                activateModal.classList.remove('active');
                document.body.style.overflow = '';
                activateId = null;
            };

            confirmActivateBtn.addEventListener('click', function() {
                if (activateId) {
                    document.getElementById('activate-form-' + activateId).submit();
                }
            });

            // ── MODAL HAPUS ──
            let deleteId = null;
            const deleteModal = document.getElementById('deleteModal');
            const deleteNameSpan = document.getElementById('deleteEmployeeName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

            window.openDeleteModal = function(id, name) {
                deleteId = id;
                deleteNameSpan.textContent = name;
                deleteModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeleteModal = function() {
                deleteModal.classList.remove('active');
                document.body.style.overflow = '';
                deleteId = null;
            };

            confirmDeleteBtn.addEventListener('click', function() {
                if (deleteId) {
                    document.getElementById('delete-form-' + deleteId).submit();
                }
            });

            // Close modals when clicking overlay
            deactivateModal.addEventListener('click', function(e) {
                if (e.target === deactivateModal) {
                    closeDeactivateModal();
                }
            });
            activateModal.addEventListener('click', function(e) {
                if (e.target === activateModal) {
                    closeActivateModal();
                }
            });
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            // Close modals with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (deactivateModal.classList.contains('active')) closeDeactivateModal();
                    if (activateModal.classList.contains('active')) closeActivateModal();
                    if (deleteModal.classList.contains('active')) closeDeleteModal();
                }
            });

        })();
    </script>

</body>
</html>
