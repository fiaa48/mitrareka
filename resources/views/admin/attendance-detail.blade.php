@extends('admin.layouts.app')

@section('title', 'Rekap Absensi ' . $employee->name . ' - Mitra Reka')
@section('page_badge', 'Admin')
@section('page_title', 'Rekap Absensi Karyawan')

@push('styles')
<style>
    /* ─── Content ─── */
    .content-body {
        padding: 24px;
        flex: 1;
    }

    /* ─── Header Profile ─── */
    .profile-card {
        background: var(--bg-card);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        flex-wrap: wrap;
    }
    .profile-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px var(--shadow-color);
    }
    .profile-card .avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 4px 16px rgba(7,17,61,0.10);
        flex-shrink: 0;
        background: linear-gradient(135deg, #1599d3, #0f7fb3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.8rem;
        color: #fff;
    }
    .profile-card .profile-info h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0;
    }
    .profile-card .profile-info p {
        margin: 4px 0 0;
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
    }
    .profile-card .profile-info .badge-code {
        display: inline-block;
        background: rgba(21,153,211,0.08);
        color: #1599d3;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 12px;
        border-radius: 100px;
        margin-top: 4px;
        border: 1px solid rgba(21,153,211,0.12);
    }

    /* ─── Stats Grid ─── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 24px 0;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: 14px;
        border: 1px solid var(--border-color);
        padding: 18px 20px;
        text-align: center;
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        text-decoration: none;
        color: inherit;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px var(--shadow-color);
    }
    .stat-card .stat-icon {
        font-size: 1.6rem;
        color: #1599d3;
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

    /* ─── Table Card ─── */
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
        margin: 0;
    }
    .card-header h2 i { color: #1599d3; }
    .card-header .badge-count {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 14px;
        border-radius: 100px;
        background: rgba(21,153,211,0.08);
        color: #1599d3;
        border: 1px solid rgba(21,153,211,0.12);
    }

    .table-wrap {
        overflow-x: auto;
    }
    table {
        width: 100%;
        min-width: 860px;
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
        border-bottom: 2px solid var(--border-color);
    }
    td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        color: var(--text-primary);
        font-size: 0.85rem;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--hover-bg); }

    .badge-status {
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.2rem 0.7rem;
        border-radius: 100px;
        letter-spacing: 0.04em;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-present {
        background: rgba(34,197,94,0.10);
        color: #15803d;
    }
    .badge-late {
        background: rgba(245,158,11,0.10);
        color: #b45309;
    }
    .badge-office {
        background: rgba(21,153,211,0.10);
        color: #0c62a2;
    }
    .badge-field {
        background: rgba(139,92,246,0.10);
        color: #7c3aed;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.25rem 0.9rem;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-detail:hover {
        background: var(--hover-bg);
        border-color: #1599d3;
        color: #1599d3;
    }

    .empty-state {
        padding: 48px 16px;
        text-align: center;
        color: var(--text-muted);
    }
    .empty-state i {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 12px;
        opacity: 0.3;
    }
    .empty-state p {
        font-weight: 600;
        font-size: 0.95rem;
    }

    /* ─── Responsive ─── */
    @media (max-width: 768px) {
        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .profile-card {
            flex-direction: column;
            text-align: center;
            padding: 16px;
        }
        .profile-card .avatar {
            width: 60px;
            height: 60px;
            font-size: 1.4rem;
        }
        .profile-card .profile-info h3 {
            font-size: 1.1rem;
        }
        .card-header {
            flex-direction: column;
            align-items: stretch;
        }
        .stat-card .stat-value {
            font-size: 1.4rem;
        }
        table {
            min-width: 680px;
        }
        td, th {
            padding: 10px 12px;
            font-size: 0.75rem;
        }
        .btn-detail {
            padding: 0.2rem 0.7rem;
            font-size: 0.65rem;
        }
    }

    @media (max-width: 480px) {
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-card .stat-value {
            font-size: 1.2rem;
        }
        .stat-card .stat-icon {
            font-size: 1.2rem;
        }
        .content-body {
            padding: 12px;
        }
    }

    /* ─── Animasi ─── */
    .stat-card { opacity: 0; animation: fadeUp 0.4s ease forwards; }
    .stat-card:nth-child(1) { animation-delay: 0.04s; }
    .stat-card:nth-child(2) { animation-delay: 0.08s; }
    .stat-card:nth-child(3) { animation-delay: 0.12s; }
    .stat-card:nth-child(4) { animation-delay: 0.16s; }
    .stat-card:nth-child(5) { animation-delay: 0.20s; }
    .stat-card:nth-child(6) { animation-delay: 0.24s; }
    .profile-card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.02s; }
    .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.28s; }
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(12px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .stat-card, .profile-card, .card-section { animation: none; opacity: 1; }
    }
