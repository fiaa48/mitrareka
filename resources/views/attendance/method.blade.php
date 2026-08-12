@extends('attendance.layout')

@section('title', 'Pilih Metode Absensi')

@section('styles')
<style>
    /* ─── Variables ─── */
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
        --green: #22c55e;
        --orange: #f39a1e;
    }

    /* ─── Header ─── */
    .method-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 8px;
    }
    .method-header .back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.25s ease;
        flex-shrink: 0;
    }
    .method-header .back:hover {
        color: var(--blue);
        border-color: var(--blue);
        transform: translateX(-3px);
        box-shadow: 0 4px 12px rgba(21,153,211,0.08);
    }
    .method-header .back:active {
        transform: scale(0.94);
    }
    .method-header h1 {
        margin: 0;
        font-size: 1.6rem;
        font-weight: 900;
        letter-spacing: -0.025em;
        color: var(--text-primary);
    }
    .intro {
        margin: 0 0 20px;
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.95rem;
    }

    /* ─── Metode Card ─── */
    .method-card {
        display: flex;
        gap: 20px;
        padding: 20px 24px;
        margin: 14px 0;
        text-decoration: none;
        color: inherit;
        align-items: center;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s;
        transform: perspective(800px) rotateX(0deg) rotateY(0deg);
    }
    .method-card:hover {
        transform: perspective(800px) rotateX(0.8deg) rotateY(1.2deg) translateY(-4px);
        box-shadow: 0 16px 40px var(--shadow-hover);
        border-color: var(--blue);
    }
    .method-card.field:hover {
        border-color: var(--green);
    }
    .method-icon {
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 1.6rem;
        color: var(--blue);
        background: #e8f1ff;
        transition: transform 0.3s ease, background 0.3s;
    }
    .method-card:hover .method-icon {
        transform: scale(1.04) rotate(-3deg);
    }
    .method-card.field .method-icon {
        color: #159b58;
        background: #e8f8ee;
    }
    .method-card.field:hover .method-icon {
        background: #d4f4e0;
    }
    .method-copy {
        flex: 1;
        min-width: 0;
    }
    .method-copy h3 {
        margin: 0 0 6px;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .method-copy p {
        margin: 0;
        line-height: 1.6;
        font-size: 0.85rem;
        color: var(--text-secondary);
    }
    .method-tag {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 100px;
        background: #eaf2ff;
        color: var(--blue);
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        vertical-align: middle;
        border: 1px solid rgba(21,153,211,0.10);
    }
    .method-card.field .method-tag {
        background: #e6f7ec;
        color: #168a4a;
        border-color: rgba(34,197,94,0.10);
    }
    .method-card > i {
        color: var(--text-muted);
        font-size: 1rem;
        transition: transform 0.3s ease, color 0.3s ease;
        flex-shrink: 0;
    }
    .method-card:hover > i {
        transform: translateX(6px);
        color: var(--blue);
    }
    .method-card.field:hover > i {
        color: var(--green);
    }

    /* ─── Rules ─── */
    .rules {
        padding: 22px 24px;
        margin-top: 24px;
        background: linear-gradient(110deg, #f2f7ff, #fbfdff);
        border: 1px solid #d9e7ff;
        border-radius: var(--radius);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
        transform: perspective(800px) rotateX(0deg) rotateY(0deg);
    }
    .rules:hover {
        transform: perspective(800px) rotateX(0.5deg) rotateY(0.8deg) translateY(-4px);
        box-shadow: 0 16px 40px var(--shadow-hover);
    }
    .rules-head {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #1f57bd;
        margin-bottom: 14px;
    }
    .rules-head i {
        font-size: 1.4rem;
        color: var(--blue);
    }
    .rules-head h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .rule-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin: 14px 0 12px;
    }
    .rule-item {
        padding: 12px 14px;
        border-radius: 12px;
        background: var(--bg-card);
        border: 1px solid #e1ebfc;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .rule-item:hover {
        border-color: var(--blue);
        box-shadow: 0 4px 12px rgba(21,153,211,0.06);
    }
    .rule-item span {
        display: block;
        color: var(--text-muted);
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 4px;
    }
    .rule-item b {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .rules small {
        display: block;
        color: var(--text-muted);
        font-size: 0.75rem;
        font-weight: 500;
        margin-top: 4px;
    }

    /* ─── Responsive ─── */
    @media (max-width: 640px) {
        .method-header {
            gap: 12px;
        }
        .method-header h1 {
            font-size: 1.25rem;
        }
        .intro {
            font-size: 0.85rem;
        }
        .method-card {
            padding: 16px 18px;
            gap: 14px;
        }
        .method-icon {
            width: 52px;
            height: 52px;
            flex-basis: 52px;
            font-size: 1.3rem;
        }
        .method-copy h3 {
            font-size: 0.9rem;
        }
        .method-copy p {
            font-size: 0.8rem;
        }
        .rule-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .rules {
            padding: 18px 16px;
        }
    }

    @media (max-width: 480px) {
        .method-card {
            flex-wrap: wrap;
            padding: 14px;
        }
        .method-icon {
            width: 44px;
            height: 44px;
            flex-basis: 44px;
            font-size: 1.1rem;
            border-radius: 12px;
        }
        .method-card > i {
            display: none;
        }
        .method-copy h3 {
            font-size: 0.85rem;
        }
    }

    /* ─── Animasi ─── */
    .method-header,
    .intro,
    .method-card,
    .rules {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .method-header { animation-delay: 0.04s; }
    .intro { animation-delay: 0.08s; }
    .method-card:nth-of-type(1) { animation-delay: 0.12s; }
    .method-card:nth-of-type(2) { animation-delay: 0.16s; }
    .rules { animation-delay: 0.20s; }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .method-header,
        .intro,
        .method-card,
        .rules {
            animation: none;
            opacity: 1;
        }
    }
</style>
@endsection

@section('content')
<header class="method-header">
    {{-- <a href="{{ route('attendance.dashboard') }}" class="back" aria-label="Kembali ke dashboard">
        <i class="fa-solid fa-arrow-left"></i>
    </a> --}}
    <h1>Pilih Metode Absensi</h1>
</header>

<p class="intro">Pilih cara absensi yang paling sesuai dengan lokasi kerja Anda saat ini.</p>

<!-- Absen Kantor -->
<a href="{{ route('attendance.office') }}" class="method-card">
    <div class="method-icon"><i class="fa-solid fa-qrcode"></i></div>
    <div class="method-copy">
        <h3>
            Absen di Kantor
            <span class="method-tag">QR Code</span>
        </h3>
        <p>Pindai QR Code yang tersedia di area kantor untuk absen masuk atau pulang.</p>
    </div>
    <i class="fa-solid fa-chevron-right"></i>
</a>

<!-- Absen Lapangan -->
<a href="{{ route('attendance.field') }}" class="method-card field">
    <div class="method-icon"><i class="fa-solid fa-location-dot"></i></div>
    <div class="method-copy">
        <h3>
            Absen Lapangan
            <span class="method-tag">Selfie + GPS</span>
        </h3>
        <p>Catat kehadiran dengan selfie, lokasi GPS, dan keterangan aktivitas di luar kantor.</p>
    </div>
    <i class="fa-solid fa-chevron-right"></i>
</a>

<!-- Peraturan Waktu -->
<section class="rules">
    <div class="rules-head">
        <i class="fa-regular fa-clock"></i>
        <h3>Peraturan Waktu Absensi</h3>
    </div>
    <div class="rule-grid">
        <div class="rule-item">
            <span><i class="fa-regular fa-calendar-check"></i> Absen Masuk</span>
            <b>08.00 – 12.30 WIB</b>
        </div>
        <div class="rule-item">
            <span><i class="fa-regular fa-clock"></i> Absen Pulang</span>
            <b>17.00 – 23.59 WIB</b>
        </div>
    </div>
    <small><i class="fa-regular fa-circle-info"></i> Setelah pukul 23.59, absensi akan dihitung untuk hari berikutnya.</small>
</section>
@endsection
