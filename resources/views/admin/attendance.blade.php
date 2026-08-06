@extends('admin.layouts.app')

@section('title', 'Admin Absensi - Mitra Reka')
@section('page_badge', 'Manajemen')
@section('page_title', 'Absensi & Kehadiran')

@push('styles')
<style>
/* --- Cards --- */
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


        .method-tag { display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; padding: 4px 9px; font-size: .68rem; font-weight: 800; }
        .method-office { color: #0c62a2; background: rgba(21,153,211,.12); }
        .method-field { color: #087443; background: rgba(16,185,129,.12); }
        .detail-button { display: inline-flex; align-items: center; border: 1px solid rgba(21,153,211,.35); border-radius: 8px; background: rgba(21,153,211,.08); color: #0c62a2; padding: 7px 10px; font: inherit; font-size: .75rem; font-weight: 800; cursor: pointer; text-decoration: none; }
        .detail-button:hover, .employee-name-button:hover { background: rgba(21,153,211,.16); }
        .employee-name-button { display: flex; align-items: center; gap: 10px; width: 100%; border: 0; background: transparent; padding: 0; color: var(--text-primary); text-align: left; cursor: pointer; font: inherit; }
        .employee-name-button .employee-avatar { display: grid; place-items: center; width: 34px; height: 34px; flex: 0 0 34px; overflow: hidden; border-radius: 50%; background: rgba(21,153,211,.12); color: #0c62a2; font-size: .73rem; font-weight: 900; }
        .employee-name-button .employee-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .employee-name-button small { display: block; margin-top: 2px; color: var(--text-secondary); font-size: .68rem; font-weight: 600; }
        .badge-missing { background: rgba(100,116,139,.12); color: #475569; }
        .attendance-modal { max-width: 1120px; width: min(1120px, calc(100vw - 32px)); max-height: calc(100vh - 32px); overflow: auto; }
        .employee-recap-head { display: grid; grid-template-columns: 220px 1fr; gap: 18px; align-items: stretch; margin-top: 16px; }
        .employee-profile-summary { display: flex; align-items: center; gap: 12px; padding: 14px; border: 1px solid var(--border-color); border-radius: 12px; background: var(--bg-body); }
        .employee-profile-photo { width: 66px; height: 66px; border-radius: 50%; object-fit: cover; border: 2px solid #1599d3; }
        .employee-profile-placeholder { display: grid; place-items: center; width: 66px; height: 66px; border-radius: 50%; background: #e0f2fe; color: #0c62a2; font-weight: 900; }
        .employee-profile-summary small { display: block; color: var(--text-secondary); font-size: .67rem; margin-top: 3px; }
        .employee-stat-grid { display: grid; grid-template-columns: repeat(4, minmax(90px, 1fr)); gap: 10px; }
        .employee-stat { padding: 11px 10px; border: 1px solid var(--border-color); border-radius: 12px; background: var(--bg-body); text-align: center; }
        .employee-stat span { display: block; color: var(--text-secondary); font-size: .58rem; font-weight: 800; text-transform: uppercase; }
        .employee-stat strong { display: block; margin-top: 6px; color: var(--text-primary); font-size: 1.15rem; }

        .attendance-detail-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 16px; }
        .attendance-detail-grid div { border: 1px solid var(--border-color); border-radius: 10px; padding: 11px; }
        .attendance-detail-grid span { display: block; font-size: .63rem; text-transform: uppercase; color: var(--text-muted); font-weight: 800; letter-spacing: .06em; margin-bottom: 4px; }
        .attendance-detail-grid strong { font-size: .85rem; color: var(--text-primary); overflow-wrap: anywhere; }
        .attendance-selfie { width: 100%; max-height: 230px; margin-top: 14px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-color); }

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
        .modal-box.attendance-modal {
            width: min(1280px, calc(100vw - 48px));
            max-width: min(1280px, calc(100vw - 48px));
            padding: 1.5rem;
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
            .recap-filter form { grid-template-columns: 1fr 1fr; }
            .recap-filter label:last-of-type { grid-column: 1 / -1; }
            .recap-action { width: 100%; text-align: center; }
            .attendance-detail-grid { grid-template-columns: 1fr; }
            .modal-overlay { padding: 10px; }
            .modal-box.attendance-modal { width: calc(100vw - 20px); max-width: calc(100vw - 20px); padding: 1rem; }
            .employee-recap-head { grid-template-columns: 1fr; }
            .employee-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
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
@endpush

@section('content')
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
        $qrUrl = $activeToken ? 'https://api.qrserver.com/v1/create-qr-code/?size=1000x1000&format=png&data=' . urlencode($activeToken->token) : null;
    @endphp

<!-- Alert -->
                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- ── 1. STATISTIK ── -->
                @php
                    $rekapPeriod = request('month', now()->format('Y-m'));
                    if ($rekapPeriod === 'all-all') $rekapPeriod = null;
                    $rekapYear = $rekapPeriod ? explode('-', $rekapPeriod)[0] : 'all';
                    $rekapMonth = $rekapPeriod ? explode('-', $rekapPeriod)[1] : 'all';
                    
                    $recapEmployees = clone $employees;
                    if (request('search')) {
                        $search = strtolower(request('search'));
                        $recapEmployees = $recapEmployees->filter(fn($e) => str_contains(strtolower($e->name), $search) || str_contains(strtolower($e->employee_code ?? ''), $search));
                    }
                    if (request('status')) {
                        $recapEmployees = $recapEmployees->filter(function($e) use ($attendances) {
                            $att = $attendances->where('employee_id', $e->id)->sortByDesc('attendance_date')->first();
                            $status = ! $att ? 'missing' : ($att->status === 'late' ? 'late' : 'present');
                            return $status === request('status');
                        });
                    }
                @endphp

                <!-- ── PAGE HEADER & FILTER ── -->
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm mb-6 mt-4">
                    <div class="p-6 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6">
                        <!-- Left: Icon + Title + Subtitle -->
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-[#1599d3]/10 text-[#1599d3] flex shrink-0 items-center justify-center text-2xl">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-extrabold text-slate-900">Rekap Absensi</h2>
                                <p class="text-sm font-medium text-slate-500 mt-1">Pantau kehadiran karyawan berdasarkan periode yang dipilih.</p>
                            </div>
                        </div>

                        <!-- Right: Filter Form wrapped in a bordered box -->
                        <div class="flex items-center p-2 border border-slate-200 rounded-2xl bg-white shadow-sm w-full xl:w-auto overflow-x-auto">
                            <form action="/admin/absensi" method="GET" id="recapFilterForm" class="flex items-center gap-2 w-full min-w-max">
                                <input type="hidden" name="month" id="periodValue" value="{{ $rekapPeriod }}">
                                @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                                @if(request('status'))
                                <input type="hidden" name="status" value="{{ request('status') }}">
                                @endif
                                
                                <!-- Bulan -->
                                <div class="px-3">
                                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Bulan</label>
                                    <select id="filterMonth" onchange="document.getElementById('periodValue').value = document.getElementById('filterYear').value + '-' + this.value; this.form.submit()" class="w-[120px] bg-transparent text-sm font-bold text-slate-700 focus:outline-none cursor-pointer">
                                        <option value="all" {{ $rekapMonth === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                                        @foreach (range(1, 12) as $number)<option value="{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}" {{ $rekapMonth !== 'all' && (int) $rekapMonth === $number ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($number)->translatedFormat('F') }}</option>@endforeach
                                    </select>
                                </div>
                                
                                <div class="w-px h-10 bg-slate-200"></div> <!-- Divider -->

                                <!-- Tahun -->
                                <div class="px-3">
                                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Tahun</label>
                                    <select id="filterYear" onchange="document.getElementById('periodValue').value = this.value + '-' + document.getElementById('filterMonth').value; this.form.submit()" class="w-[110px] bg-transparent text-sm font-bold text-slate-700 focus:outline-none cursor-pointer">
                                        <option value="all" {{ $rekapYear === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                                        @foreach (range((int) now()->format('Y') - 4, (int) now()->format('Y') + 1) as $year)<option value="{{ $year }}" {{ $rekapYear !== 'all' && (int) $rekapYear === $year ? 'selected' : '' }}>{{ $year }}</option>@endforeach
                                    </select>
                                </div>

                                <div class="px-2 flex items-center">
                                    <button type="button" onclick="document.getElementById('downloadModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold flex items-center gap-2 hover:bg-slate-800 transition-all whitespace-nowrap ml-2">
                                        <i class="fas fa-download"></i> Download Excel/PDF
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Popup Modal for Download Options -->
                <div id="downloadModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden transform transition-all">
                        <div class="p-6">
                            <h3 class="text-lg font-extrabold text-slate-900 mb-2">Pilih Format Laporan</h3>
                            <p class="text-sm text-slate-500 font-medium mb-6">Pilih format file yang ingin Anda unduh untuk rekap absensi bulan ini.</p>
                            
                            <div class="flex flex-col gap-3">
                                <button type="button" onclick="const f = document.getElementById('recapFilterForm'); f.action='{{ route('admin.attendance.export', 'excel') }}'; f.submit(); f.action='/admin/absensi'; document.getElementById('downloadModal').classList.add('hidden');" class="w-full flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-[#059669] hover:bg-emerald-50 transition-all group">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-[#059669]/10 text-[#059669] flex items-center justify-center text-lg">
                                            <i class="fas fa-file-excel"></i>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-sm font-bold text-slate-900 group-hover:text-[#059669]">Format Excel</div>
                                            <div class="text-[11px] font-medium text-slate-500">.xlsx / dapat diedit</div>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-right text-slate-300 group-hover:text-[#059669]"></i>
                                </button>
                                
                                <button type="button" onclick="const f = document.getElementById('recapFilterForm'); f.action='{{ route('admin.attendance.export', 'pdf') }}'; f.submit(); f.action='/admin/absensi'; document.getElementById('downloadModal').classList.add('hidden');" class="w-full flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-[#dc2626] hover:bg-red-50 transition-all group">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-[#dc2626]/10 text-[#dc2626] flex items-center justify-center text-lg">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-sm font-bold text-slate-900 group-hover:text-[#dc2626]">Format PDF</div>
                                            <div class="text-[11px] font-medium text-slate-500">.pdf / siap cetak</div>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-right text-slate-300 group-hover:text-[#dc2626]"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-end">
                            <button type="button" onclick="document.getElementById('downloadModal').classList.add('hidden')" class="px-5 py-2 rounded-xl text-sm font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-200 transition-all">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                    @foreach ([
                        ['label' => 'Total Karyawan', 'value' => $employeesCount, 'icon' => 'fa-users', 'theme' => 'primary'],
                        ['label' => 'Hadir', 'value' => $stats['present'] ?? 0, 'icon' => 'fa-check-circle', 'theme' => 'success'],
                        ['label' => 'Terlambat', 'value' => $stats['late'] ?? 0, 'icon' => 'fa-clock', 'theme' => 'warning'],
                        ['label' => 'Absen Lapangan', 'value' => $attendances->where('check_in_method', 'field')->count(), 'icon' => 'fa-map-location-dot', 'theme' => 'success'],
                        ['label' => 'Absen Kantor', 'value' => $attendances->where('check_in_method', '!=', 'field')->count(), 'icon' => 'fa-building', 'theme' => 'info'],
                    ] as $stat)
                        <x-stat-card 
                            title="{{ $stat['label'] }}" 
                            value="{{ $stat['value'] }}" 
                            icon="fas {{ $stat['icon'] }}" 
                            colorTheme="{{ $stat['theme'] ?? 'primary' }}" 
                        />
                    @endforeach
                </div>

                <!-- ── 2. ALUR ABSENSI ── -->
                <div class="mb-8 bg-gradient-to-br from-[#1599d3]/10 to-transparent border border-[#1599d3]/20 rounded-3xl p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-[#1599d3]">
                            <i class="fas fa-lightbulb text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Panduan Singkat</h3>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Alur kerja sistem absensi</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
                        <!-- Connecting Line (Desktop Only) -->
                        <div class="hidden md:block absolute top-1/2 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-[#1599d3]/0 via-[#1599d3]/20 to-[#1599d3]/0 -translate-y-1/2 z-0"></div>

                        <!-- Step 1 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">1</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Admin</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Pilih lokasi & tampilkan QR</p>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">2</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Karyawan</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Login di <span class="bg-slate-100 px-1.5 py-0.5 rounded text-[#1599d3] font-bold">/absensi</span> lewat HP, scan QR</p>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">3</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Sistem</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Validasi QR + GPS, catat absensi</p>
                        </div>
                    </div>
                </div>

                <!-- ── 3. TABEL + QR ── -->
                <div class="grid grid-cols-1 gap-6 mt-8"> <!-- jarak atas lebih besar -->
                    <!-- TABEL ABSENSI -->
                    <div class="card-section">
                        <div class="card-header" style="flex-direction: column; align-items: stretch; gap: 16px;">
                            <!-- Top Row: Title -->
                            <div>
                                <h2><i class="fas fa-users text-[#1599d3]"></i> Detail Kehadiran Karyawan</h2>
                                <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                                    Klik baris karyawan untuk melihat log harian secara rinci.
                                </p>
                            </div>
                            
                            <!-- Bottom Row: Filter Form -->
                            <form action="/admin/absensi" method="GET" style="display:flex; justify-content: space-between; align-items:center; margin:0; flex-wrap:wrap; gap: 16px; width: 100%;">
                                @if($rekapPeriod)
                                <input type="hidden" name="month" value="{{ $rekapPeriod }}">
                                @endif
                                
                                <!-- Left Side: Search -->
                                <div style="position:relative; flex-grow: 1; max-width: 300px;">
                                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); font-size:0.8rem; color:var(--text-muted);"></i>
                                    <input type="text" id="employeeSearch" name="search" value="{{ request('search') }}" placeholder="Cari nama karyawan..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); outline:none; font-weight:500; width: 100%;">
                                </div>
                                
                                <!-- Right Side: Status Filter & Reset -->
                                <div style="display:flex; gap:8px; align-items:center;">
                                    <div style="position:relative;">
                                        <select name="status" onchange="this.form.submit()" style="padding: 8px 36px 8px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); cursor:pointer; outline:none; font-weight:600; appearance: none; -webkit-appearance: none;">
                                            <option value="">Semua Status</option>
                                            <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Hadir</option>
                                            <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>Terlambat</option>
                                            <option value="missing" {{ request('status') === 'missing' ? 'selected' : '' }}>Belum Absen</option>
                                        </select>
                                        <i class="fas fa-chevron-down" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); font-size:0.7rem; color:var(--text-muted); pointer-events:none;"></i>
                                    </div>
                                    @if(request('search') || request('status'))
                                    <a href="/admin/absensi?month={{ $rekapPeriod }}" style="color:#dc2626; font-size:1rem; padding: 6px; display:flex; align-items:center; border-radius: 6px; background: rgba(220, 38, 38, 0.1);" title="Reset Filter" class="hover:bg-red-100 transition-all">
                                        <i class="fas fa-times"></i>
                                    </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                        <div class="table-wrap">
                            <x-table>
                                <x-table.head>
                                    <x-table.row>
                                        <x-table.heading>Nama Karyawan</x-table.heading>
                                        <x-table.heading>Absen Kantor</x-table.heading>
                                        <x-table.heading>Absen Lapangan</x-table.heading>
                                        <x-table.heading>Kehadiran</x-table.heading>
                                        <x-table.heading>Status (Terakhir)</x-table.heading>
                                        <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                                    </x-table.row>
                                </x-table.head>
                                <tbody>
                                    @forelse ($recapEmployees as $employee)
                                        @php
                                            $attendance = $attendances->where('employee_id', $employee->id)->sortByDesc('attendance_date')->first();
                                            $employeeRecords = $attendances->where('employee_id', $employee->id)->sortBy('attendance_date')->values();
                                            $isField = $attendance?->check_in_method === 'field';
                                            $locationText = $attendance ? ($isField ? ($attendance->check_in_address ?: $attendance->check_in_latitude . ', ' . $attendance->check_in_longitude) : ($attendance->workLocation?->name ?? 'Kantor')) : '-';
                                            $noteText = $attendance ? ($attendance->check_out_activity ?: $attendance->check_in_activity ?: $attendance->note ?: '-') : '-';
                                            $statusLabel = ! $attendance ? 'Belum absen' : ($attendance->status === 'late' ? 'Terlambat' : 'Hadir');
                                            $statusClass = ! $attendance ? 'badge-missing' : ($attendance->status === 'late' ? 'badge-late' : 'badge-present');
                                            $photo = $attendance ? ($attendance->check_out_selfie_path ?: $attendance->check_in_selfie_path) : null;
                                            $coordinates = $attendance ? trim(($attendance->check_in_latitude ?? '-') . ', ' . ($attendance->check_in_longitude ?? '-')) : '-';
                                            $initial = strtoupper(mb_substr($employee->name, 0, 1));
                                            $employeePhoto = $employee->photo_path ? asset('storage/'.$employee->photo_path) : '';
                                            $recordsData = $employeeRecords->map(function ($record) {
                                                $field = $record->check_in_method === 'field';
                                                return [
                                                    'date' => $record->attendance_date->format('d M Y'), 'day' => $record->attendance_date->translatedFormat('l'),
                                                    'in' => $record->check_in_at?->format('H:i') ?? '-', 'out' => $record->check_out_at?->format('H:i') ?? '-',
                                                    'method' => $field ? 'Lapangan' : 'Kantor',
                                                    'location' => $field ? ($record->check_in_address ?: 'Koordinat lapangan') : ($record->workLocation?->name ?? 'Kantor'),
                                                    'note' => $record->check_out_activity ?: $record->check_in_activity ?: $record->note ?: '-',
                                                    'status' => $record->status === 'late' ? 'Terlambat' : 'Hadir',
                                                ];
                                            });
                                        @endphp
                                        <x-table.row data-name="{{ $employee->name }}" data-code="{{ $employee->employee_code }}" data-division="{{ $employee->division ?: '-' }}" data-initial="{{ $initial }}" data-photo="{{ $employeePhoto }}" data-records="{{ json_encode($recordsData) }}">
                                            <x-table.cell>
                                                <div class="flex items-center gap-3">
                                                    <div class="relative w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200/60 overflow-hidden shadow-sm">
                                                        <i class="fas fa-user text-slate-400"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-slate-800 text-xs leading-tight">{{ $employee->name }}</p>
                                                        <p class="text-[10px] font-semibold text-slate-500 mt-0.5 tracking-wider">{{ $employee->employee_code }}</p>
                                                    </div>
                                                </div>
                                            </x-table.cell>
                                            <x-table.cell>
                                                <div class="flex flex-col py-0.5">
                                                    <p class="font-bold text-slate-800 text-xs line-clamp-1">{{ $employeeRecords->where('check_in_method', '!=', 'field')->count() }}</p>
                                                    <p class="text-[10px] font-semibold text-slate-500 mt-0.5 line-clamp-1">KANTOR</p>
                                                </div>
                                            </x-table.cell>
                                            <x-table.cell>
                                                <div class="flex flex-col py-0.5">
                                                    <p class="font-bold text-slate-800 text-xs line-clamp-1">{{ $employeeRecords->where('check_in_method', 'field')->count() }}</p>
                                                    <p class="text-[10px] font-semibold text-slate-500 mt-0.5 line-clamp-1">LAPANGAN</p>
                                                </div>
                                            </x-table.cell>
                                            <x-table.cell>
                                                <div>
                                                    <div class="text-sm font-bold text-blue-600 text-base">
                                                        {{ $employeeRecords->count() }}
                                                    </div>
                                                    <div class="text-[10px] text-slate-500 font-semibold mt-0.5">HARI KERJA</div>
                                                </div>
                                            </x-table.cell>
                                            <x-table.cell>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $statusClass === 'badge-present' ? 'bg-emerald-50 text-emerald-600 border-emerald-50' : ($statusClass === 'badge-late' ? 'bg-amber-50 text-amber-600 border-amber-50' : 'bg-slate-50 text-slate-600 border-slate-50') }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </x-table.cell>
                                            <x-table.cell style="text-align:right;">
                                                <div style="display:flex;justify-content:flex-end;gap:4px;">
                                                    <a href="{{ route('admin.attendance.employee-detail', ['employee' => $employee, 'month' => $rekapPeriod]) }}" class="inline-flex items-center justify-center gap-1.5 h-8 px-3 text-xs font-bold text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm disabled:opacity-50 cursor-pointer" title="Lihat Rekap">
                                                        <i class="fas fa-eye text-[14px]"></i> Detail
                                                    </a>
                                                </div>
                                            </x-table.cell>
                                        </x-table.row>
                                    @empty
                                        <x-table.row><x-table.cell colspan="6" style="padding-top:2rem; padding-bottom:2rem; text-align:center; color:var(--text-muted);"><i class="fas fa-users text-2xl block mb-2 opacity-40"></i>Belum ada karyawan aktif.</x-table.cell></x-table.row>
                                    @endforelse
                                </tbody>
                            </x-table>
                        </div>
                    </div>

                    <!-- ── QR CARD (1 QR saja) ── -->
                    @if (false)
                    <div class="qr-card">
                        <h3 class="text-lg font-black flex items-center gap-2">
                            <i class="fas fa-qrcode text-[#1599d3]"></i> QR Absensi
                        </h3>
                        <p class="text-sm text-[var(--text-secondary)] mb-3">Satu QR aktif digunakan seluruh karyawan dan dapat dicetak untuk area kantor.</p>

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
                            </div>

                            <div class="token-box">
                                <span class="token">{{ $activeToken->token }}</span>
                                <button class="copy-btn copy-token" data-token="{{ $activeToken->token }}">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>

                            <div class="expiry">
                                <span>Dibuat {{ $activeToken->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                                <span class="status text-emerald-500"><i class="fas fa-circle-check"></i> Aktif</span>
                            </div>

                            <div class="btn-group">
                                <button class="btn btn-outline qr-open-btn"
                                    data-qr-src="{{ $qrUrl }}"
                                    data-qr-title="{{ $selectedLocation->name ?? 'Absensi' }}"
                                    data-qr-token="{{ $activeToken->token }}"
                                    data-qr-expires="Aktif sejak {{ $activeToken->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB"
                                    data-qr-count="{{ $attendances->where('work_location_id', $selectedLocation->id)->count() }}">
                                    <i class="fas fa-expand"></i> Perbesar QR
                                </button>
                                <a class="btn btn-outline" href="{{ route('admin.attendance.qr.download', 'png') }}"><i class="fas fa-download"></i> PNG</a>
                                <a class="btn btn-outline" href="{{ route('admin.attendance.qr.download', 'pdf') }}"><i class="fas fa-file-pdf"></i> PDF</a>
                                <form action="/admin/absensi/token" method="POST" class="contents">
                                    @csrf
                                    <input type="hidden" name="work_location_id" value="{{ $selectedLocation->id }}">
                                    <button class="btn btn-primary" type="submit" onclick="return confirm('Apakah Anda yakin ingin membuat QR Code baru? QR Code lama tidak akan dapat digunakan lagi.')"><i class="fas fa-sync-alt"></i> Generate Baru</button>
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
                    @endif

                </div>

            



        </main>
    </div>

    <div class="modal-overlay" id="attendanceModal">
        <div class="modal-box attendance-modal">
            <div class="modal-header"><h2><i class="fas fa-clipboard-list text-[#1599d3] mr-2"></i>Rekap Absensi</h2><button type="button" class="close-btn" id="attendanceModalClose"><i class="fas fa-times"></i></button></div>
            <div class="employee-recap-head">
                <div class="employee-profile-summary"><img id="employeeRecapPhoto" class="employee-profile-photo" alt="Foto karyawan" hidden><span id="employeeRecapInitial" class="employee-profile-placeholder">—</span><div><strong id="employeeRecapName">—</strong><small id="employeeRecapCode">—</small><small id="employeeRecapDivision">—</small></div></div>
                <div class="employee-stat-grid">
                    <div class="employee-stat"><span>Total hari kerja</span><strong id="recapDays">0</strong></div><div class="employee-stat"><span>Hadir</span><strong id="recapPresent">0</strong></div><div class="employee-stat"><span>Terlambat</span><strong id="recapLate">0</strong></div><div class="employee-stat"><span>Absen kantor</span><strong id="recapOffice">0</strong></div><div class="employee-stat"><span>Absen lapangan</span><strong id="recapField">0</strong></div><div class="employee-stat"><span>Tidak hadir</span><strong id="recapAbsent">0</strong></div>
                </div>
            </div>
            <div class="mt-4">
                <x-table>
                    <x-table.head>
                        <x-table.row>
                            <x-table.heading>No</x-table.heading>
                            <x-table.heading>Tanggal</x-table.heading>
                            <x-table.heading>Hari</x-table.heading>
                            <x-table.heading>Jam Masuk</x-table.heading>
                            <x-table.heading>Jam Pulang</x-table.heading>
                            <x-table.heading>Jenis Absen</x-table.heading>
                            <x-table.heading>Lokasi</x-table.heading>
                            <x-table.heading>Keterangan</x-table.heading>
                            <x-table.heading>Status</x-table.heading>
                        </x-table.row>
                    </x-table.head>
                    <tbody id="employeeRecapRows"></tbody>
                </x-table>
            </div>
            <div id="employeeRecapEmpty" class="py-8 text-center text-[var(--text-muted)]" hidden>Belum ada absensi pada periode ini.</div>
            </div>
        </div>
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

    
@endsection

@push('scripts')
<script>

        (function() {
            'use strict';

            const recapForm = document.getElementById('recapFilterForm');
            if (recapForm) recapForm.addEventListener('submit', function() {
                document.getElementById('periodValue').value = document.getElementById('filterYear').value + '-' + document.getElementById('filterMonth').value;
            });

            const attendanceModal = document.getElementById('attendanceModal');
            const closeAttendanceModal = () => attendanceModal.classList.remove('active');
            document.querySelectorAll('.attendance-detail-button').forEach((button) => button.addEventListener('click', function() {
                const row = this.closest('tr');
                const records = JSON.parse(row.dataset.records || '[]');
                const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' })[char]);
                document.getElementById('employeeRecapName').textContent = row.dataset.name || '—';
                document.getElementById('employeeRecapCode').textContent = row.dataset.code || '—';
                document.getElementById('employeeRecapDivision').textContent = row.dataset.division || '—';
                const photo = document.getElementById('employeeRecapPhoto');
                const initial = document.getElementById('employeeRecapInitial');
                photo.hidden = !row.dataset.photo;
                photo.src = row.dataset.photo || '';
                initial.hidden = Boolean(row.dataset.photo);
                initial.textContent = row.dataset.initial || '—';
                const present = records.filter((record) => record.status === 'Hadir').length;
                const late = records.filter((record) => record.status === 'Terlambat').length;
                const office = records.filter((record) => record.method === 'Kantor').length;
                const field = records.filter((record) => record.method === 'Lapangan').length;
                document.getElementById('recapDays').textContent = records.length;
                document.getElementById('recapPresent').textContent = present;
                document.getElementById('recapLate').textContent = late;
                document.getElementById('recapOffice').textContent = office;
                document.getElementById('recapField').textContent = field;
                document.getElementById('recapAbsent').textContent = 0;
                const recapRows = document.getElementById('employeeRecapRows');
                recapRows.innerHTML = records.map((record, index) => {
                    const tailwindBadge = record.status === 'Terlambat' ? 'bg-amber-50 text-amber-600 border-amber-50' : 'bg-emerald-50 text-emerald-600 border-emerald-50';
                    const tailwindMethod = record.method === 'Lapangan' ? 'bg-emerald-50 text-emerald-600 border-emerald-50' : 'bg-blue-50 text-blue-600 border-blue-50';
                    const methodIcon = record.method === 'Lapangan' ? 'fa-location-dot' : 'fa-building';
                    return `<tr class="border-b border-[#f5f5f5] transition-colors hover:bg-[#fafafa]/50 bg-white">
                        <td class="px-6 py-4 align-middle font-bold text-xs text-slate-800">${index + 1}</td>
                        <td class="px-6 py-4 align-middle font-bold text-xs text-slate-800">${escapeHtml(record.date)}</td>
                        <td class="px-6 py-4 align-middle text-[10px] font-semibold text-slate-500 tracking-wider uppercase">${escapeHtml(record.day)}</td>
                        <td class="px-6 py-4 align-middle font-bold text-xs text-slate-800">${escapeHtml(record.in)}</td>
                        <td class="px-6 py-4 align-middle font-bold text-xs text-slate-800">${escapeHtml(record.out)}</td>
                        <td class="px-6 py-4 align-middle"><span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border ${tailwindMethod}"><i class="fas ${methodIcon} mr-1 text-[10px]"></i>${escapeHtml(record.method)}</span></td>
                        <td class="px-6 py-4 align-middle text-xs text-slate-500 font-medium max-w-[150px] truncate" title="${escapeHtml(record.location)}">${escapeHtml(record.location)}</td>
                        <td class="px-6 py-4 align-middle text-xs text-slate-500 font-medium max-w-[150px] truncate" title="${escapeHtml(record.note)}">${escapeHtml(record.note)}</td>
                        <td class="px-6 py-4 align-middle"><span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border ${tailwindBadge}">${escapeHtml(record.status)}</span></td>
                    </tr>`;
                }).join('');
                document.getElementById('employeeRecapEmpty').hidden = records.length > 0;
                attendanceModal.classList.add('active');
            }));
            document.getElementById('attendanceModalClose').addEventListener('click', closeAttendanceModal);
            attendanceModal.addEventListener('click', function(event) { if (event.target === this) closeAttendanceModal(); });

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

            document.querySelectorAll('tr[data-photo]').forEach((row) => {
                const photo = row.dataset.photo;
                const avatar = row.querySelector('.employee-avatar');
                if (photo && avatar) avatar.innerHTML = `<img src="${photo}" alt="Foto profil">`;
            });
            
            const searchInput = document.getElementById('employeeSearch');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const term = e.target.value.toLowerCase();
                    document.querySelectorAll('tbody tr').forEach(row => {
                        const name = row.getAttribute('data-name') || '';
                        const code = row.getAttribute('data-code') || '';
                        if (name.toLowerCase().includes(term) || code.toLowerCase().includes(term)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            setInterval(() => {
                const isSearching = searchInput && (document.activeElement === searchInput || searchInput.value.trim() !== '');
                if (!document.hidden && !modal.classList.contains('active') && !isSearching) {
                    window.location.reload();
                }
            }, 20000);

        })();
    </script>
@endpush