</style>
@endpush

@section('content')
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
    $adminProfile = \App\Models\AdminProfile::current();
    $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
    $initials = strtoupper(substr($adminProfile->name, 0, 2));
@endphp

<!-- Header Section -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-clipboard-check" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-clipboard-check text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Rekap Absensi</h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Riwayat kehadiran karyawan pada periode {{ $period ?? 'bulan ini' }}</p>
            </div>
        </div>
        <a href="{{ url('/admin/absensi?month=' . ($month ?? '') ) }}" class="inline-flex items-center gap-2 text-sm font-black text-[#0c62a2] hover:text-[#07113d] transition-all hover:translate-x-[-3px]">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Rekap
        </a>
    </div>
</div>

<!-- Profile Card -->
<div class="profile-card mb-6">
    @if($employee->photo_path)
        <img src="{{ asset('storage/'.$employee->photo_path) }}" alt="{{ $employee->name }}" class="avatar">
    @else
        <div class="avatar">{{ strtoupper(mb_substr($employee->name, 0, 1)) }}</div>
    @endif
    <div class="profile-info">
        <h3>{{ $employee->name }}</h3>
        <div class="flex flex-wrap items-center gap-3">
            <span class="badge-code"><i class="fa-regular fa-hashtag mr-1"></i> {{ $employee->employee_code }}</span>
            <span class="badge-code" style="background:rgba(107,114,128,0.06); color:var(--text-secondary); border-color:var(--border-color);">
                <i class="fa-regular fa-building mr-1"></i> {{ $employee->division ?: '—' }}
            </span>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="stat-grid">
    @php
        $stats = [
            ['icon' => 'fa-calendar-days', 'label' => 'Hari Kerja', 'value' => $summary['days'] ?? 0],
            ['icon' => 'fa-circle-check', 'label' => 'Hadir', 'value' => $summary['present'] ?? 0],
            ['icon' => 'fa-clock', 'label' => 'Terlambat', 'value' => $summary['late'] ?? 0],
            ['icon' => 'fa-building', 'label' => 'Absen Kantor', 'value' => $summary['office'] ?? 0],
            ['icon' => 'fa-location-dot', 'label' => 'Absen Lapangan', 'value' => $summary['field'] ?? 0],
            ['icon' => 'fa-circle-xmark', 'label' => 'Tidak Hadir', 'value' => $summary['absent'] ?? 0],
        ];
    @endphp
    @foreach ($stats as $stat)
        <div class="stat-card">
            <span class="stat-icon"><i class="fas {{ $stat['icon'] }}"></i></span>
            <span class="stat-label">{{ $stat['label'] }}</span>
            <div class="stat-value">{{ $stat['value'] }}</div>
        </div>
    @endforeach
</div>

<!-- Table Card -->
<div class="card-section">
    <div class="card-header">
        <h2><i class="fas fa-table-list"></i> Detail Kehadiran</h2>
        <span class="badge-count">{{ $records->count() }} catatan</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $index => $record)
                    @php
                        $isField = $record->check_in_method === 'field';
                        $location = $isField
                            ? ($record->check_in_address ?: 'Koordinat lapangan')
                            : ($record->workLocation?->name ?? 'Kantor');
                        $statusLabel = $record->status === 'late' ? 'Terlambat' : 'Hadir';
                        $statusClass = $record->status === 'late' ? 'badge-late' : 'badge-present';
                        $typeClass = $isField ? 'badge-field' : 'badge-office';
                        $typeIcon = $isField ? 'fa-location-dot' : 'fa-building';
                        $typeLabel = $isField ? 'Lapangan' : 'Kantor';
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="font-bold">{{ $record->attendance_date->format('d M Y') }}</span></td>
                        <td>{{ $record->attendance_date->translatedFormat('l') }}</td>
                        <td>{{ $record->check_in_at?->format('H:i') ?? '-' }}</td>
                        <td>{{ $record->check_out_at?->format('H:i') ?? '-' }}</td>
                        <td>
                            <span class="badge-status {{ $typeClass }}">
                                <i class="fas {{ $typeIcon }}"></i> {{ $typeLabel }}
                            </span>
                        </td>
                        <td><span class="text-sm text-[var(--text-secondary)]">{{ $location }}</span></td>
                        <td><span class="text-sm text-[var(--text-secondary)]">{{ $record->check_out_activity ?: $record->check_in_activity ?: $record->note ?: '-' }}</span></td>
                        <td>
                            <span class="badge-status {{ $statusClass }}">
                                <i class="fas {{ $record->status === 'late' ? 'fa-clock' : 'fa-check' }}"></i> {{ $statusLabel }}
                            </span>
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.attendance.record-detail', $record) }}" class="btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>Belum ada absensi pada periode ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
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
    })();
</script>
@endpush
