@extends('admin.layouts.app')

@section('title', 'Admin Manajemen Admin - Mitra Reka')
@section('page_badge', 'Admin')
@section('page_title', 'Manajemen Admin')

@push('styles')
<style>
        /* Modal dan style sisa */

        /* ─── MODAL ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 100;
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 32px 36px;
            max-width: 440px;
            width: 90%;
            box-shadow: 0 24px 64px rgba(0,0,0,0.25);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn {
            0% { opacity: 0; transform: scale(0.92) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-box .modal-icon {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 12px;
        }
        .modal-box .modal-title {
            font-size: 1.2rem;
            font-weight: 800;
            text-align: center;
            color: var(--text-primary);
        }
        .modal-box .modal-desc {
            font-size: 0.9rem;
            color: var(--text-secondary);
            text-align: center;
            margin-top: 8px;
            line-height: 1.6;
        }
        .modal-box .modal-desc .sub {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: block;
            margin-top: 4px;
        }
        .modal-box .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            justify-content: center;
        }
        .modal-box .modal-actions .btn {
            padding: 0.6rem 1.8rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .modal-box .modal-actions .btn-cancel {
            background: var(--bg-body);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }
        .modal-box .modal-actions .btn-cancel:hover {
            background: var(--hover-bg);
        }
        .modal-box .modal-actions .btn-danger {
            background: #dc2626;
            color: #fff;
        }
        .modal-box .modal-actions .btn-danger:hover {
            background: #b91c1c;
            transform: scale(1.02);
        }
        .modal-box .modal-actions .btn-warning {
            background: #f59e0b;
            color: #fff;
        }
        .modal-box .modal-actions .btn-warning:hover {
            background: #d97706;
            transform: scale(1.02);
        }
        .modal-box .modal-actions .btn-success {
            background: #22c55e;
            color: #fff;
        }
        .modal-box .modal-actions .btn-success:hover {
            background: #16a34a;
            transform: scale(1.02);
        }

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
</style>
@endpush

@section('content')
@php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        // $currentAdmin = auth()->user();
        $currentAdmin = \App\Models\AdminProfile::current();

        $totalAdmins = $admins->count();
        $activeAdmins = $admins->where('is_active', true)->count();
        $inactiveAdmins = $admins->where('is_active', false)->count();
    @endphp



                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert-success" style="border-color:rgba(239,68,68,0.15);color:#b91c1c;background:rgba(239,68,68,0.05);">
                        <i class="fas fa-exclamation-circle" style="color:#ef4444;"></i> {{ $errors->first() }}
                    </div>
                @endif

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <x-stat-card
                        icon="fas fa-users"
                        title="Total Admin"
                        :value="$totalAdmins"
                        subtitle="Semua admin terdaftar"
                        colorTheme="primary"
                    />
                    <x-stat-card
                        icon="fas fa-user-check"
                        title="Aktif"
                        :value="$activeAdmins"
                        subtitle="Admin yang bisa login"
                        colorTheme="success"
                    />
                    <x-stat-card
                        icon="fas fa-user-slash"
                        title="Nonaktif"
                        :value="$inactiveAdmins"
                        subtitle="Akses dinonaktifkan"
                        colorTheme="warning"
                    />
                </div>

                <!-- ─── TABEL ─── -->
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-list-ul text-[#1599d3]"></i> Daftar Admin
                        </h2>
                        @if ($canManageAdmins && $admins->count() < $maxAdmins)
                            <a href="{{ route('admin.admins.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-xl font-bold text-sm bg-slate-900 text-white hover:bg-slate-800 transition-colors shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Admin
                            </a>
                        @else
                            <span class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-xl font-bold text-sm bg-slate-400 text-white opacity-70 cursor-not-allowed">
                                {{ $admins->count() >= $maxAdmins ? 'Maksimal 5 Admin' : 'Tambah Admin' }}
                            </span>
                        @endif
                    </div>

                    <div class="table-wrap">
                        <x-table>
                            <x-table.head>
                                <x-table.row>
                                    <x-table.heading>Admin</x-table.heading>
                                    <x-table.heading>Username</x-table.heading>
                                    <x-table.heading>Status</x-table.heading>
                                    <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                                </x-table.row>
                            </x-table.head>
                            <tbody>
                                @forelse ($admins as $admin)
                                    @php
                                        $initial = strtoupper(substr($admin->name, 0, 1));
                                    @endphp
                                    <x-table.row>
                                        <x-table.cell>
                                            <div class="flex items-center gap-3">
                                                <div class="relative w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200/60 overflow-hidden shadow-sm">
                                                    @if($admin->photo_path)
                                                        <img src="{{ asset('storage/' . $admin->photo_path) }}" alt="{{ $admin->name }}" class="w-full h-full object-cover" onerror="this.outerHTML='<span class=\'font-bold text-slate-400 text-xs\'>{{ $initial }}</span>'">
                                                    @else
                                                        <span class="font-bold text-slate-400 text-xs">{{ $initial }}</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-800 text-xs leading-tight">{{ $admin->name }}</p>
                                                    <p class="text-[10px] font-semibold text-slate-500 mt-0.5 tracking-wider">{{ $admin->role }}</p>
                                                </div>
                                            </div>
                                        </x-table.cell>
                                        <x-table.cell>
                                            <p class="font-bold text-slate-800 text-xs font-mono bg-slate-100 px-2 py-1 rounded inline-block">{{ $admin->loginUsername() }}</p>
                                        </x-table.cell>
                                        <x-table.cell>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $admin->is_active ? 'bg-emerald-50 text-emerald-600 border-emerald-50' : 'bg-rose-50 text-rose-600 border-rose-50' }}">
                                                {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </x-table.cell>
                                        <x-table.cell style="text-align:right;">
                                            <div class="flex justify-end gap-1">
                                                @if ($canManageAdmins || $admin->id === $currentAdmin->id)
                                                    <a href="{{ route('admin.admins.edit', $admin) }}" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors shadow-sm cursor-pointer" title="Edit">
                                                        <i class="fas fa-edit text-[12px]"></i>
                                                    </a>
                                                @else
                                                    <span class="inline-flex items-center justify-center h-8 w-8 text-slate-300 bg-white border border-slate-100 rounded-lg shadow-sm cursor-not-allowed">
                                                        <i class="fas fa-edit text-[12px]"></i>
                                                    </span>
                                                @endif

                                                @php
                                                    $deactivateDisabled = ! $canManageAdmins || $admin->isSatria();
                                                    $activateDisabled = ! $canManageAdmins;
                                                    $deleteDisabled = ! $canManageAdmins || $admin->isSatria() || $admin->id === $currentAdmin->id;
                                                @endphp

                                                @if ($admin->is_active)
                                                    <button type="button" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-amber-50 hover:text-amber-600 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" onclick="openDeactivateModal('{{ $admin->id }}', '{{ $admin->name }}')" {{ $deactivateDisabled ? 'disabled' : '' }} title="Nonaktifkan">
                                                        <i class="fas fa-user-slash text-[12px]"></i>
                                                    </button>
                                                    <form id="deactivate-form-{{ $admin->id }}" action="{{ route('admin.admins.deactivate', $admin) }}" method="POST" style="display:none;">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                @else
                                                    <button type="button" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" onclick="openActivateModal('{{ $admin->id }}', '{{ $admin->name }}')" {{ $activateDisabled ? 'disabled' : '' }} title="Aktifkan">
                                                        <i class="fas fa-check-circle text-[12px]"></i>
                                                    </button>
                                                    <form id="activate-form-{{ $admin->id }}" action="{{ route('admin.admins.activate', $admin) }}" method="POST" style="display:none;">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                @endif

                                                <button type="button" class="inline-flex items-center justify-center h-8 w-8 text-rose-500 bg-white border border-rose-200 rounded-lg hover:bg-rose-50 hover:text-rose-700 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" onclick="openDeleteModal('{{ $admin->id }}', '{{ $admin->name }}')" {{ $deleteDisabled ? 'disabled' : '' }} title="Hapus">
                                                    <i class="fas fa-trash text-[12px]"></i>
                                                </button>
                                                <form id="delete-form-{{ $admin->id }}" action="{{ route('admin.admins.destroy', $admin) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </x-table.cell>
                                    </x-table.row>
                                @empty
                                    <x-table.row><x-table.cell colspan="4" style="padding-top:3rem; padding-bottom:3rem; text-align:center; color:var(--text-muted);">
                                        <i class="fas fa-user-slash text-3xl block mb-3 opacity-30"></i>
                                        <p class="font-bold text-slate-800 mb-1">Belum ada admin</p>
                                        <p class="text-xs text-slate-500">Tambahkan admin pertama melalui tombol di atas.</p>
                                    </x-table.cell></x-table.row>
                                @endforelse
                            </tbody>
                        </x-table>
                    </div>
                </div>



</main>
    </div>

    <!-- ─── MODAL NONAKTIFKAN ─── -->
    <div class="modal-overlay" id="deactivateModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#f59e0b;">
                <i class="fas fa-user-slash"></i>
            </div>
            <div class="modal-title">Konfirmasi Nonaktifkan</div>
            <div class="modal-desc" id="deactivateModalDesc">
                Apakah Anda yakin ingin menonaktifkan admin <strong id="deactivateEmployeeName"></strong>?
                <span class="sub">Admin yang dinonaktifkan tidak dapat login ke dashboard.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeDeactivateModal()">Batal</button>
                <button type="button" class="btn btn-warning" id="confirmDeactivateBtn">
                    <i class="fas fa-user-slash"></i> Nonaktifkan
                </button>
            </div>
        </div>
    </div>

    <!-- ─── MODAL AKTIFKAN ─── -->
    <div class="modal-overlay" id="activateModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#22c55e;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="modal-title">Konfirmasi Aktifkan</div>
            <div class="modal-desc" id="activateModalDesc">
                Apakah Anda yakin ingin mengaktifkan kembali admin <strong id="activateEmployeeName"></strong>?
                <span class="sub">Admin yang diaktifkan dapat login ke dashboard kembali.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeActivateModal()">Batal</button>
                <button type="button" class="btn btn-success" id="confirmActivateBtn">
                    <i class="fas fa-check-circle"></i> Aktifkan
                </button>
            </div>
        </div>
    </div>

    <!-- ─── MODAL HAPUS ─── -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-icon" style="color:#dc2626;">
                <i class="fas fa-trash-alt"></i>
            </div>
            <div class="modal-title">Konfirmasi Hapus</div>
            <div class="modal-desc" id="deleteModalDesc">
                Apakah Anda yakin ingin menghapus admin <strong id="deleteEmployeeName"></strong> secara permanen?
                <span class="sub">Tindakan ini tidak dapat dibatalkan.</span>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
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

            function updateIcon(theme) {
                if (!themeIcon) return;
                themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }

            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            updateIcon(savedTheme);

            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    const current = html.classList.contains('dark') ? 'dark' : 'light';
                    const next = current === 'dark' ? 'light' : 'dark';
                    html.className = next;
                    localStorage.setItem('theme', next);
                    updateIcon(next);
                });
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

            // ── MODAL NONAKTIFKAN ──
            let deactivateId = null;
            const deactivateModal = document.getElementById('deactivateModal');
            const deactivateNameSpan = document.getElementById('deactivateEmployeeName');
            const confirmDeactivateBtn = document.getElementById('confirmDeactivateBtn');

            window.openDeactivateModal = function(id, name) {
                deactivateId = id;
                deactivateNameSpan.textContent = name;
                deactivateModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeactivateModal = function() {
                deactivateModal.classList.remove('active');
                document.body.style.overflow = '';
                deactivateId = null;
            };

            confirmDeactivateBtn.addEventListener('click', function() {
                if (deactivateId) {
                    document.getElementById('deactivate-form-' + deactivateId).submit();
                }
            });

            // ── MODAL AKTIFKAN ──
            let activateId = null;
            const activateModal = document.getElementById('activateModal');
            const activateNameSpan = document.getElementById('activateEmployeeName');
            const confirmActivateBtn = document.getElementById('confirmActivateBtn');

            window.openActivateModal = function(id, name) {
                activateId = id;
                activateNameSpan.textContent = name;
                activateModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeActivateModal = function() {
                activateModal.classList.remove('active');
                document.body.style.overflow = '';
                activateId = null;
            };

            confirmActivateBtn.addEventListener('click', function() {
                if (activateId) {
                    document.getElementById('activate-form-' + activateId).submit();
                }
            });

            // ── MODAL HAPUS ──
            let deleteId = null;
            const deleteModal = document.getElementById('deleteModal');
            const deleteNameSpan = document.getElementById('deleteEmployeeName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

            window.openDeleteModal = function(id, name) {
                deleteId = id;
                deleteNameSpan.textContent = name;
                deleteModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeleteModal = function() {
                deleteModal.classList.remove('active');
                document.body.style.overflow = '';
                deleteId = null;
            };

            confirmDeleteBtn.addEventListener('click', function() {
                if (deleteId) {
                    document.getElementById('delete-form-' + deleteId).submit();
                }
            });

            // Close modals when clicking overlay
            deactivateModal.addEventListener('click', function(e) {
                if (e.target === deactivateModal) {
                    closeDeactivateModal();
                }
            });
            activateModal.addEventListener('click', function(e) {
                if (e.target === activateModal) {
                    closeActivateModal();
                }
            });
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            // Close modals with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (deactivateModal.classList.contains('active')) closeDeactivateModal();
                    if (activateModal.classList.contains('active')) closeActivateModal();
                    if (deleteModal.classList.contains('active')) closeDeleteModal();
                }
            });

        })();
    </script>
@endpush
