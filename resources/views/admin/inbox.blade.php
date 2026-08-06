@extends('admin.layouts.app')

@section('title', 'Admin Pesan Masuk - Mitra Reka')
@section('page_badge', 'Inbox')
@section('page_title', 'Pesan Masuk')

@push('styles')
<style>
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
        }
        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            margin-top: 2px;
            line-height: 1.1;
            color: var(--text-primary);
        }
        .stat-card .stat-icon {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ─── Message List ─── */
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

        /* Style untuk stat-card dan alert tetap dipertahankan */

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

        /* ─── Animasi ─── */
        .stat-card { opacity: 0; animation: fadeUp 0.4s ease forwards; }
        .stat-card:nth-child(1) { animation-delay: 0.04s; }
        .stat-card:nth-child(2) { animation-delay: 0.08s; }
        .stat-card:nth-child(3) { animation-delay: 0.12s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.18s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .card-section { animation: none; opacity: 1; }
        }

        /* ─── 3D hover effect pada card section ─── */
        .card-section {
            transition: transform 0.08s ease-out, box-shadow 0.3s ease;
            transform-style: preserve-3d;
            perspective: 800px;
            will-change: transform;
        }
        @media (min-width: 1025px) and (pointer: fine) {
            .card-section:hover {
                box-shadow: 0 16px 40px var(--shadow-color);
            }
        }
</style>
@endpush

@section('content')
@php
        $unreadSidebarCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $unreadMessagesCount = $messages->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
    @endphp



                <!-- Alert -->
                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- ── STATISTIK ── -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <x-stat-card 
                        icon="fas fa-inbox"
                        title="Total Pesan"
                        :value="$messages->count()"
                        subtitle="Semua pesan masuk"
                        colorTheme="primary"
                    />
                    <x-stat-card 
                        icon="fas fa-envelope"
                        title="Belum Dibaca"
                        :value="$unreadMessagesCount"
                        subtitle="Pesan baru"
                        colorTheme="warning"
                    />
                    <x-stat-card 
                        icon="fas fa-reply"
                        title="Belum Diproses"
                        :value="$unrepliedMessagesCount"
                        subtitle="Perlu ditindaklanjuti"
                        colorTheme="error"
                    />
                    <x-stat-card 
                        icon="fas fa-robot"
                        title="Sumber Aktif"
                        value="MIRA"
                        subtitle="Asisten AI"
                        colorTheme="success"
                    />
                </div>

                <!-- ── DAFTAR PESAN ── (dengan jarak tambahan mt-8) -->
                <div class="card-section mt-8">
                    <div class="card-header">
                        <h2><i class="fas fa-inbox"></i> Data dari MIRA</h2>
                        <span class="text-sm text-[var(--text-secondary)]">Pesan baru otomatis ditandai dibaca setelah halaman ini dibuka.</span>
                    </div>

                    <div>
                        <x-table>
                            <x-table.head>
                                <x-table.row>
                                    <x-table.heading>Pengirim</x-table.heading>
                                    <x-table.heading>Kontak</x-table.heading>
                                    <x-table.heading>Pesan</x-table.heading>
                                    <x-table.heading>Status</x-table.heading>
                                    <x-table.heading style="text-align:right;">Waktu & Sumber</x-table.heading>
                                </x-table.row>
                            </x-table.head>
                            <tbody>
                                @forelse ($messages as $message)
                                    <x-table.row>
                                        <x-table.cell>
                                            <div class="flex items-center gap-3">
                                                <div class="relative w-9 h-9 rounded-xl {{ ! $message->read_at ? 'bg-blue-50 text-blue-600 border-blue-200' : 'bg-slate-50 text-slate-400 border-slate-200' }} flex items-center justify-center shrink-0 border overflow-hidden shadow-sm">
                                                    <i class="fas {{ ! $message->read_at ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-800 text-xs leading-tight flex items-center gap-2">
                                                        {{ $message->name }}
                                                        @if (! $message->read_at)
                                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-blue-100 text-blue-700">Baru</span>
                                                        @endif
                                                    </p>
                                                    <p class="text-[10px] font-semibold text-slate-500 mt-0.5 tracking-wider uppercase">{{ $message->company ?: 'Tanpa perusahaan' }}</p>
                                                </div>
                                            </div>
                                        </x-table.cell>
                                        <x-table.cell>
                                            <div class="flex flex-col py-0.5">
                                                <p class="font-bold text-blue-600 text-xs line-clamp-1"><i class="fas fa-envelope mr-1 opacity-50"></i> {{ $message->email }}</p>
                                                @if($message->phone)<p class="text-[10px] font-semibold text-slate-500 mt-0.5 line-clamp-1"><i class="fas fa-phone mr-1 opacity-50"></i> {{ $message->phone }}</p>@endif
                                            </div>
                                        </x-table.cell>
                                        <x-table.cell>
                                            <div class="flex flex-col py-0.5">
                                                <p class="text-[10px] font-semibold text-slate-400 mb-0.5 tracking-wider uppercase">Pesan dari pengunjung</p>
                                                <p class="font-semibold text-slate-600 text-[11px] line-clamp-2 max-w-md">{{ $message->message ?: 'Pengunjung baru mengisi data kontak.' }}</p>
                                            </div>
                                        </x-table.cell>
                                        <x-table.cell>
                                            @if($message->replied_at)
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border bg-emerald-50 text-emerald-600 border-emerald-50">
                                                    <i class="fas fa-check mr-1 text-[10px]"></i> Sudah diproses
                                                </span>
                                            @else
                                                <form action="{{ route('admin.contact-messages.reply', $message->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 h-7 px-3 text-[10px] font-bold text-rose-600 bg-rose-50 border border-rose-100 rounded-md hover:bg-rose-100 hover:text-rose-700 transition-colors cursor-pointer" title="Pesan baru — tandai sudah diproses">
                                                        <i class="fas fa-circle text-[8px]"></i> Baru · Proses
                                                    </button>
                                                </form>
                                            @endif
                                        </x-table.cell>
                                        <x-table.cell style="text-align:right;">
                                            <div class="flex flex-col items-end py-0.5 gap-1.5">
                                                <div>
                                                    <span class="font-bold text-slate-800 text-xs">Isi form: {{ $message->created_at->format('d M Y H:i') }}</span>
                                                </div>
                                                <span class="text-[10px] font-semibold text-slate-500">Pesan terakhir: {{ $message->updated_at->format('d M Y H:i') }}</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider border bg-slate-50 text-slate-500 border-slate-200">
                                                    {{ $message->source }}
                                                </span>
                                            </div>
                                        </x-table.cell>
                                    </x-table.row>
                                @empty
                                    <x-table.row><x-table.cell colspan="5" style="padding-top:3rem; padding-bottom:3rem; text-align:center; color:var(--text-muted);">
                                        <i class="fas fa-inbox text-3xl block mb-3 opacity-30"></i>
                                        <p class="font-bold text-slate-800 mb-1">Belum ada pesan</p>
                                        <p class="text-xs text-slate-500">Data dari asisten AI MIRA akan muncul di sini.</p>
                                    </x-table.cell></x-table.row>
                                @endforelse
                            </tbody>
                        </x-table>
                    </div>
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
