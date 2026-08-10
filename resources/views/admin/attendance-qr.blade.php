@extends('admin.layouts.app')

@section('title', 'QR Code Absensi - Mitra Reka')
@section('page_badge', 'Admin')
@section('page_title', 'QR Code Absensi')

@push('styles')
<style>
    /* ─── Content ─── */
    .content-body {
        padding: 24px;
        flex: 1;
    }

    /* ─── Card ─── */
    .card-section {
        background: var(--bg-card);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        overflow: hidden;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background 0.3s, border-color 0.3s;
        transform: perspective(800px) rotateX(0deg) rotateY(0deg);
    }
    .card-section:hover {
        transform: perspective(800px) rotateX(0.5deg) rotateY(0.5deg) translateY(-4px);
        box-shadow: 0 16px 40px var(--shadow-hover, rgba(7,17,61,0.12));
    }

    .card-body {
        padding: 32px;
    }

    /* ─── Grid QR ─── */
    .qr-grid {
        display: grid;
        grid-template-columns: minmax(260px, 0.8fr) 1.2fr;
        gap: 40px;
        align-items: center;
    }
    .qr-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .qr-box {
        width: 100%;
        max-width: 380px;
        aspect-ratio: 1;
        background: #fff;
        border: 14px solid var(--bg-body);
        border-radius: 14px;
        padding: 12px;
        box-sizing: border-box;
        box-shadow: 0 4px 20px rgba(7,17,61,0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .qr-box:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 32px rgba(7,17,61,0.10);
    }
    .qr-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* ─── Info ─── */
    .qr-info .eyebrow {
        color: #f39a1e;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qr-info h1 {
        font-size: 1.8rem;
        font-weight: 900;
        margin: 8px 0 12px;
        color: var(--text-primary);
        line-height: 1.2;
    }
    .qr-info .desc {
        color: var(--text-secondary);
        line-height: 1.75;
        font-size: 0.95rem;
        margin-bottom: 16px;
    }
    .qr-code-token {
        display: inline-block;
        padding: 12px 18px;
        border-radius: 10px;
        background: var(--input-bg);
        font-weight: 800;
        font-size: 0.85rem;
        letter-spacing: 0.08em;
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        margin: 8px 0 16px;
        font-family: 'Courier New', monospace;
        word-break: break-all;
    }

    /* ─── Meta ─── */
    .qr-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin: 18px 0 20px;
    }
    .qr-meta-item {
        padding: 14px 16px;
        background: var(--bg-body);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        transition: border-color 0.3s, background 0.3s;
    }
    .qr-meta-item:hover {
        border-color: #1599d3;
        background: var(--bg-card);
    }
    .qr-meta-item .label {
        display: block;
        font-size: 0.6rem;
        color: var(--text-muted);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.06em;
        margin-bottom: 4px;
    }
    .qr-meta-item .value {
        display: block;
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .qr-meta-item .value.active {
        color: #15803d;
    }
    .qr-meta-item .value.inactive {
        color: #b91c1c;
    }

    /* ─── Actions ─── */
    .qr-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.25s ease;
        font-family: inherit;
        text-decoration: none;
    }
    .btn:active { transform: scale(0.96); }
    .btn-primary {
        background: #07113d;
        color: #fff;
        box-shadow: 0 4px 12px rgba(7,17,61,0.12);
    }
    .btn-primary:hover {
        background: #1599d3;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(21,153,211,0.25);
    }
    .btn-secondary {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .btn-secondary:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
        border-color: #1599d3;
        transform: translateY(-2px);
    }
    .btn-warning {
        background: #f39a1e;
        color: #fff;
        box-shadow: 0 4px 12px rgba(243,154,30,0.20);
    }
    .btn-warning:hover {
        background: #d98212;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(243,154,30,0.30);
    }

    /* ─── Empty State ─── */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 48px 20px;
    }
    .empty-state i {
        font-size: 3rem;
        color: var(--text-muted);
        opacity: 0.3;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0 0 8px;
    }
    .empty-state p {
        color: var(--text-secondary);
        font-size: 0.95rem;
        max-width: 400px;
        margin: 0 auto 20px;
        line-height: 1.6;
    }

    /* ─── Notice ─── */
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

    /* ─── Responsive ─── */
    @media (max-width: 820px) {
        .qr-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }
        .qr-box {
            max-width: 320px;
            margin: 0 auto;
        }
        .qr-meta {
            grid-template-columns: 1fr 1fr;
        }
        .qr-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .qr-actions .btn {
            justify-content: center;
        }
        .card-body {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .qr-box {
            max-width: 240px;
            border-width: 10px;
            padding: 8px;
        }
        .qr-meta {
            grid-template-columns: 1fr;
        }
        .qr-info h1 {
            font-size: 1.4rem;
        }
        .qr-code-token {
            font-size: 0.7rem;
            padding: 8px 12px;
        }
        .btn {
            padding: 10px 14px;
            font-size: 0.75rem;
        }
        .content-body {
            padding: 12px;
        }
        .card-body {
            padding: 16px;
        }
    }

    /* ─── Animasi ─── */
    .card-section {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
        animation-delay: 0.08s;
    }
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(20px) scale(0.96); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .card-section { animation: none; opacity: 1; }
        .card-section:hover { transform: none !important; }
    }

    /* ─── Dark mode adjustment ─── */
    .dark .qr-box {
        background: #1a2844;
        border-color: var(--bg-body);
    }
    .dark .qr-code-token {
        background: var(--input-bg);
    }
