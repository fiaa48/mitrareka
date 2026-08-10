@extends('attendance.layout')

@section('title', 'Absen Kantor')

@section('styles')
<style>
    /* ─── Variabel ─── */
    :root {
        --bg-body: #f4f7fb;
        --bg-card: #ffffff;
        --text-primary: #111827;
        --text-secondary: #4b5565;
        --text-muted: #8a99b0;
        --border-color: rgba(0,0,0,0.06);
        --shadow-color: rgba(7,17,61,0.06);
        --shadow-hover: rgba(7,17,61,0.12);
        --radius: 16px;
        --navy: #07113d;
        --blue: #1599d3;
        --orange: #f39a1e;
        --green: #22c55e;
        --red: #ef4444;
    }

    /* ─── Container ─── */
    .office-shell {
        max-width: 620px;
        margin: 0 auto;
        animation: fadeUp 0.5s ease forwards;
        opacity: 0;
    }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* ─── Header ─── */
    .office-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 24px;
    }
    .back-link {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .back-link:hover {
        border-color: var(--blue);
        color: var(--blue);
        background: rgba(21,153,211,0.04);
        transform: translateX(-3px);
        box-shadow: 0 4px 12px rgba(21,153,211,0.08);
    }
    .office-head h1 {
        margin: 0 0 4px;
        font-size: 1.6rem;
        font-weight: 900;
        color: var(--text-primary);
        letter-spacing: -0.02em;
    }
    .office-head p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.5;
    }

    /* ─── Card ─── */
    .card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .office-card {
        padding: 28px 24px;
    }

    /* ─── Permission Gate ─── */
    .permission-card {
        text-align: center;
        padding: 48px 28px;
    }
    .permission-icon {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: rgba(21,153,211,0.08);
        color: var(--blue);
        display: grid;
        place-items: center;
        margin: 0 auto 18px;
        font-size: 2.2rem;
        border: 1px solid rgba(21,153,211,0.10);
        transition: transform 0.3s ease, background 0.3s;
    }
    .permission-card:hover .permission-icon {
        transform: scale(1.04) rotate(-3deg);
        background: rgba(21,153,211,0.12);
    }
    .permission-card h2 {
        font-size: 1.2rem;
        font-weight: 800;
        margin: 0 0 8px;
        color: var(--text-primary);
    }
    .permission-card p {
        max-width: 380px;
        margin: 0 auto;
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.6;
    }
    .permission-list {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin: 20px 0 18px;
        flex-wrap: wrap;
    }
    .permission-list span {
        padding: 8px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--bg-body);
        transition: border-color 0.3s, background 0.3s;
    }
    .permission-list span i {
        color: var(--blue);
        font-size: 0.9rem;
    }
    .permission-list span:hover {
        border-color: var(--blue);
        background: rgba(21,153,211,0.04);
    }

    .btn-scan {
        width: 100%;
        padding: 14px 18px;
        border: none;
        border-radius: 12px;
        background: var(--blue);
        color: #fff;
        font-weight: 800;
        font-size: 0.95rem;
        font-family: inherit;
        box-shadow: 0 4px 14px rgba(21,153,211,0.20);
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-scan:hover:not(:disabled) {
        background: #0f7fb3;
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(21,153,211,0.30);
    }
    .btn-scan:active:not(:disabled) {
        transform: scale(0.97);
    }
    .btn-scan:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-outline {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: transparent;
        color: var(--text-secondary);
        font-weight: 700;
        font-size: 0.85rem;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
    }
    .btn-outline:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
        border-color: var(--blue);
    }
    .btn-outline:active {
        transform: scale(0.97);
    }

    /* ─── Office Start ─── */
    .office-hero {
        text-align: center;
        padding: 4px 8px 20px;
    }
    .office-hero .icon {
        width: 88px;
        height: 88px;
        border-radius: 24px;
        background: rgba(21,153,211,0.06);
        color: var(--blue);
        display: grid;
        place-items: center;
        margin: 0 auto 16px;
        font-size: 2.4rem;
        border: 1px solid rgba(21,153,211,0.10);
        transition: transform 0.3s ease, background 0.3s;
    }
    .office-hero:hover .icon {
        transform: scale(1.04) rotate(-4deg);
        background: rgba(21,153,211,0.10);
    }
    .office-hero h2 {
        font-size: 1.2rem;
        font-weight: 800;
        margin: 0 0 6px;
        color: var(--text-primary);
    }
    .office-hero p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.5;
    }

    /* ─── Info Items ─── */
    .office-info {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        background: var(--bg-card);
        margin-top: 16px;
    }
    .office-info .item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
        transition: background 0.2s;
    }
    .office-info .item:last-child {
        border-bottom: 0;
    }
    .office-info .item:hover {
        background: var(--hover-bg);
    }
    .office-info .item > i {
        color: var(--blue);
        width: 18px;
        padding-top: 2px;
        text-align: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .office-info .copy {
        flex: 1;
        min-width: 0;
    }
    .office-info .copy span {
        display: block;
        color: var(--text-muted);
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .office-info .copy strong {
        display: block;
        margin-top: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.4;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 5px;
        background: var(--green);
        box-shadow: 0 0 0 4px rgba(34,197,94,0.12);
        transition: background 0.3s, box-shadow 0.3s;
    }
    .status-dot.wait {
        background: var(--orange);
        box-shadow: 0 0 0 4px rgba(243,154,30,0.12);
        animation: pulse-dot 1.2s ease-in-out infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
    .status-dot.error {
        background: var(--red);
        box-shadow: 0 0 0 4px rgba(239,68,68,0.12);
    }

    .valid-badge {
        flex-shrink: 0;
        margin-top: 3px;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .valid-badge.pending {
        background: #fef3c7;
        color: #b45309;
        border-color: #fde68a;
    }
    .valid-badge.error {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fca5a5;
    }

    /* ─── Confirm Panel ─── */
    .confirm-panel,
    .result-panel {
        display: none;
    }
    .confirm-panel.active,
    .result-panel.active {
        display: block;
        animation: fadeUp 0.4s ease forwards;
    }

    .confirm-ok {
        text-align: center;
        padding: 0 0 20px;
    }
    .success-mark {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
        font-size: 2.2rem;
        background: #dcfce7;
        color: #16a34a;
        box-shadow: 0 0 0 12px #f0fdf4;
        transition: transform 0.3s ease;
    }
    .confirm-ok:hover .success-mark {
        transform: scale(1.04);
    }
    .confirm-ok h2 {
        font-size: 1.2rem;
        font-weight: 800;
        margin: 0 0 4px;
        color: var(--text-primary);
    }
    .confirm-ok p {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 500;
        line-height: 1.5;
        margin: 6px 0 0;
    }

    .validation-box {
        display: flex;
        gap: 10px;
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        border-radius: 12px;
        padding: 14px 16px;
        margin-top: 16px;
        color: #166534;
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1.5;
        transition: border-color 0.3s, background 0.3s;
    }
    .validation-box i {
        font-size: 1.1rem;
        padding-top: 2px;
        flex-shrink: 0;
        color: #16a34a;
    }
    .validation-box.warning {
        border-color: #fde68a;
        background: #fffbeb;
        color: #b45309;
    }
    .validation-box.warning i {
        color: #f59e0b;
    }

    /* ─── Result Panel ─── */
    .result-content {
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 8px 4px 20px;
    }
    .result-graphic {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
        font-size: 2.2rem;
        background: #dcfce7;
        color: #16a34a;
        box-shadow: 0 0 0 12px #f0fdf4;
        transition: transform 0.3s ease;
    }
    .result-graphic.error {
        background: #fee2e2;
        color: #dc2626;
        box-shadow: 0 0 0 12px #fef2f2;
    }
    .result-content h2 {
        font-size: 1.2rem;
        font-weight: 800;
        margin: 0 0 6px;
        color: var(--text-primary);
    }
    .result-content > p {
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.5;
        margin: 0 auto;
        max-width: 320px;
    }

    .result-detail {
        margin-top: 18px;
        text-align: left;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        background: var(--bg-card);
    }
    .result-detail div {
        display: flex;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1.4;
        transition: background 0.2s;
    }
    .result-detail div:last-child {
        border-bottom: 0;
    }
    .result-detail div:hover {
        background: var(--hover-bg);
    }
    .result-detail i {
        color: var(--blue);
        width: 18px;
        padding-top: 2px;
        flex-shrink: 0;
        text-align: center;
    }
    .result-detail span {
        flex: 1;
        color: var(--text-secondary);
    }
    .result-detail strong {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.85rem;
    }
    .result-detail strong.danger {
        color: var(--red);
    }

    .result-note {
        margin-top: 16px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1.5;
        text-align: left;
    }
    .result-note strong {
        display: block;
        margin-bottom: 4px;
        font-weight: 800;
    }

    .result-action {
        display: block;
        width: 100%;
        padding: 14px 18px;
        border: none;
        border-radius: 12px;
        background: var(--blue);
        color: #fff;
        font-weight: 800;
        font-size: 0.95rem;
        font-family: inherit;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(21,153,211,0.20);
        transition: all 0.3s ease;
        margin-top: 18px;
    }
    .result-action:hover {
        background: #0f7fb3;
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(21,153,211,0.30);
    }
    .result-action:active {
        transform: scale(0.97);
    }

    /* ─── Scanner ─── */
    .scanner {
        position: fixed;
        inset: 0;
        z-index: 100;
        background: rgba(0,0,0,0.92);
        display: none;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(8px);
    }
    .scanner.active {
        display: flex;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    .scanner-inner {
        width: min(480px, 100%);
        height: 100%;
        max-height: 700px;
        position: relative;
        overflow: hidden;
        background: #000;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.6);
    }
    .scanner video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .scanner-top {
        position: absolute;
        z-index: 3;
        top: 0;
        left: 0;
        right: 0;
        padding: 28px 60px 70px;
        color: #fff;
        text-align: center;
        background: linear-gradient(180deg, rgba(0,0,0,0.7), transparent);
        pointer-events: none;
    }
    .scanner-top h2 {
        font-size: 1.1rem;
        font-weight: 800;
        margin: 0 0 6px;
        letter-spacing: 0.02em;
    }
    .scanner-top p {
        font-size: 0.85rem;
        margin: 0;
        opacity: 0.8;
        font-weight: 500;
        line-height: 1.4;
    }

    .scanner-back {
        position: absolute;
        z-index: 4;
        top: 18px;
        left: 16px;
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 1.2rem;
        cursor: pointer;
        transition: background 0.3s, transform 0.3s;
        display: grid;
        place-items: center;
        backdrop-filter: blur(4px);
    }
    .scanner-back:hover {
        background: rgba(255,255,255,0.25);
        transform: scale(1.05);
    }

    .scanner-mask {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 50%;
        width: min(72vw, 280px);
        aspect-ratio: 1;
        transform: translate(-50%, -50%);
        box-shadow: 0 0 0 100vmax rgba(0,0,0,0.6);
        pointer-events: none;
        border-radius: 12px;
    }
    .scan-corner {
        position: absolute;
        width: 32px;
        height: 32px;
        border-color: #4ade80;
        border-style: solid;
        filter: drop-shadow(0 0 6px rgba(74,222,128,0.3));
    }
    .scan-corner.tl { top: 0; left: 0; border-width: 4px 0 0 4px; border-radius: 8px 0 0 0; }
    .scan-corner.tr { top: 0; right: 0; border-width: 4px 4px 0 0; border-radius: 0 8px 0 0; }
    .scan-corner.bl { bottom: 0; left: 0; border-width: 0 0 4px 4px; border-radius: 0 0 0 8px; }
    .scan-corner.br { bottom: 0; right: 0; border-width: 0 4px 4px 0; border-radius: 0 0 8px 0; }

    .scan-line {
        position: absolute;
        left: 12px;
        right: 12px;
        top: 16px;
        height: 2px;
        background: #4ade80;
        box-shadow: 0 0 12px 2px rgba(74,222,128,0.4);
        animation: scan-line 2.2s ease-in-out infinite;
        border-radius: 2px;
    }
    @keyframes scan-line {
        50% { transform: translateY(min(calc(100% - 32px), 240px)); }
    }

    .scanner-status {
        position: absolute;
        z-index: 3;
        bottom: 88px;
        left: 50%;
        transform: translateX(-50%);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(0,0,0,0.4);
        padding: 6px 14px;
        border-radius: 100px;
        backdrop-filter: blur(4px);
    }
    .scanner-status:before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 4px rgba(74,222,128,0.2);
        animation: pulse-dot 1.2s ease-in-out infinite;
    }

    .scanner-foot {
        position: absolute;
        z-index: 3;
        bottom: 28px;
        left: 24px;
        right: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255,255,255,0.7);
        font-size: 0.8rem;
        font-weight: 500;
        line-height: 1.4;
    }
    .scanner-foot i {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        color: #4ade80;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    /* ─── Responsive ─── */
    @media (max-width: 820px) {
        .office-shell {
            max-width: 480px;
        }
        .office-card {
            padding: 22px 18px;
        }
        .office-head h1 {
            font-size: 1.3rem;
        }
        .scanner-inner {
            border-radius: 0;
            max-height: 100%;
        }
        .scanner-mask {
            width: min(76vw, 260px);
        }
        .scanner-foot {
            bottom: 20px;
            left: 16px;
            right: 16px;
            font-size: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .office-card {
            padding: 18px 14px;
        }
        .permission-card {
            padding: 36px 18px;
        }
        .permission-icon {
            width: 64px;
            height: 64px;
            font-size: 1.8rem;
        }
        .office-hero .icon {
            width: 68px;
            height: 68px;
            font-size: 1.8rem;
        }
        .office-info .item {
            padding: 12px 14px;
        }
        .office-info .copy strong {
            font-size: 0.8rem;
        }
        .result-graphic,
        .success-mark {
            width: 64px;
            height: 64px;
            font-size: 1.8rem;
        }
        .scan-corner {
            width: 24px;
            height: 24px;
        }
        .scan-line {
            left: 8px;
            right: 8px;
            top: 12px;
        }
        @keyframes scan-line {
            50% { transform: translateY(min(calc(100% - 24px), 180px)); }
        }
        .scanner-top {
            padding: 20px 40px 50px;
        }
        .scanner-top h2 {
            font-size: 0.95rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
        .scan-line {
            animation: none !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $action = ! $todayAttendance?->check_in_at ? 'check_in' : (! $todayAttendance?->check_out_at ? 'check_out' : null);
    $actionLabel = $action === 'check_out' ? 'Absen Pulang' : 'Absen Masuk';
    $actionIcon = $action === 'check_out' ? 'fa-right-from-bracket' : 'fa-right-to-bracket';
@endphp

<div class="office-shell">
    <!-- Header -->
    <header class="office-head">
        <a class="back-link" href="{{ route('attendance.method') }}" aria-label="Kembali">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1>Absen Kantor</h1>
            <p>Pindai QR Code yang tersedia di area kantor untuk mencatat kehadiran.</p>
        </div>
    </header>

    <!-- Permission Gate -->
    <section class="card office-card permission-card" id="permissionGate">
        <div class="permission-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h2>Menyiapkan Absensi</h2>
        <p id="permissionText">Izinkan kamera dan lokasi agar absensi kantor dapat dilakukan dengan aman.</p>
        <div class="permission-list">
            <span><i class="fa-solid fa-camera"></i> Kamera</span>
            <span><i class="fa-solid fa-location-dot"></i> Lokasi GPS</span>
        </div>
        <button class="btn-scan" id="retryPermission">
            <i class="fa-solid fa-rotate-right"></i> Coba Lagi
        </button>
    </section>

    <!-- Office Start -->
    <section class="card office-card" id="officeStart" hidden>
        <div class="office-hero">
            <div class="icon">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h2>Scan QR Code Kantor</h2>
            <p>Kamera akan digunakan untuk memindai QR Code yang telah dicetak oleh admin.</p>
        </div>

        <div class="office-info">
            <div class="item">
                <i class="fa-solid fa-location-dot"></i>
                <div class="copy">
                    <span>Lokasi GPS</span>
                    <strong id="gpsInfo">Mendeteksi lokasi...</strong>
                </div>
                <span class="status-dot wait" id="gpsDot"></span>
            </div>
            <div class="item">
                <i class="fa-regular fa-clock"></i>
                <div class="copy">
                    <span>Waktu Server</span>
                    <strong id="serverTime">-</strong>
                </div>
            </div>
            <div class="item">
                <i class="fa-solid fa-shield-halved"></i>
                <div class="copy">
                    <span>Status Absensi</span>
                    <strong>{{ $action ? 'Siap untuk '.$actionLabel : 'Absensi hari ini sudah lengkap' }}</strong>
                </div>
            </div>
        </div>

        <button class="btn-scan" id="startScan" {{ $action ? '' : 'disabled' }}>
            <i class="fa-solid fa-camera"></i> Mulai Scan QR Code
        </button>
    </section>

    <!-- Confirm Panel -->
    <section class="confirm-panel" id="confirmPanel">
        <div class="card office-card">
            <div class="confirm-ok">
                <div class="success-mark">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h2>QR Code Berhasil Dipindai</h2>
                <p>Periksa kembali detail absensi sebelum melanjutkan.</p>
            </div>

            <div class="office-info">
                <div class="item">
                    <i class="fa-solid fa-building"></i>
                    <div class="copy">
                        <span>Lokasi Kantor</span>
                        <strong>Menunggu validasi QR Code</strong>
                    </div>
                    <span class="valid-badge pending">DIPERIKSA</span>
                </div>
                <div class="item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div class="copy">
                        <span>Lokasi Anda</span>
                        <strong id="confirmGps">GPS terdeteksi</strong>
                    </div>
                    <span class="valid-badge pending">DIPERIKSA</span>
                </div>
                <div class="item">
                    <i class="fa-regular fa-clock"></i>
                    <div class="copy">
                        <span>Waktu Server</span>
                        <strong id="confirmTime">-</strong>
                    </div>
                </div>
                <div class="item">
                    <i class="fa-regular fa-calendar"></i>
                    <div class="copy">
                        <span>Jenis Absensi</span>
                        <strong>{{ $actionLabel }}</strong>
                    </div>
                </div>
            </div>

            <div class="validation-box">
                <i class="fa-solid fa-shield-heart"></i>
                <div>QR Code dipindai langsung melalui kamera. Sistem akan memvalidasi QR, lokasi GPS, dan jadwal saat dikonfirmasi.</div>
            </div>

            <button class="btn-scan" id="confirmAttendance">
                <i class="fa-solid fa-shield-check"></i> Konfirmasi {{ $actionLabel }}
            </button>
            <button class="btn-outline" id="scanAgain">
                <i class="fa-solid fa-rotate-left"></i> Scan Ulang
            </button>
        </div>
    </section>

    <!-- Result Panel -->
    <section class="result-panel" id="resultPanel"></section>
</div>

<!-- Scanner -->
<div class="scanner" id="scanner" aria-hidden="true">
    <div class="scanner-inner">
        <video id="qrVideo" playsinline></video>

        <div class="scanner-top">
            <h2>Scan QR Code</h2>
            <p>Arahkan kamera ke QR Code di area kantor</p>
        </div>

        <button class="scanner-back" id="closeScanner" aria-label="Tutup scanner">
            <i class="fa-solid fa-arrow-left"></i>
        </button>

        <div class="scanner-mask">
            <span class="scan-corner tl"></span>
            <span class="scan-corner tr"></span>
            <span class="scan-corner bl"></span>
            <span class="scan-corner br"></span>
            <span class="scan-line"></span>
        </div>

        <div class="scanner-status">Scanner siap digunakan</div>

        <div class="scanner-foot">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Pastikan QR Code berada di dalam kotak dan terlihat jelas.</span>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const action = @json($action);
    const scanner = document.getElementById('scanner');
    const video = document.getElementById('qrVideo');
    const officeStart = document.getElementById('officeStart');
    const confirmPanel = document.getElementById('confirmPanel');
    const resultPanel = document.getElementById('resultPanel');
    let stream = null;
    let position = null;
    let scannedToken = null;

    // ── Server Clock ──
    const serverStartedAt = @json(now('Asia/Jakarta')->timestamp * 1000);
    const clientStartedAt = Date.now();

    function updateClock() {
        const now = new Date(serverStartedAt + (Date.now() - clientStartedAt));
        const time = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }) + ' WIB';
        document.getElementById('serverTime').textContent = time;
        document.getElementById('confirmTime').textContent = time;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── GPS ──
    function getLocation() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                return reject(new Error('Browser tidak mendukung GPS untuk absensi kantor.'));
            }
            navigator.geolocation.getCurrentPosition(
                (p) => {
                    position = p;
                    const label = 'GPS aktif, akurasi +/- ' + Math.round(p.coords.accuracy) + ' meter';
                    document.getElementById('gpsInfo').textContent = label;
                    document.getElementById('confirmGps').textContent = label;
                    document.getElementById('gpsDot').classList.remove('wait');
                    resolve(p);
                },
                () => {
                    reject(new Error('Akses lokasi diperlukan. Aktifkan GPS lalu coba lagi.'));
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        });
    }

    // ── Camera Permission ──
    async function requestCameraPermission() {
        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
            throw new Error('Kamera memerlukan koneksi HTTPS. Buka aplikasi melalui HTTPS untuk melakukan absensi.');
        }
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: 'environment' } },
            audio: false
        });
        stream.getTracks().forEach(track => track.stop());
    }

    // ── Permission Gate ──
    const permissionGate = document.getElementById('permissionGate');
    const permissionText = document.getElementById('permissionText');

    async function requestPermissions() {
        permissionText.textContent = 'Mohon izinkan akses kamera dan lokasi pada dialog browser yang muncul.';
        try {
            await Promise.all([getLocation(), requestCameraPermission()]);
            permissionGate.hidden = true;
            officeStart.hidden = false;
        } catch (error) {
            stopCamera();
            officeStart.hidden = true;
            permissionGate.hidden = false;
            permissionText.textContent = 'Kamera dan lokasi GPS wajib diaktifkan untuk melakukan absensi. Periksa izin situs di browser, lalu tekan Coba Lagi.';
        }
    }

    document.getElementById('retryPermission').addEventListener('click', requestPermissions);

    // ── Helpers ──
    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        scanner.classList.remove('active');
        scanner.setAttribute('aria-hidden', 'true');
        if (video.srcObject) {
            video.srcObject = null;
        }
    }

    function hidePanels() {
        officeStart.style.display = 'none';
        confirmPanel.classList.remove('active');
        resultPanel.classList.remove('active');
    }

    function errorType(message) {
        if (message.includes('QR absensi tidak valid')) {
            return ['QR Code Tidak Valid', 'fa-qrcode', 'Pastikan QR Code yang dipindai adalah QR Code kantor yang aktif.'];
        }
        if (message.includes('di luar radius')) {
            return ['Anda di Luar Area Kantor', 'fa-location-dot', 'Absensi kantor hanya dapat dilakukan dari area kantor yang ditentukan.'];
        }
        if (message.includes('Jam') || message.includes('jam')) {
            return ['Waktu Absensi Tidak Tersedia', 'fa-clock', 'Periksa kembali jadwal absensi, lalu coba pada waktu yang diperbolehkan.'];
        }
        return ['Absensi Belum Dapat Diproses', 'fa-circle-exclamation', 'Silakan periksa kembali data absensi Anda lalu coba lagi.'];
    }

    function showResult(kind, message, detail = '') {
        const isSuccess = kind === 'success';
        const [title, icon, advice] = isSuccess
            ? [action === 'check_in' ? 'Absen Masuk Berhasil' : 'Absen Pulang Berhasil', 'fa-clipboard-check', 'Absensi Anda telah berhasil dicatat oleh sistem.']
            : errorType(message);

        hidePanels();
        resultPanel.innerHTML = `
            <div class="card office-card">
                <div class="result-content">
                    <div class="result-graphic ${isSuccess ? '' : 'error'}">
                        <i class="fa-solid ${icon}"></i>
                    </div>
                    <h2>${title}</h2>
                    <p>${isSuccess ? message : advice}</p>
                    <div class="result-detail">
                        <div><i class="fa-regular fa-clock"></i><span>Waktu Server</span><strong>${document.getElementById('serverTime').textContent}</strong></div>
                        <div><i class="fa-regular fa-calendar"></i><span>Jenis Absensi</span><strong>${action === 'check_in' ? 'Absen Masuk' : 'Absen Pulang'}</strong></div>
                        ${detail ? `<div><i class="fa-solid fa-location-dot"></i><span>Informasi Lokasi</span><strong class="danger">${detail}</strong></div>` : ''}
                    </div>
                    ${isSuccess ? '' : `<div class="result-note"><strong><i class="fa-solid fa-circle-exclamation"></i> Perhatian</strong>${message}</div>`}
                </div>
                <a class="result-action" href="${isSuccess ? '{{ route('attendance.dashboard') }}' : '{{ route('attendance.office') }}'}">
                    <i class="fa-solid ${isSuccess ? 'fa-check' : 'fa-rotate-left'}"></i> ${isSuccess ? 'Selesai' : 'Coba Lagi'}
                </a>
            </div>
        `;
        resultPanel.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // ── Start Scan ──
    document.getElementById('startScan').addEventListener('click', async () => {
        try {
            if (!window.isSecureContext) {
                throw new Error('Kamera memerlukan koneksi HTTPS. Buka aplikasi melalui HTTPS untuk melakukan scan.');
            }
            if (!('BarcodeDetector' in window)) {
                throw new Error('Scanner QR belum didukung browser ini. Gunakan Chrome versi terbaru pada ponsel.');
            }

            await getLocation();

            const detector = new BarcodeDetector({ formats: ['qr_code'] });
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } }
            });
            video.srcObject = stream;
            scanner.classList.add('active');
            scanner.setAttribute('aria-hidden', 'false');
            await video.play();

            const scan = async () => {
                if (!stream) return;
                try {
                    const codes = await detector.detect(video);
                    if (codes.length > 0) {
                        scannedToken = codes[0].rawValue;
                        stopCamera();
                        officeStart.style.display = 'none';
                        confirmPanel.classList.add('active');
                        return;
                    }
                } catch (_) { /* ignore */ }
                requestAnimationFrame(scan);
            };
            scan();
        } catch (error) {
            stopCamera();
            showResult('error', error.message);
        }
    });

    // ── Close Scanner ──
    document.getElementById('closeScanner').addEventListener('click', stopCamera);

    // ── Scan Again ──
    document.getElementById('scanAgain').addEventListener('click', () => {
        confirmPanel.classList.remove('active');
        officeStart.style.display = 'block';
        document.getElementById('startScan').click();
    });

    // ── Confirm Attendance ──
    document.getElementById('confirmAttendance').addEventListener('click', async function () {
        const button = this;
        try {
            const p = position ?? await getLocation();
            button.disabled = true;
            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memvalidasi...';

            const body = new FormData();
            body.append('qr_token', scannedToken);
            body.append('action', action);
            body.append('latitude', p.coords.latitude);
            body.append('longitude', p.coords.longitude);
            body.append('accuracy', Math.round(p.coords.accuracy));

            const response = await fetch('/absensi', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: body
            });
            const data = await response.json();

            if (!response.ok) {
                throw Object.assign(new Error(data.message ?? 'Absensi gagal divalidasi.'), { distance: data.distance });
            }

            showResult('success', `${data.message} Tercatat pukul ${data.time} WIB.`);
        } catch (error) {
            showResult('error', error.message, error.distance ? 'Jarak ' + error.distance + ' meter' : '');
        } finally {
            if (document.body.contains(button)) {
                button.disabled = false;
                button.innerHTML = '<i class="fa-solid fa-shield-check"></i> Konfirmasi {{ $actionLabel }}';
            }
        }
    });

    // ── Start ──
    requestPermissions();
});
</script>
@endsection
