@extends('attendance.layout')

@section('title', 'Dashboard Absensi')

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

    /* ─── Header ─── */
    .dash-header {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        padding: 24px 28px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .dash-header:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px var(--shadow-hover);
    }
    .greeting h1 {
        font-size: 1.6rem;
        font-weight: 900;
        margin: 0 0 4px;
        letter-spacing: -0.03em;
        color: var(--text-primary);
    }
    .greeting p {
        margin: 0;
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.95rem;
    }
    .profile-chip {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 14px 6px 6px;
        background: var(--bg-body);
        border-radius: 100px;
        border: 1px solid var(--border-color);
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .profile-chip:hover {
        border-color: var(--blue);
        box-shadow: 0 4px 12px rgba(21,153,211,0.08);
    }
    .profile-chip .mini-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        background: linear-gradient(135deg, #1599d3, #0f7fb3);
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 0.9rem;
        overflow: hidden;
        flex-shrink: 0;
    }
    .profile-chip .mini-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-chip b {
        font-size: 0.85rem;
        display: block;
        color: var(--text-primary);
        font-weight: 700;
    }
    .profile-chip small {
        display: block;
        color: var(--text-muted);
        font-size: 0.7rem;
        font-weight: 500;
        margin-top: 1px;
    }

    /* ─── Stats ─── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        padding: 18px 20px;
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s;
        text-align: center;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
        border-color: var(--blue);
    }
    .stat-card .stat-icon {
        font-size: 1.6rem;
        display: block;
        margin-bottom: 6px;
    }
    .stat-card .stat-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        display: block;
        margin-bottom: 2px;
    }
    .stat-card .stat-value {
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--text-primary);
        line-height: 1.2;
    }
    .stat-card .stat-value .unit {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-left: 2px;
    }

    /* ─── Overview ─── */
    .overview {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    /* ─── Time Card ─── */
    .time-card {
        padding: 24px 22px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .time-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .time-card:after {
        content: "";
        position: absolute;
        width: 128px;
        height: 128px;
        border-radius: 50%;
        right: -45px;
        bottom: -55px;
        background: rgba(21,153,211,0.04);
        pointer-events: none;
    }
    .time-label {
        color: var(--text-muted);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .time-label i {
        color: var(--blue);
    }
    .clock {
        font-size: 2.2rem;
        letter-spacing: -0.04em;
        font-weight: 800;
        margin: 12px 0 6px;
        position: relative;
        z-index: 1;
        color: var(--text-primary);
    }
    .clock i {
        color: var(--blue);
        margin-right: 8px;
        font-size: 1.8rem;
    }
    .date {
        font-size: 0.85rem;
        position: relative;
        z-index: 1;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ─── Status Panel ─── */
    .status-panel {
        padding: 24px 22px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        background: var(--bg-card);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .status-panel:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .panel-heading h2 {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .panel-heading h2 i {
        color: var(--blue);
    }
    .panel-heading span {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--blue);
        background: rgba(21,153,211,0.08);
        padding: 4px 14px;
        border-radius: 100px;
        border: 1px solid rgba(21,153,211,0.10);
    }

    .status-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .status-card {
        padding: 16px;
        border-radius: 12px;
        border: 1px solid #e6eefb;
        background: #f8fbff;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        animation: status-in 0.45s both;
    }
    .status-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }
    .status-card:nth-child(2) { animation-delay: 0.08s; }
    .status-card:nth-child(3) { animation-delay: 0.16s; }
    .status-card.orange {
        background: #fffaf2;
        border-color: #fbe9c5;
    }
    .status-card.green {
        background: #f1fcf6;
        border-color: #d5f3e2;
    }
    .status-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #e5efff;
        color: var(--blue);
        margin-bottom: 12px;
        font-size: 1rem;
    }
    .orange .status-icon {
        background: #fff0d6;
        color: #ed8c00;
    }
    .green .status-icon {
        background: #d9f7e7;
        color: #169652;
    }
    .status-card small {
        color: var(--text-muted);
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        display: block;
    }
    .status-card b {
        display: block;
        margin-top: 4px;
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .status-card span {
        display: block;
        margin-top: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--blue);
    }
    .orange span { color: #d97706; }
    .green span { color: #168a4a; }

    @keyframes status-in {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: none; }
    }

    /* ─── CTA ─── */
    .attendance-cta {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 20px;
        align-items: center;
        padding: 22px 28px;
        margin-bottom: 16px;
        background: linear-gradient(105deg, #fff 0%, #f1f6ff 100%);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .attendance-cta:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .cta-orb {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: #e5efff;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-size: 1.6rem;
        flex-shrink: 0;
        transition: transform 0.3s ease, background 0.3s;
    }
    .attendance-cta:hover .cta-orb {
        transform: scale(1.06) rotate(-4deg);
        background: #d4e6ff;
    }
    .attendance-cta h2 {
        font-size: 1rem;
        margin: 0 0 4px;
        font-weight: 800;
        color: var(--text-primary);
    }
    .attendance-cta p {
        margin: 0;
        font-size: 0.85rem;
        line-height: 1.5;
        color: var(--text-secondary);
    }
    .attendance-cta .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 28px;
        border-radius: 12px;
        border: none;
        background: var(--blue);
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 170px;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(21,153,211,0.20);
    }
    .attendance-cta .btn:hover {
        background: #0f7fb3;
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(21,153,211,0.30);
    }
    .attendance-cta .btn:active { transform: scale(0.96); }

    /* ─── Info ─── */
    .info-box {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 16px 20px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: border-color 0.3s, box-shadow 0.3s;
        font-size: 0.85rem;
    }
    .info-box:hover {
        border-color: var(--blue);
        box-shadow: 0 4px 16px var(--shadow-hover);
    }
    .info-box i {
        color: var(--blue);
        font-size: 1.2rem;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .info-box b {
        display: block;
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.85rem;
    }
    .info-box p {
        margin: 4px 0 0;
        color: var(--text-secondary);
        line-height: 1.5;
        font-weight: 500;
    }

    /* ─── Responsive ─── */
    @media (max-width: 1024px) {
        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .overview {
            grid-template-columns: 1fr;
        }
        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dash-header {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
            padding: 18px 16px;
        }
        .profile-chip {
            align-self: center;
        }
        .greeting h1 {
            font-size: 1.3rem;
        }
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .stat-card .stat-value {
            font-size: 1.4rem;
        }
        .overview {
            gap: 14px;
        }
        .status-grid {
            grid-template-columns: 1fr;
        }
        .status-panel {
            padding: 16px;
        }
        .time-card {
            padding: 18px;
        }
        .clock {
            font-size: 1.8rem;
        }
        .attendance-cta {
            grid-template-columns: auto 1fr;
            padding: 18px 20px;
            gap: 14px;
        }
        .attendance-cta .btn {
            grid-column: 1 / -1;
            width: 100%;
            min-width: unset;
        }
        .cta-orb {
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
        }
        .attendance-cta h2 {
            font-size: 0.9rem;
        }
        .info-box {
            padding: 14px 16px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-card {
            padding: 14px 12px;
        }
        .stat-card .stat-value {
            font-size: 1.2rem;
        }
        .stat-card .stat-icon {
            font-size: 1.2rem;
        }
        .clock {
            font-size: 1.5rem;
        }
        .clock i {
            font-size: 1.3rem;
        }
        .panel-heading {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* ─── Animasi ─── */
    .dash-header,
    .stat-card,
    .time-card,
    .status-panel,
    .attendance-cta,
    .info-box {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .dash-header { animation-delay: 0.04s; }
    .stat-card:nth-child(1) { animation-delay: 0.08s; }
    .stat-card:nth-child(2) { animation-delay: 0.12s; }
    .stat-card:nth-child(3) { animation-delay: 0.16s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }
    .time-card { animation-delay: 0.24s; }
    .status-panel { animation-delay: 0.28s; }
    .attendance-cta { animation-delay: 0.32s; }
    .info-box { animation-delay: 0.36s; }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .dash-header,
        .stat-card,
        .time-card,
        .status-panel,
        .attendance-cta,
        .info-box {
            animation: none;
            opacity: 1;
        }
    }
</style>
@endsection

@section('content')
@php
    $employee = $employee ?? auth()->guard('employee')->user() ?? auth()->user();
    $todayAttendance = $todayAttendance ?? null;
    $totalKehadiran = $employee->attendances()->count() ?? 0;
    $hadirBulanIni = $employee->attendances()
        ->whereMonth('attendance_date', now('Asia/Jakarta')->month)
        ->whereYear('attendance_date', now('Asia/Jakarta')->year)
        ->count() ?? 0;
    $terlambatBulanIni = $employee->attendances()
        ->whereMonth('attendance_date', now('Asia/Jakarta')->month)
        ->whereYear('attendance_date', now('Asia/Jakarta')->year)
        ->where('status', 'late')
        ->count() ?? 0;
    $hadirHariIni = $todayAttendance ? 1 : 0;
@endphp

<!-- Header -->
<header class="dash-header">
    <div class="greeting">
        <h1>Halo, {{ $employee->name ?? 'Karyawan' }} 👋</h1>
        <p>Semangat bekerja hari ini. Yuk, buat hari ini produktif!</p>
    </div>
    <div class="profile-chip">
        @if(isset($employee->photo_path) && $employee->photo_path)
            <div class="mini-avatar">
                <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto {{ $employee->name }}">
            </div>
        @else
            <div class="mini-avatar">{{ strtoupper(substr($employee->name ?? 'K', 0, 1)) }}</div>
        @endif
        <div>
            <b>{{ $employee->name ?? 'Karyawan' }}</b>
            <small>{{ $employee->position ?? 'Karyawan' }}</small>
        </div>
    </div>
</header>

<!-- Statistik -->
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--blue);"><i class="fa-regular fa-calendar-check"></i></span>
        <span class="stat-label">Total Kehadiran</span>
        <div class="stat-value">{{ $totalKehadiran }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--green);"><i class="fa-regular fa-circle-check"></i></span>
        <span class="stat-label">Hadir Bulan Ini</span>
        <div class="stat-value">{{ $hadirBulanIni }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--orange);"><i class="fa-regular fa-clock"></i></span>
        <span class="stat-label">Terlambat</span>
        <div class="stat-value">{{ $terlambatBulanIni }}</div>
    </div>
    {{-- <div class="stat-card">
        <span class="stat-icon" style="color:var(--red);"><i class="fa-regular fa-circle-xmark"></i></span>
        <span class="stat-label">Belum Hadir</span>
        <div class="stat-value">{{ max(0, now('Asia/Jakarta')->day - $hadirHariIni) }}</div>
    </div> --}}
</div>

<!-- Overview -->
<section class="overview">
    <!-- Time Card -->
    <article class="time-card">
        <div class="time-label">
            <i class="fa-regular fa-clock"></i> Waktu Sekarang
        </div>
        <div id="clock" class="clock">
            <i class="fa-regular fa-clock"></i> <span id="clockDisplay">--:--:--</span>
        </div>
        <div id="date" class="date muted"></div>
    </article>

    <!-- Status Panel -->
    <section class="status-panel">
        <div class="panel-heading">
            <h2><i class="fa-regular fa-calendar-check"></i> Status Absensi Hari Ini</h2>
            <span>{{ now('Asia/Jakarta')->translatedFormat('d M Y') }}</span>
        </div>

        <div class="status-grid">
            <article class="status-card {{ $todayAttendance?->check_in_at ? 'green' : 'orange' }}">
                <div class="status-icon"><i class="fa-regular fa-calendar-check"></i></div>
                <small>Absen Masuk</small>
                <b>{{ $todayAttendance?->check_in_at ? 'Sudah Absen' : 'Belum Absen' }}</b>
                <span>{{ $todayAttendance?->check_in_at?->format('H:i') ?? '-' }} WIB</span>
            </article>

            <article class="status-card {{ $todayAttendance?->check_out_at ? 'green' : 'orange' }}">
                <div class="status-icon"><i class="fa-regular fa-clock"></i></div>
                <small>Absen Pulang</small>
                <b>{{ $todayAttendance?->check_out_at ? 'Sudah Absen' : 'Belum Absen' }}</b>
                <span>{{ $todayAttendance?->check_out_at?->format('H:i') ?? '-' }} WIB</span>
            </article>

            <article class="status-card">
                <div class="status-icon"><i class="fa-solid fa-chart-simple"></i></div>
                <small>Total Kehadiran</small>
                <b>{{ $todayAttendance?->check_out_at ? 'Lengkap' : 'Belum Lengkap' }}</b>
                <span>{{ $todayAttendance?->check_out_at ? 'Hari ini selesai' : 'Menunggu absensi' }}</span>
            </article>
        </div>
    </section>
</section>

<!-- CTA Absensi -->
<section class="attendance-cta">
    <div class="cta-orb"><i class="fa-solid fa-fingerprint"></i></div>
    <div>
        <h2>{{ $todayAttendance?->check_in_at ? 'Absensi masuk Anda tercatat' : 'Saatnya melakukan absensi' }}</h2>
        <p>
            {{ $todayAttendance?->check_out_at ? 'Absensi hari ini telah lengkap. Terima kasih atas kontribusi Anda.' : 'Pilih metode absensi yang sesuai untuk mencatat kehadiran hari ini.' }}
        </p>
    </div>
    <a class="btn" href="{{ route('attendance.method') }}">
        <i class="fa-solid fa-qrcode"></i> Absen Sekarang
    </a>
</section>

<!-- Info -->
<section class="info-box">
    <i class="fa-regular fa-bell"></i>
    <div>
        <b>Informasi Absensi</b>
        <p>Pastikan lokasi dan akses kamera aktif sebelum melakukan absensi.</p>
    </div>
</section>
@endsection

@section('scripts')
<script>
    (function() {
        'use strict';

        // ─── Clock ───
        const clockDisplay = document.getElementById('clockDisplay');
        const dateDisplay = document.getElementById('date');

        function tick() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Jakarta'
            });
            const dateStr = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                timeZone: 'Asia/Jakarta'
            });
            if (clockDisplay) clockDisplay.textContent = timeStr;
            if (dateDisplay) dateDisplay.textContent = dateStr;
        }
        tick();
        setInterval(tick, 1000);

        // ─── 3D Tilt effect on cards ──
        const cards = document.querySelectorAll('.dash-header, .stat-card, .time-card, .status-panel, .attendance-cta, .info-box');
        if (window.innerWidth > 1024 && !('ontouchstart' in window)) {
            cards.forEach(function(card) {
                let isHovering = false;
                card.addEventListener('mouseenter', function() { isHovering = true; });
                card.addEventListener('mouseleave', function() {
                    isHovering = false;
                    this.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                card.addEventListener('mousemove', function(e) {
                    if (!isHovering) return;
                    const rect = this.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    const rotateX = y * -2;
                    const rotateY = x * 3;
                    this.style.transition = 'transform 0.05s ease-out';
                    this.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(4px)`;
                });
            });
        }

    })();
</script>
@endsection