</style>
@endpush

@section('content')
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
    $adminProfile = \App\Models\AdminProfile::current();
    $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
    $initials = strtoupper(substr($adminProfile->name, 0, 2));
    $token = $token ?? null;
@endphp

<!-- Header Section -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-qrcode" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-qrcode text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">QR Code Absensi</h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola QR Code perusahaan untuk absensi karyawan.</p>
            </div>
        </div>
        <nav class="flex flex-wrap gap-2">
            <a href="/admin/absensi" class="text-sm font-bold text-[#4b5565] hover:text-[#07113d] transition px-3 py-1.5 rounded-lg border border-transparent hover:border-slate-200">Data Absensi</a>
            {{-- <a href="{{ route('admin.attendance.qr.index') }}" class="text-sm font-bold text-[#1599d3] bg-[#1599d3]/10 px-3 py-1.5 rounded-lg border border-[#1599d3]/20">QR Code</a> --}}
        </nav>
    </div>
</div>

<!-- Alert -->
@if(session('status'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i> {{ session('status') }}
    </div>
@endif

<!-- Main Card -->
<section class="card-section">
    <div class="card-body">
        @if($token)
            <div class="qr-grid">
                <!-- QR Code -->
                <div class="qr-wrapper">
                    <div class="qr-box">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=1600x1600&format=png&ecc=M&data={{ urlencode($token->token) }}"
                             alt="QR Code Absensi Perusahaan"
                             loading="lazy">
                    </div>
                    <span class="text-xs font-bold text-[var(--text-muted)]"><i class="fa-regular fa-qrcode mr-1"></i> Scan untuk absen</span>
                </div>

                <!-- Info -->
                <div class="qr-info">
                    <p class="eyebrow"><i class="fa-regular fa-building"></i> QR Code Perusahaan</p>
                    <h1>Satu QR untuk seluruh cabang</h1>
                    <p class="desc">
                        Cetak QR Code ini dan tempel di setiap kantor. Sistem menentukan cabang secara otomatis dari GPS karyawan, bukan dari QR Code.
                    </p>

                    <div class="qr-code-token">
                        <i class="fa-regular fa-hashtag mr-2 text-[#1599d3]"></i> {{ $token->token }}
                    </div>

                    <div class="qr-meta">
                        <div class="qr-meta-item">
                            <span class="label"><i class="fa-regular fa-calendar mr-1"></i> Dibuat</span>
                            <span class="value">{{ $token->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="qr-meta-item">
                            <span class="label"><i class="fa-regular fa-circle mr-1"></i> Status</span>
                            <span class="value active"><i class="fa-solid fa-circle text-[10px] text-green-500 mr-1.5"></i> Aktif</span>
                        </div>
                    </div>

                    <div class="qr-actions">
                        <a href="{{ route('admin.attendance.qr.company-download', 'png') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-download"></i> Download PNG
                        </a>
                        <a href="{{ route('admin.attendance.qr.company-download', 'pdf') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-file-pdf"></i> Download PDF
                        </a>
                        <form method="post" action="{{ route('admin.attendance.qr.generate') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-warning" onclick="return confirm('Generate QR Code baru? QR lama langsung tidak dapat digunakan.')">
                                <i class="fa-solid fa-rotate"></i> Generate QR Baru
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <i class="fa-solid fa-qrcode"></i>
                <h3>Belum ada QR Code aktif</h3>
                <p>Buat satu QR Code perusahaan. QR ini tetap berlaku sampai admin membuat QR baru.</p>
                <form method="post" action="{{ route('admin.attendance.qr.generate') }}" style="display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-qrcode"></i> Generate QR Code
                    </button>
                </form>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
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

        // ── 3D Tilt effect on card ──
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
    })();
</script>
@endpush
