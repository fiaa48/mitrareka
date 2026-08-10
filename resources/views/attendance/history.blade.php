@extends('attendance.layout')

@section('title', 'Riwayat Absensi - Mitra Reka')

@section('styles')
<style>
    /* ─── Root Variables ─── */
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
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .page-header .title-group {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .page-header .title-group .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(21,153,211,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue);
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .page-header h1 {
        font-size: 1.5rem;
        font-weight: 900;
        letter-spacing: -0.02em;
        color: var(--text-primary);
        margin: 0;
    }
    .page-header .subtitle {
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
        margin: 2px 0 0;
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
        padding: 16px 18px;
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
        font-size: 1.4rem;
        display: block;
        margin-bottom: 4px;
    }
    .stat-card .stat-label {
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        display: block;
        margin-bottom: 2px;
    }
    .stat-card .stat-value {
        font-size: 1.6rem;
        font-weight: 900;
        color: var(--text-primary);
        line-height: 1.2;
    }

    /* ─── Card ─── */
    .card-section {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        overflow: hidden;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s;
    }
    .card-section:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px var(--shadow-hover);
    }

    /* ─── Toolbar ─── */
    .toolbar {
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: center;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--border-color);
        background: var(--bg-card);
    }
    .toolbar .label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .toolbar .label i {
        color: var(--blue);
    }
    .toolbar .filter-group {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .toolbar .filter-group input[type="month"] {
        border: 1px solid var(--border-color);
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 0.85rem;
        background: var(--bg-body);
        color: var(--text-primary);
        font-family: inherit;
        transition: border-color 0.3s, box-shadow 0.3s;
        outline: none;
    }
    .toolbar .filter-group input[type="month"]:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
        background: var(--bg-card);
    }
    .toolbar .filter-group .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.25s ease;
        font-family: inherit;
    }
    .toolbar .filter-group .btn-primary {
        background: var(--navy);
        color: #fff;
    }
    .toolbar .filter-group .btn-primary:hover {
        background: var(--blue);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(21,153,211,0.20);
    }
    .toolbar .filter-group .btn-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .toolbar .filter-group .btn-outline:hover {
        background: var(--bg-body);
        color: var(--text-primary);
        border-color: var(--blue);
        transform: translateY(-2px);
    }

    /* ─── Table ─── */
    .table-wrap {
        overflow-x: auto;
        padding: 0 4px 4px 4px;
    }
    .history-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
        text-align: left;
    }
    .history-table thead {
        background: var(--bg-body);
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
    }
    .history-table thead th {
        padding: 14px 18px;
        border-bottom: 2px solid var(--border-color);
        font-weight: 700;
    }
    .history-table tbody td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        color: var(--text-primary);
        font-size: 0.85rem;
    }
    .history-table tbody tr:last-child td {
        border-bottom: none;
    }
    .history-table tbody tr:hover td {
        background: var(--hover-bg);
    }
    .history-table .date-cell {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.85rem;
    }
    .history-table .time-cell {
        font-weight: 500;
        color: var(--text-secondary);
        font-size: 0.8rem;
    }
    .history-table .method-cell {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 100px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .history-table .method-cell.office {
        background: rgba(21,153,211,0.08);
        color: var(--blue);
    }
    .history-table .method-cell.field {
        background: rgba(34,197,94,0.08);
        color: var(--green);
    }
    .history-table .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 100px;
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .history-table .badge-status.present {
        background: rgba(34,197,94,0.10);
        color: #15803d;
    }
    .history-table .badge-status.late {
        background: rgba(245,158,11,0.10);
        color: #b45309;
    }
    .history-table .activity-cell {
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 500;
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ─── Empty State ─── */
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
        margin: 0;
    }
    .empty-state .sub {
        font-size: 0.85rem;
        font-weight: 400;
        margin-top: 4px;
    }

    /* ─── Responsive ─── */
    @media (max-width: 1024px) {
        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }
        .page-header .title-group .icon-box {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
        }
        .page-header h1 {
            font-size: 1.25rem;
        }
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .stat-card .stat-value {
            font-size: 1.3rem;
        }
        .toolbar {
            padding: 14px 16px;
            flex-direction: column;
            align-items: stretch;
        }
        .toolbar .filter-group {
            justify-content: stretch;
        }
        .toolbar .filter-group input[type="month"] {
            flex: 1;
        }
        .toolbar .filter-group .btn {
            flex: 1;
            justify-content: center;
        }
        .history-table {
            min-width: 600px;
        }
        .history-table thead th,
        .history-table tbody td {
            padding: 10px 12px;
            font-size: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-card {
            padding: 12px 10px;
        }
        .stat-card .stat-value {
            font-size: 1.1rem;
        }
        .stat-card .stat-icon {
            font-size: 1.1rem;
        }
        .toolbar .filter-group {
            flex-wrap: wrap;
        }
        .toolbar .filter-group input[type="month"] {
            width: 100%;
        }
        .history-table {
            min-width: 480px;
        }
        .history-table thead th,
        .history-table tbody td {
            padding: 8px 10px;
            font-size: 0.7rem;
        }
        .history-table .method-cell {
            font-size: 0.55rem;
            padding: 2px 8px;
        }
        .history-table .badge-status {
            font-size: 0.55rem;
            padding: 2px 8px;
        }
    }

    /* ─── Animasi ─── */
    .page-header,
    .stat-card,
    .card-section {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .page-header { animation-delay: 0.04s; }
    .stat-card:nth-child(1) { animation-delay: 0.08s; }
    .stat-card:nth-child(2) { animation-delay: 0.12s; }
    .stat-card:nth-child(3) { animation-delay: 0.16s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }
    .card-section { animation-delay: 0.24s; }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .page-header,
        .stat-card,
        .card-section { animation: none; opacity: 1; }
        .card-section:hover { transform: none !important; }
    }
</style>
@endsection

@section('content')
@php
    $employee = auth()->user();
    $totalHadir = $attendances->where('status', 'present')->count();
    $totalTerlambat = $attendances->where('status', 'late')->count();
    $totalField = $attendances->where('check_in_method', 'field')->count();
    $totalOffice = $attendances->where('check_in_method', 'office')->count();
    $monthLabel = date('F Y', strtotime($month . '-01'));
    $monthNow = date('Y-m');
@endphp

<!-- ─── Header ─── -->
<div class="page-header">
    <div class="title-group">
        <div class="icon-box">
            <i class="fa-regular fa-clock"></i>
        </div>
        <div>
            <h1>Riwayat Absensi</h1>
            <p class="subtitle">Catatan kehadiran karyawan selama periode tertentu.</p>
        </div>
    </div>
    <div style="font-size:0.8rem;background:var(--bg-body);padding:6px 16px;border-radius:100px;border:1px solid var(--border-color);color:var(--text-muted);">
        <i class="fa-regular fa-calendar"></i> {{ $monthLabel }}
    </div>
</div>

<!-- ─── Stats ─── -->
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--blue);"><i class="fa-regular fa-calendar-check"></i></span>
        <span class="stat-label">Total Absensi</span>
        <div class="stat-value">{{ $attendances->count() }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--green);"><i class="fa-regular fa-circle-check"></i></span>
        <span class="stat-label">Hadir</span>
        <div class="stat-value">{{ $totalHadir }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--orange);"><i class="fa-regular fa-clock"></i></span>
        <span class="stat-label">Terlambat</span>
        <div class="stat-value">{{ $totalTerlambat }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-icon" style="color:var(--navy);"><i class="fa-solid fa-location-dot"></i></span>
        <span class="stat-label">Lapangan</span>
        <div class="stat-value">{{ $totalField }}</div>
    </div>
</div>

<!-- ─── Table Card ─── -->
<div class="card-section">

    <!-- Toolbar -->
    <div class="toolbar">
        <div class="label">
            <i class="fa-regular fa-list"></i> Daftar Absensi
            <span style="font-size:0.7rem;color:var(--text-muted);font-weight:500;margin-left:4px;">
                ({{ $attendances->count() }} catatan)
            </span>
        </div>
        <form class="filter-group" method="GET" action="{{ route('attendance.history') }}">
            <input type="month" name="month" value="{{ $month }}" id="monthPicker">
            <button class="btn btn-primary" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
            </button>
            @if($month != $monthNow)
                <a href="{{ route('attendance.history', ['month' => $monthNow]) }}" class="btn btn-outline">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table class="history-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $item)
                    @php
                        $isField = $item->check_in_method === 'field';
                        $methodLabel = $isField ? 'Lapangan' : 'QR Kantor';
                        $methodIcon = $isField ? 'fa-location-dot' : 'fa-qrcode';
                        $methodClass = $isField ? 'field' : 'office';
                        $statusLabel = $item->status === 'late' ? 'Terlambat' : 'Hadir';
                        $statusClass = $item->status === 'late' ? 'late' : 'present';
                        $statusIcon = $item->status === 'late' ? 'fa-clock' : 'fa-circle-check';
                        $activity = $item->check_in_activity ?? $item->note ?? '-';
                    @endphp
                    <tr>
                        <td class="date-cell">{{ $item->attendance_date->format('d M Y') }}</td>
                        <td class="time-cell">{{ $item->check_in_at?->format('H:i') ?? '-' }}</td>
                        <td class="time-cell">{{ $item->check_out_at?->format('H:i') ?? '-' }}</td>
                        <td>
                            <span class="method-cell {{ $methodClass }}">
                                <i class="fa-solid {{ $methodIcon }}"></i> {{ $methodLabel }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status {{ $statusClass }}">
                                <i class="fa-regular {{ $statusIcon }}"></i> {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="activity-cell" title="{{ $activity }}">{{ $activity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-regular fa-calendar-times"></i>
                                <p>Belum ada data absensi</p>
                                <p class="sub">Pada bulan {{ $monthLabel }}, belum tercatat absensi.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ─── 3D Tilt effect on card ──
        const card = document.querySelector('.card-section');
        if (card && window.innerWidth > 1024 && !('ontouchstart' in window)) {
            let isHovering = false;
            card.addEventListener('mouseenter', () => { isHovering = true; });
            card.addEventListener('mouseleave', () => {
                isHovering = false;
                card.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
                card.style.transition = 'transform 0.3s ease';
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
        }

        // ─── Auto submit on month change ──
        const monthPicker = document.getElementById('monthPicker');
        if (monthPicker) {
            monthPicker.addEventListener('change', function() {
                this.closest('form').submit();
            });
        }
    });
</script>
@endsection
