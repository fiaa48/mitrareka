<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Absensi - Mitra Reka</title>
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
            --qr-overlay: rgba(7,17,61,0.85);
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
            --qr-overlay: rgba(7,17,61,0.92);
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
        }
        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            margin-top: 2px;
            line-height: 1.1;
            color: var(--text-primary);
        }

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
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-header h2 i { color: #1599d3; }

        /* ─── Info Box (Alur Absensi) ─── */
        .info-box {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            padding: 20px 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px 30px;
            transition: background 0.3s, border-color 0.3s;
        }
        .info-box .step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            flex: 1 1 180px;
        }
        .info-box .step i {
            color: #1599d3;
            font-size: 1.3rem;
            margin-top: 2px;
            width: 28px;
            text-align: center;
            flex-shrink: 0;
        }
        .info-box .step .text {
            display: flex;
            flex-direction: column;
        }
        .info-box .step .text .label {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }
        .info-box .step .text .desc {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-top: 2px;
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
        }
        .badge-present {
            background: rgba(21,153,211,0.10);
            color: #0c62a2;
        }
        .badge-late {
            background: rgba(245,158,11,0.12);
            color: #b45309;
        }
        .badge-checked-out {
            background: rgba(59,130,246,0.12);
            color: #1d4ed8;
        }
        .badge-missing {
            background: rgba(239,68,68,0.10);
            color: #b91c1c;
        }

        /* ─── QR Card ─── */
        .qr-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 24px;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background 0.3s, border-color 0.3s;
        }
        .qr-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px var(--shadow-color);
        }
        .qr-card .qr-image {
            position: relative;
            margin-top: 12px;
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid var(--border-color);
            background: #fff;
            padding: 8px;
            max-width: 350px;
            margin-left: auto;
            margin-right: auto;
        }
        .qr-card .qr-image img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: contain;
            display: block;
        }
        .qr-card .qr-image .overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(7,17,61,0.6);
            backdrop-filter: blur(4px);
            border-radius: var(--radius);
        }
        .qr-card .qr-image .overlay span {
            background: #dc2626;
            color: #fff;
            padding: 0.3rem 1.2rem;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .qr-card .token-box {
            margin-top: 12px;
            background: var(--bg-body);
            border-radius: var(--radius);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            transition: background 0.3s;
        }
        .qr-card .token-box .token {
            font-size: 1.2rem;
            font-weight: 800;
            font-family: monospace;
            letter-spacing: 0.04em;
            color: var(--text-primary);
            word-break: break-all;
        }
        .qr-card .token-box .copy-btn {
            flex-shrink: 0;
            padding: 0.3rem 0.9rem;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s;
        }
        .qr-card .token-box .copy-btn:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
        }
        .qr-card .expiry {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 8px;
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        .qr-card .expiry .status {
            font-weight: 700;
        }
        .qr-card .progress-bar {
            margin-top: 6px;
            height: 4px;
            width: 100%;
            border-radius: 10px;
            background: var(--border-color);
            overflow: hidden;
        }
        .qr-card .progress-bar .fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .qr-card .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 12px;
        }
        .qr-card .btn-group .btn {
            padding: 0.5rem 0.8rem;
            border-radius: var(--radius);
            font-size: 0.75rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            font-family: inherit;
        }
        .qr-card .btn-group .btn-outline {
            background: transparent;
            color: #0c62a2;
            border: 1px solid #0c62a2;
        }
        .qr-card .btn-group .btn-outline:hover {
            background: rgba(21,153,211,0.06);
        }
        .qr-card .btn-group .btn-primary {
            background: #0c62a2;
            color: #fff;
        }
        .qr-card .btn-group .btn-primary:hover {
            background: #0a4f8a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(12,98,162,0.2);
        }
        .qr-card select {
            width: 100%;
            padding: 0.6rem 1rem;
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .qr-card select:focus {
            border-color: #1599d3;
            outline: none;
        }
        .qr-card .no-token {
            margin-top: 12px;
            padding: 12px 16px;
            border-radius: var(--radius);
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .qr-card .no-token .btn-generate {
            margin-top: 8px;
            padding: 0.5rem 1.2rem;
            border-radius: var(--radius);
            border: none;
            background: #0c62a2;
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .qr-card .no-token .btn-generate:hover {
            background: #0a4f8a;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(21,153,211,0.06);
            border: 1px solid rgba(21,153,211,0.15);
            color: #0f7fb3;
            margin-bottom: 1.25rem;
        }
        .alert-success i { color: #1599d3; }

        /* ─── Modal QR ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: var(--qr-overlay);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .modal-overlay.active { display: flex; }

        .modal-box {
            background: var(--bg-card);
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            padding: 2rem;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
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
            font-size: 1.2rem;
            font-weight: 900;
            color: var(--text-primary);
        }
        .modal-header .close-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
        }
        .modal-header .close-btn:hover { color: var(--text-primary); transform: rotate(90deg); }
        .modal-box .qr-img {
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            padding: 12px;
            background: #fff;
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: contain;
        }
        .modal-box .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 16px;
        }
        .modal-box .info-grid .info-item {
            background: var(--bg-body);
            border-radius: var(--radius);
            padding: 12px 16px;
            text-align: center;
        }
        .modal-box .info-grid .info-item .label {
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
        }
        .modal-box .info-grid .info-item .value {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-top: 4px;
            word-break: break-all;
        }
        .modal-box .info-grid .info-item .copy-modal {
            margin-top: 4px;
            padding: 0.2rem 0.8rem;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s;
        }
        .modal-box .info-grid .info-item .copy-modal:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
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
            .stat-card .stat-value { font-size: 1.6rem; }
            .card-header { flex-direction: column; align-items: stretch; }
            .card-header h2 { font-size: 0.95rem; }
            table { min-width: 520px; }
            td, th { padding: 10px 12px; }
            .info-box { flex-direction: column; gap: 16px; }
            .modal-box { padding: 1.25rem; }
            .modal-box .info-grid { grid-template-columns: 1fr; }
            .qr-card .btn-group { grid-template-columns: 1fr; }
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
        .info-box { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.2s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.25s; }
        .qr-card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.3s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .info-box, .card-section, .qr-card { animation: none; opacity: 1; }
        }
    </style>
</head>
<body>

    @php
        $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));

        // Data dummy jika tidak ada dari controller
        if (!isset($stats)) {
            $stats = ['present' => 12, 'late' => 3, 'checked_out' => 8, 'missing' => 5];
        }
        if (!isset($attendances)) {
            $attendances = collect();
        }
        if (!isset($attendanceRows)) {
            $attendanceRows = $attendances->map(fn ($attendance) => [
                'employee' => $attendance->employee,
                'attendance' => $attendance,
                'workLocation' => $attendance->workLocation,
                'check_in_at' => $attendance->check_in_at,
                'check_out_at' => $attendance->check_out_at,
                'status' => $attendance->check_out_at ? 'checked_out' : $attendance->status,
            ]);
        }
        if (!isset($employeesCount)) {
            $employeesCount = 20;
        }
        if (!isset($selectedDate)) {
            $selectedDate = \Carbon\Carbon::today();
        }
        if (!isset($locations) || $locations->isEmpty()) {
            $locations = collect([
                (object) [
                    'id' => 1,
                    'name' => 'Kantor Pusat',
                    'address' => 'Jl. Sudirman No. 123, Jakarta',
                    'qrTokens' => collect([
                        (object) [
                            'token' => 'MR-ABS-001-' . now()->timestamp,
                            'expires_at' => now()->addHours(2),
                        ]
                    ])
                ],
                (object) [
                    'id' => 2,
                    'name' => 'Gudang Logistik',
                    'address' => 'Jl. Raya Bekasi KM 12, Bekasi',
                    'qrTokens' => collect([
                        (object) [
                            'token' => 'MR-ABS-002-' . now()->timestamp,
                            'expires_at' => now()->addHours(1),
                        ]
                    ])
                ],
            ]);
        }

        // Ambil lokasi pertama sebagai default
        $defaultLocation = $locations->first();
        $selectedLocationId = request('location', $defaultLocation->id ?? null);

        // Cari lokasi yang dipilih
        $selectedLocation = $locations->where('id', $selectedLocationId)->first() ?? $defaultLocation;

        // Ambil token dari lokasi yang dipilih
        $activeToken = $selectedLocation ? $selectedLocation->qrTokens->first() : null;
        $qrUrl = $activeToken ? 'https://api.qrserver.com/v1/create-qr-code/?size=720x720&data=' . urlencode($activeToken->token) : null;
        $isExpired = $activeToken ? $activeToken->expires_at->isPast() : true;
        $remaining = $activeToken ? now()->diffInMinutes($activeToken->expires_at, false) : 0;
        $progress = $activeToken ? ($remaining > 0 ? min(100, ($remaining / 1440) * 100) : 0) : 0;
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- ─── SIDEBAR OVERLAY (mobile) ─── -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ─── SIDEBAR ─── -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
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
                <a href="/admin/absensi" class="active">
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
                        <span class="badge-dash">Absensi</span>
                        <h1>Monitoring Absensi</h1>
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

                <!-- Alert -->
                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- ── 1. STATISTIK ── -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8"> <!-- jarak bawah lebih besar -->
                    @foreach ([
                        ['label' => 'Hadir', 'value' => $stats['present'] ?? 0, 'icon' => 'fa-check-circle', 'color' => 'text-emerald-500'],
                        ['label' => 'Terlambat', 'value' => $stats['late'] ?? 0, 'icon' => 'fa-clock', 'color' => 'text-amber-500'],
                        ['label' => 'Sudah Pulang', 'value' => $stats['checked_out'] ?? 0, 'icon' => 'fa-home', 'color' => 'text-blue-500'],
                        ['label' => 'Belum Absen', 'value' => $stats['missing'] ?? 0, 'icon' => 'fa-user-slash', 'color' => 'text-red-400'],
                    ] as $stat)
                        <div class="stat-card">
                            <div class="flex items-center gap-2">
                                <i class="fas {{ $stat['icon'] }} {{ $stat['color'] }} text-lg"></i>
                                <span class="stat-label">{{ $stat['label'] }}</span>
                            </div>
                            <div class="stat-value">{{ $stat['value'] }}</div>
                        </div>
                    @endforeach
                </div>

                <!-- ── 2. ALUR ABSENSI ── -->
                <div class="info-box mb-8"> <!-- jarak bawah lebih besar -->
                    <div class="step">
                        <i class="fas fa-qrcode"></i>
                        <div class="text">
                            <span class="label">1. Admin</span>
                            <span class="desc">Pilih lokasi & tampilkan QR</span>
                        </div>
                    </div>
                    <div class="step">
                        <i class="fas fa-mobile-alt"></i>
                        <div class="text">
                            <span class="label">2. Karyawan</span>
                            <span class="desc">Login di /absensi lewat HP, scan QR</span>
                        </div>
                    </div>
                    <div class="step">
                        <i class="fas fa-check-circle"></i>
                        <div class="text">
                            <span class="label">3. Sistem</span>
                            <span class="desc">Validasi QR + GPS, catat absensi</span>
                        </div>
                    </div>
                </div>

                <!-- ── 3. TABEL + QR ── -->
                <div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-6 mt-8"> <!-- jarak atas lebih besar -->
                    <!-- TABEL ABSENSI -->
                    <div class="card-section">
                        <div class="card-header">
                            <h2><i class="fas fa-list-ul"></i> Absensi Hari Ini</h2>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-[var(--text-secondary)]">{{ $selectedDate->format('d M Y') }}</span>
                                <form action="/admin/absensi" method="GET" class="flex gap-2">
                                    <input type="date" name="date" class="rounded-lg border border-[var(--border-color)] bg-[var(--input-bg)] px-3 py-1.5 text-sm text-[var(--text-primary)] focus:border-[#1599d3] focus:outline-none" value="{{ $selectedDate->toDateString() }}">
                                    <button class="rounded-lg bg-[#07113d] px-4 py-1.5 text-sm font-bold text-white hover:bg-[#1599d3] transition">Lihat</button>
                                </form>
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>Karyawan</th><th>Lokasi</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($attendanceRows as $row)
                                        @php
                                            $status = $row['status'];
                                            $statusLabel = [
                                                'late' => 'Terlambat',
                                                'checked_out' => 'Sudah Pulang',
                                                'missing' => 'Belum Absen',
                                                'present' => 'Hadir',
                                            ][$status] ?? 'Hadir';
                                            $statusClass = [
                                                'late' => 'badge-late',
                                                'checked_out' => 'badge-checked-out',
                                                'missing' => 'badge-missing',
                                                'present' => 'badge-present',
                                            ][$status] ?? 'badge-present';
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $row['employee']->name }}</strong>
                                                <div class="text-xs text-[var(--text-secondary)]">{{ $row['employee']->employee_code }} - {{ $row['employee']->position }}</div>
                                            </td>
                                            <td class="text-[var(--text-secondary)]">{{ $row['workLocation']?->name ?? '-' }}</td>
                                            <td>{{ optional($row['check_in_at'])->format('H:i') ?? '-' }}</td>
                                            <td>{{ optional($row['check_out_at'])->format('H:i') ?? '-' }}</td>
                                            <td><span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="py-8 text-center text-[var(--text-muted)]"><i class="fas fa-calendar-day text-2xl block mb-2 opacity-40"></i>Belum ada absensi hari ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ── QR CARD (1 QR saja) ── -->
                    <div class="qr-card">
                        <h3 class="text-lg font-black flex items-center gap-2">
                            <i class="fas fa-qrcode text-[#1599d3]"></i> QR Absensi
                        </h3>
                        <p class="text-sm text-[var(--text-secondary)] mb-3">Pilih lokasi kerja, lalu scan QR dari HP karyawan.</p>

                        <!-- Pilihan Lokasi -->
                        <form action="/admin/absensi" method="GET" id="locationForm">
                            <input type="hidden" name="date" value="{{ $selectedDate->toDateString() }}">
                            <select name="location" class="w-full p-2.5 rounded-lg border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-primary)] focus:border-[#1599d3] focus:outline-none" onchange="document.getElementById('locationForm').submit()">
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ $selectedLocation && $selectedLocation->id == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        @if ($selectedLocation)
                            <div class="mt-2 text-sm text-[var(--text-secondary)]">
                                <i class="fas fa-map-pin text-[#1599d3]"></i> {{ $selectedLocation->address }}
                            </div>
                        @endif

                        @if ($activeToken)
                            <div class="qr-image">
                                <img src="{{ $qrUrl }}" alt="QR Absensi - {{ $selectedLocation->name ?? '' }}">
                                @if ($isExpired)
                                    <div class="overlay"><span>Kadaluwarsa</span></div>
                                @endif
                            </div>

                            <div class="token-box">
                                <span class="token">{{ $activeToken->token }}</span>
                                <button class="copy-btn copy-token" data-token="{{ $activeToken->token }}">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>

                            <div class="expiry">
                                <span>Berlaku sampai {{ $activeToken->expires_at->format('d M Y H:i') }}</span>
                                <span class="status {{ $isExpired ? 'text-red-500' : ($remaining < 60 ? 'text-amber-500' : 'text-emerald-500') }}">
                                    {{ $isExpired ? 'Kadaluwarsa' : ($remaining < 60 ? 'Hampir habis ('.ceil($remaining).' menit)' : 'Aktif ('.ceil($remaining/60).' jam)') }}
                                </span>
                            </div>

                            <div class="progress-bar">
                                <div class="fill {{ $isExpired ? 'bg-red-500' : ($remaining < 60 ? 'bg-amber-400' : 'bg-emerald-500') }}" style="width: {{ $progress }}%"></div>
                            </div>

                            <div class="btn-group">
                                <button class="btn btn-outline qr-open-btn"
                                    data-qr-src="{{ $qrUrl }}"
                                    data-qr-title="{{ $selectedLocation->name ?? 'Absensi' }}"
                                    data-qr-token="{{ $activeToken->token }}"
                                    data-qr-expires="{{ $activeToken->expires_at->format('d M Y H:i') }}"
                                    data-qr-count="{{ $attendances->where('work_location_id', $selectedLocation->id)->count() }}">
                                    <i class="fas fa-expand"></i> Perbesar QR
                                </button>
                                <form action="/admin/absensi/token" method="POST" class="contents">
                                    @csrf
                                    <input type="hidden" name="work_location_id" value="{{ $selectedLocation->id }}">
                                    <button class="btn btn-primary"><i class="fas fa-sync-alt"></i> Generate Baru</button>
                                </form>
                            </div>
                        @else
                            <div class="no-token">
                                <p><i class="fas fa-exclamation-triangle mr-2"></i>Belum ada token aktif untuk lokasi ini.</p>
                                <form action="/admin/absensi/token" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="work_location_id" value="{{ $selectedLocation->id }}">
                                    <button class="btn-generate"><i class="fas fa-plus-circle mr-1"></i> Generate Token</button>
                                </form>
                            </div>
                        @endif
                    </div>

                </div>

            </div><!-- end content-body -->

        </main>
    </div>

    <!-- ─── MODAL QR ─── -->
    <div class="modal-overlay" id="qrModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-qrcode text-[#1599d3] mr-2"></i>QR Absensi</h2>
                <button class="close-btn" id="modalClose"><i class="fas fa-times"></i></button>
            </div>
            <img id="modalImage" class="qr-img" src="" alt="QR Code">
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Token</div>
                    <div class="value" id="modalToken">—</div>
                    <button class="copy-modal" id="modalCopyToken"><i class="fas fa-copy"></i> Salin</button>
                </div>
                <div class="info-item">
                    <div class="label">Info</div>
                    <div class="value" id="modalExpires">—</div>
                    <div class="text-sm text-[var(--text-muted)]" id="modalCount">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ─── SCRIPTS ─── -->
    <script>
        (function() {
            'use strict';

            // Sidebar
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

            // Dropdowns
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

            // Theme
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

            // QR Modal
            const modal = document.getElementById('qrModal');
            const modalImage = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');
            const modalToken = document.getElementById('modalToken');
            const modalExpires = document.getElementById('modalExpires');
            const modalCount = document.getElementById('modalCount');
            const modalClose = document.getElementById('modalClose');
            const modalCopy = document.getElementById('modalCopyToken');

            function openModal(data) {
                modalImage.src = data.src;
                modalTitle.innerHTML = '<i class="fas fa-qrcode text-[#1599d3] mr-2"></i>QR ' + (data.title || 'Absensi');
                modalToken.textContent = data.token || '—';
                modalExpires.textContent = data.expires || '—';
                modalCount.textContent = data.count || '—';
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = '';
                modalImage.src = '';
            }

            document.querySelectorAll('.qr-open-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    openModal({
                        src: this.dataset.qrSrc || '',
                        title: this.dataset.qrTitle || 'Lokasi Kerja',
                        token: this.dataset.qrToken || '',
                        expires: this.dataset.qrExpires || '',
                        count: this.dataset.qrCount ? 'Jumlah absen: ' + this.dataset.qrCount + ' karyawan' : ''
                    });
                });
            });

            modalClose.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) { if (e.target === this) closeModal(); });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
            });

            // Copy token (modal)
            modalCopy.addEventListener('click', function() {
                const token = modalToken.textContent;
                if (token && token !== '—') copyText(token, this);
            });

            // Copy token (card)
            document.querySelectorAll('.copy-token').forEach(btn => {
                btn.addEventListener('click', function() {
                    const token = this.dataset.token;
                    if (token) copyText(token, this);
                });
            });

            function copyText(text, btn) {
                navigator.clipboard.writeText(text).then(() => {
                    const orig = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                    setTimeout(() => { btn.innerHTML = orig; }, 2000);
                }).catch(() => {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    const orig = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                    setTimeout(() => { btn.innerHTML = orig; }, 2000);
                });
            }

            setInterval(() => {
                if (!document.hidden && !modal.classList.contains('active')) {
                    window.location.reload();
                }
            }, 20000);

        })();
    </script>

</body>
</html>
