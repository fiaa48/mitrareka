@extends('admin.layouts.app')

@section('title', 'Admin Layanan - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Layanan')

@push('styles')
<style>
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

        /* ─── Stats Card ─── */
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
            display: flex;
            align-items: center;
            gap: 0.5rem;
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

        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            min-width: 600px;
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
        .badge-live {
            background: rgba(21,153,211,0.10);
            color: #0c62a2;
        }
        .badge-draft {
            background: rgba(0,0,0,0.05);
            color: var(--text-muted);
        }
        .badge-type {
            background: rgba(21,153,211,0.06);
            color: #1599d3;
            font-size: 0.55rem;
            font-weight: 700;
            padding: 0.15rem 0.6rem;
            border-radius: 100px;
            margin-left: 6px;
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
            gap: 4px;
        }
        .btn-delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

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
        .alert-error {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(239,68,68,0.05);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
            margin-bottom: 1.25rem;
        }

        /* ─── MODAL KONFIRMASI HAPUS ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 28px 32px;
            max-width: 480px;
            width: 90%;
            box-shadow: 0 24px 64px rgba(0,0,0,0.2);
            animation: modalIn 0.25s ease;
            border: 1px solid var(--border-color);
        }
        @keyframes modalIn {
            0% { opacity: 0; transform: scale(0.92) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-box .modal-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .modal-box .modal-header .icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .modal-box .modal-header h3 {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
        }
        .modal-box .modal-body {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .modal-box .modal-body strong {
            color: var(--text-primary);
        }
        .modal-box .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }
        .modal-box .modal-footer .btn-cancel {
            padding: 8px 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .modal-box .modal-footer .btn-cancel:hover {
            background: var(--hover-bg);
        }
        .modal-box .modal-footer .btn-danger {
            padding: 8px 20px;
            border-radius: 10px;
            border: none;
            background: #dc2626;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .modal-box .modal-footer .btn-danger:hover {
            background: #b91c1c;
            transform: scale(1.02);
        }

        /* ─── Animasi ─── */
        .stat-card { opacity: 0; animation: fadeUp 0.4s ease forwards; }
        .stat-card:nth-child(1) { animation-delay: 0.04s; }
        .stat-card:nth-child(2) { animation-delay: 0.08s; }
        .stat-card:nth-child(3) { animation-delay: 0.12s; }
        .filter-frame { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.14s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.18s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .filter-frame, .card-section { animation: none; opacity: 1; }
        }
</style>
@endpush

@section('content')
@php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $constructionCount = $services->where('type', 'construction')->count();
        $nonConstructionCount = $services->where('type', 'non_construction')->count();
        $publishedCount = $services->where('is_published', true)->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
    @endphp

    <!-- Header Section -->
    <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fas fa-handshake" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
        </div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                    <i class="fas fa-handshake text-2xl text-[#1599d3]"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Layanan Perusahaan</h1>
                    <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola daftar layanan konstruksi maupun non-konstruksi yang ditawarkan.</p>
                </div>
            </div>
        </div>
    </div>

                <!-- Alert -->
                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i> Data belum tersimpan. Buka form tambah layanan dan cek lagi field wajib.
                    </div>
                @endif

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <x-stat-card 
                        title="Total Layanan"
                        value="{{ $services->count() }}"
                        icon="fas fa-cubes"
                        colorTheme="primary"
                    />
                    <x-stat-card 
                        title="Konstruksi"
                        value="{{ $constructionCount }}"
                        icon="fas fa-hard-hat"
                        colorTheme="warning"
                    />
                    <x-stat-card 
                        title="Non-Konstruksi"
                        value="{{ $nonConstructionCount }}"
                        icon="fas fa-file-alt"
                        colorTheme="success"
                    />
                </div>

                <!-- Table Card -->
                <div class="card-section">
                    <div class="card-header">
                        <div style="display:flex; flex-direction:column; gap:12px; align-items:flex-start;">
                            <div>
                                <h2><i class="fas fa-list-ul"></i> {{ $selectedCategory && isset($categories[$selectedCategory]) ? $categories[$selectedCategory]['label'] : 'Daftar Layanan' }}</h2>
                                <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                                    Menampilkan daftar semua layanan. Gunakan fitur pencarian atau klik judul kolom untuk mengurutkan.
                                </p>
                            </div>
                            
                            <!-- Inline Filter Form (Left Side) -->
                            <form method="GET" action="{{ route('layanan.index') }}" style="display:flex; gap:8px; align-items:center; margin:0; flex-wrap:wrap;">
                                <input type="hidden" name="category" value="{{ request('category') }}">
                                <!-- Search -->
                                <div style="position:relative;">
                                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); width: 200px; outline:none;" onkeypress="if(event.key === 'Enter') this.form.submit()">
                                </div>
                                
                                <!-- Filter Jenis -->
                                <div style="position:relative;">
                                    <i class="fas fa-filter" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                                    <select name="type" onchange="this.form.submit()" style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); cursor:pointer; outline:none;">
                                        <option value="">Semua Jenis</option>
                                        <option value="construction" @selected(request('type') === 'construction')>Konstruksi</option>
                                        <option value="non_construction" @selected(request('type') === 'non_construction')>Non-Konstruksi</option>
                                    </select>
                                </div>

                                <!-- Reset (tampil jika ada filter aktif) -->
                                @if(request('search') || request('type'))
                                    <a href="{{ route('layanan.index', ['category' => request('category')]) }}" style="color:#dc2626; font-size:0.9rem; padding: 4px; display:flex; align-items:center;" title="Reset Filter">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>

                        <!-- Action Buttons (Right Side) -->
                        <div style="display:flex;gap:12px;flex-wrap:wrap; align-items:center;">
                            <a href="{{ route('admin.survey-services.index') }}" class="btn-primary" style="background:#0f766e;">
                                <i class="fas fa-map-marked-alt"></i> Jasa Survei
                            </a>
                            <a href="/admin/layanan/create" class="btn-primary">
                                <i class="fas fa-plus"></i> Tambah Layanan
                            </a>
                        </div>
                    </div>

                    <x-table>
                        <x-table.head>
                            <x-table.row>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_dir' => request('sort_by') == 'title' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        Layanan 
                                        @if(request('sort_by') == 'title')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'code', 'sort_dir' => request('sort_by') == 'code' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        Kode 
                                        @if(request('sort_by') == 'code')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'is_published', 'sort_dir' => request('sort_by') == 'is_published' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        Status 
                                        @if(request('sort_by') == 'is_published')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                            </x-table.row>
                        </x-table.head>
                        <tbody>
                            @forelse ($services as $service)
                                <x-table.row>
                                    <x-table.cell>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            @if ($service->imageUrl())
                                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color);">
                                            @else
                                                <div style="width:40px;height:40px;border-radius:8px;background:var(--bg-body);display:flex;align-items:center;justify-content:center;font-size:0.6rem;color:var(--text-muted);border:1px solid var(--border-color);">—</div>
                                            @endif
                                            <div>
                                                <div style="font-weight:700;font-size:0.9rem;">{{ $service->title }}</div>
                                                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">{{ $service->type === 'construction' ? 'Konstruksi' : 'Non-Konstruksi' }}</div>
                                            </div>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell style="font-size:0.85rem;color:var(--text-secondary);">
                                        {{ $service->service_code ?: '—' }}
                                    </x-table.cell>
                                    <x-table.cell>
                                        <span class="badge-status {{ $service->is_published ? 'badge-live' : 'badge-draft' }}">
                                            {{ $service->is_published ? 'Live' : 'Draft' }}
                                        </span>
                                    </x-table.cell>
                                    <x-table.cell style="text-align:right;">
                                        <div style="display:flex;justify-content:flex-end;gap:8px;">
                                            <a href="/admin/layanan/{{ $service->id }}/edit" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:var(--text-secondary);background:var(--bg-body);border:1px solid var(--border-color);text-decoration:none;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" onclick="confirmDialog({
                                                title: 'Hapus Layanan?',
                                                description: 'Apakah Anda yakin ingin menghapus layanan {{ addslashes($service->title) }}?',
                                                confirmText: 'Ya, Hapus!',
                                                cancelText: 'Batal',
                                                variant: 'destructive',
                                                onConfirm: () => document.getElementById('form-delete-{{ $service->id }}').submit()
                                            })" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:#dc2626;background:transparent;border:1px solid #fca5a5;cursor:pointer;">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                            <form action="{{ route('layanan.destroy', $service) }}" method="POST" id="form-delete-{{ $service->id }}" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </x-table.cell>
                                </x-table.row>
                            @empty
                                <x-table.row>
                                    <x-table.cell colspan="4" style="padding:32px 16px;text-align:center;color:var(--text-muted);">
                                        <i class="fas fa-box-open" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3;"></i>
                                        <p style="font-weight:600;">Belum ada layanan</p>
                                        <p style="font-size:0.85rem;">Tambahkan layanan pertama melalui tombol di atas.</p>
                                    </x-table.cell>
                                </x-table.row>
                            @endforelse
                        </tbody>
                    </x-table>
                </div>
            

</main>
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

        })();
    </script>
@endpush