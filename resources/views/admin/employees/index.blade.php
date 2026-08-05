@extends('admin.layouts.app')

@section('title', 'Admin Karyawan - Mitra Reka')
@section('page_badge', 'Admin')
@section('page_title', 'Kelola Karyawan')

@push('styles')
<style>


        /* ─── Table Card ─── */
        .card-section {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.08s ease-out;
            transform-style: preserve-3d;
            perspective: 800px;
            will-change: transform;
        }
        @media (min-width: 1025px) and (pointer: fine) {
            .card-section:hover {
                box-shadow: 0 16px 40px var(--shadow-color);
            }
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



        /* ─── Animasi ─── */
        .stat-card { opacity: 0; animation: fadeUp 0.4s ease forwards; }
        .stat-card:nth-child(1) { animation-delay: 0.04s; }
        .stat-card:nth-child(2) { animation-delay: 0.08s; }
        .stat-card:nth-child(3) { animation-delay: 0.12s; }
        .stat-card:nth-child(4) { animation-delay: 0.16s; }
        .filter-frame { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.18s; }
        .info-box { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.2s; }
        .card-section { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.25s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .stat-card, .filter-frame, .info-box, .card-section { animation: none; opacity: 1; }
        }


</style>
@endpush

@section('content')
@php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $totalEmployees = $employees->count();
        $activeCount = $employees->where('is_active', true)->count();
        $inactiveCount = $employees->where('is_active', false)->count();
        $totalAttendance = $employees->sum('attendances_count');
    @endphp

    <!-- Header Section -->
    <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fas fa-users" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
        </div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                    <i class="fas fa-users text-2xl text-[#1599d3]"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Kelola Karyawan</h1>
                    <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola data karyawan, status akses, dan absensi di sistem.</p>
                </div>
            </div>
        </div>
    </div>

                @if (session('status'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <x-stat-card 
                        title="Total Karyawan"
                        value="{{ $totalEmployees }}"
                        icon="fas fa-users"
                        colorTheme="primary"
                    />
                    <x-stat-card 
                        title="Aktif"
                        value="{{ $activeCount }}"
                        icon="fas fa-check-circle"
                        colorTheme="success"
                    />
                    <x-stat-card 
                        title="Nonaktif"
                        value="{{ $inactiveCount }}"
                        icon="fas fa-user-slash"
                        colorTheme="warning"
                    />
                    <x-stat-card 
                        title="Total Absensi"
                        value="{{ $totalAttendance }}"
                        icon="fas fa-clipboard-check"
                        colorTheme="purple"
                    />
                </div>

                <!-- Info Box -->
                <div class="mb-8 bg-gradient-to-br from-[#1599d3]/10 to-transparent border border-[#1599d3]/20 rounded-3xl p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-[#1599d3]">
                            <i class="fas fa-lightbulb text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Panduan Singkat</h3>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Cara kerja sistem absensi karyawan</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
                        <!-- Connecting Line (Desktop Only) -->
                        <div class="hidden md:block absolute top-1/2 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-[#1599d3]/0 via-[#1599d3]/20 to-[#1599d3]/0 -translate-y-1/2 z-0"></div>

                        <!-- Step 1 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">1</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Tambah Data</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Tambahkan karyawan dengan mengisi <strong>kode</strong>, <strong>nama</strong>, dan <strong>PIN</strong>.</p>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-share-nodes"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">2</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Berikan Akses</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Berikan <strong>Kode Karyawan</strong> dan <strong>PIN</strong> kepada karyawan terkait.</p>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative z-10 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col items-center text-center group hover:-translate-y-1 hover:shadow-md hover:border-[#1599d3]/30 transition-all">
                            <div class="w-12 h-12 rounded-full bg-[#1599d3]/10 text-[#1599d3] flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-[#1599d3] group-hover:text-white transition-all">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <span class="absolute -top-3 -right-3 w-8 h-8 rounded-xl bg-slate-900 text-white font-black flex items-center justify-center text-sm shadow-lg">3</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-1">Proses Absensi</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Karyawan login di <span class="bg-slate-100 px-1.5 py-0.5 rounded text-[#1599d3] font-bold">/absensi</span> lalu scan QR absensi.</p>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="card-section">
                    <div class="card-header" style="flex-direction: column; align-items: stretch; gap: 16px;">
                        <div>
                            <h2><i class="fas fa-list-ul"></i> Daftar Karyawan</h2>
                            <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                                Menampilkan daftar semua karyawan. Gunakan fitur pencarian atau klik judul kolom untuk mengurutkan.
                            </p>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                            <!-- Inline Filter Form (Left Side) -->
                            <form method="GET" action="{{ route('karyawan.index') }}" style="display:flex; gap:8px; align-items:center; margin:0; flex-wrap:wrap;">
                                <!-- Search -->
                                <div style="position:relative;">
                                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); width: 200px; outline:none;" onkeypress="if(event.key === 'Enter') this.form.submit()">
                                </div>
                                
                                <!-- Filter Status -->
                                <div style="position:relative;">
                                    <i class="fas fa-filter" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                                    <select name="status" onchange="this.form.submit()" style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); cursor:pointer; outline:none;">
                                        <option value="">Semua Status</option>
                                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                                    </select>
                                </div>

                                <!-- Reset (tampil jika ada filter aktif) -->
                                @if(request('search') || request('status'))
                                    <a href="{{ route('karyawan.index') }}" style="color:#dc2626; font-size:0.9rem; padding: 4px; display:flex; align-items:center;" title="Reset Filter">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>

                            <!-- Action Buttons (Right Side) -->
                            <div style="display:flex;gap:12px;flex-wrap:wrap; align-items:center;">
                                <a href="/admin/karyawan/create" class="btn-primary">
                                    <i class="fas fa-plus"></i> Tambah Karyawan
                                </a>
                            </div>
                        </div>
                    </div>

                    <x-table>
                        <x-table.head>
                            <x-table.row>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'employee_code', 'sort_dir' => request('sort_by') == 'employee_code' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        ID / KODE 
                                        @if(request('sort_by') == 'employee_code')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading>Identitas Karyawan</x-table.heading>
                                <x-table.heading>Jabatan & Gender</x-table.heading>
                                <x-table.heading>Kontak & Alamat</x-table.heading>
                                <x-table.heading>Status</x-table.heading>
                                <x-table.heading>Absensi</x-table.heading>
                                <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                            </x-table.row>
                        </x-table.head>
                        <tbody>
                            @forelse ($employees as $employee)
                                <x-table.row>
                                    <x-table.cell>
                                        <div class="flex flex-col py-0.5">
                                            <p class="font-bold text-slate-800 text-xs line-clamp-1">{{ $employee->employee_code }}</p>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell>
                                        <div class="flex items-center gap-3">
                                            <div class="relative w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200/60 overflow-hidden shadow-sm">
                                                <i class="fas fa-user text-slate-400"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-xs leading-tight">{{ $employee->name }}</p>
                                                <p class="text-[10px] font-semibold text-slate-500 mt-0.5 tracking-wider">{{ $employee->username ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell>
                                        <div class="flex flex-col py-0.5">
                                            <p class="font-bold text-slate-800 text-xs line-clamp-1">{{ $employee->position ?? '-' }}</p>
                                            <p class="text-[10px] font-semibold text-slate-500 mt-0.5 line-clamp-1 uppercase">{{ $employee->gender ?? '-' }}</p>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell>
                                        <div class="flex flex-col py-0.5">
                                            @if($employee->phone)<p class="font-bold text-slate-800 text-xs line-clamp-1"><i class="fas fa-phone mr-1 opacity-50"></i> {{ $employee->phone }}</p>@endif
                                            <p class="text-[10px] font-semibold text-slate-500 mt-0.5 line-clamp-1" title="{{ $employee->address }}">
                                                <i class="fas fa-map-marker-alt mr-1 opacity-50"></i> {{ $employee->address ?? '-' }}
                                            </p>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $employee->is_active ? 'bg-emerald-50 text-emerald-600 border-emerald-50' : 'bg-rose-50 text-rose-600 border-rose-50' }}">
                                            {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </x-table.cell>
                                    <x-table.cell>
                                        <div>
                                            <div class="text-sm font-bold text-blue-600 text-base">
                                                {{ $employee->attendances_count }}
                                            </div>
                                            <div class="text-[10px] text-slate-500 font-semibold mt-0.5">data absensi</div>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell style="text-align:right;">
                                        <div class="flex justify-end gap-1">
                                            <button type="button" onclick="showEmployeeDetail({!! htmlspecialchars(json_encode([
                                                'name' => $employee->name,
                                                'code' => $employee->employee_code,
                                                'division' => $employee->division ?? '-',
                                                'nik' => $employee->nik ?? '-',
                                                'username' => $employee->username ?? '-',
                                                'gender' => $employee->gender ?? '-',
                                                'phone' => $employee->phone ?? '-',
                                                'email' => $employee->email ?? '-',
                                                'address' => $employee->address ?? '-',
                                                'position' => $employee->position ?? 'Posisi Belum Ditentukan',
                                                'is_active' => $employee->is_active,
                                                'initial' => strtoupper(substr($employee->name, 0, 1)),
                                                'attendance_count' => $employee->attendances_count
                                            ])) !!})" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors shadow-sm cursor-pointer" title="Lihat">
                                                <i class="fas fa-eye text-[12px]"></i>
                                            </button>
                                            <a href="/admin/karyawan/{{ $employee->id }}/edit" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors shadow-sm cursor-pointer" title="Edit">
                                                <i class="fas fa-pen text-[12px]"></i>
                                            </a>
                                            
                                            @if ($employee->is_active)
                                                <button type="button" onclick="confirmDialog({
                                                    title: 'Konfirmasi Nonaktifkan',
                                                    description: 'Apakah Anda yakin ingin menonaktifkan karyawan <strong>{{ addslashes($employee->name) }}</strong>?<br><span class=\'text-xs text-slate-500 block mt-1\'>Karyawan yang dinonaktifkan tidak dapat login absensi.</span>',
                                                    confirmText: 'Nonaktifkan',
                                                    cancelText: 'Batal',
                                                    variant: 'warning',
                                                    onConfirm: () => document.getElementById('deactivate-form-{{ $employee->id }}').submit()
                                                })" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-amber-50 hover:text-amber-600 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" title="Nonaktifkan">
                                                    <i class="fas fa-user-slash text-[12px]"></i>
                                                </button>
                                                <form id="deactivate-form-{{ $employee->id }}" action="{{ route('karyawan.deactivate', $employee->id) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('PATCH')
                                                </form>
                                            @else
                                                <button type="button" onclick="confirmDialog({
                                                    title: 'Konfirmasi Aktifkan',
                                                    description: 'Apakah Anda yakin ingin mengaktifkan kembali karyawan <strong>{{ addslashes($employee->name) }}</strong>?<br><span class=\'text-xs text-slate-500 block mt-1\'>Karyawan yang diaktifkan dapat login absensi kembali.</span>',
                                                    confirmText: 'Aktifkan',
                                                    cancelText: 'Batal',
                                                    variant: 'primary',
                                                    onConfirm: () => document.getElementById('activate-form-{{ $employee->id }}').submit()
                                                })" class="inline-flex items-center justify-center h-8 w-8 text-slate-500 bg-white border border-slate-200 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" title="Aktifkan">
                                                    <i class="fas fa-check-circle text-[12px]"></i>
                                                </button>
                                                <form id="activate-form-{{ $employee->id }}" action="{{ route('karyawan.activate', $employee->id) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('PATCH')
                                                </form>
                                            @endif

                                            <button type="button" onclick="confirmDialog({
                                                title: 'Konfirmasi Hapus',
                                                description: 'Apakah Anda yakin ingin menghapus karyawan <strong>{{ addslashes($employee->name) }}</strong> secara permanen?<br><span class=\'text-xs text-slate-500 block mt-1\'>Data absensi yang terkait juga akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.</span>',
                                                confirmText: 'Hapus',
                                                cancelText: 'Batal',
                                                variant: 'destructive',
                                                onConfirm: () => document.getElementById('delete-form-{{ $employee->id }}').submit()
                                            })" class="inline-flex items-center justify-center h-8 w-8 text-rose-500 bg-white border border-rose-200 rounded-lg hover:bg-rose-50 hover:text-rose-700 transition-colors shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" title="Hapus">
                                                <i class="fas fa-trash text-[12px]"></i>
                                            </button>
                                            <form id="delete-form-{{ $employee->id }}" action="/admin/karyawan/{{ $employee->id }}" method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </x-table.cell>
                                </x-table.row>
                            @empty
                                <x-table.row>
                                    <x-table.cell colspan="7" style="padding:32px 16px;text-align:center;color:var(--text-muted);">
                                        <i class="fas fa-users" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3;"></i>
                                        <p style="font-weight:600;">Belum ada karyawan</p>
                                        <p style="font-size:0.85rem;">Tambahkan karyawan pertama melalui tombol di atas.</p>
                                    </x-table.cell>
                                </x-table.row>
                            @endforelse
                        </tbody>
                    </x-table>
                </div>

            

                <!-- Modal Detail Karyawan -->
                <div id="employeeDetailModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-300">
                    <div class="bg-white rounded-3xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto transform scale-95 transition-transform duration-300">
                        <div class="flex justify-between items-center p-6 border-b border-slate-100">
                            <h3 class="text-xl font-extrabold text-slate-900 flex items-center gap-2"><i class="fas fa-user-circle text-[#1599d3]"></i> Profil Karyawan</h3>
                            <button onclick="closeEmployeeDetail()" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="p-6">
                            <!-- Avatar & Name -->
                            <div class="flex flex-col items-center mb-6">
                                <div class="w-20 h-20 rounded-full bg-slate-100 border-2 border-slate-200 flex items-center justify-center text-[#1599d3] text-2xl font-black mb-3" id="empModalInitial">
                                    -
                                </div>
                                <h2 id="empModalName" class="text-xl font-bold text-slate-900">-</h2>
                                <p id="empModalPosition" class="text-slate-500 font-medium text-sm mt-1">-</p>
                                <div class="mt-3">
                                    <span id="empModalStatus" class="px-3 py-1 rounded-full text-xs font-bold shadow-sm bg-green-100 text-green-700">
                                        -
                                    </span>
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Kode Karyawan</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalCode">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Username Login</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalUsername">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Divisi</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalDivision">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Status Absensi</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalAttendanceCount">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">NIK (KTP)</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalNIK">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Jenis Kelamin</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalGender">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Nomor Handphone</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalPhone">-</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Alamat Email</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalEmail">-</span>
                                    </div>
                                    <div class="flex flex-col md:col-span-2">
                                        <span class="text-xs text-slate-400 font-semibold mb-1">Alamat Tempat Tinggal</span>
                                        <span class="text-sm text-slate-800 font-bold" id="empModalAddress">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-end">
                            <button onclick="closeEmployeeDetail()" class="px-5 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all shadow-sm">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
</main>
    </div>


@endsection

@push('scripts')
<script>
        function showEmployeeDetail(data) {
            document.getElementById('empModalName').innerText = data.name;
            document.getElementById('empModalPosition').innerText = data.position;
            document.getElementById('empModalInitial').innerText = data.initial;
            document.getElementById('empModalCode').innerText = data.code;
            document.getElementById('empModalDivision').innerText = data.division;
            document.getElementById('empModalNIK').innerText = data.nik;
            document.getElementById('empModalUsername').innerText = data.username;
            document.getElementById('empModalGender').innerText = data.gender;
            document.getElementById('empModalPhone').innerText = data.phone;
            document.getElementById('empModalEmail').innerText = data.email;
            document.getElementById('empModalAddress').innerText = data.address;
            document.getElementById('empModalAttendanceCount').innerText = data.attendance_count + ' Total Data';
            
            const statusEl = document.getElementById('empModalStatus');
            if(data.is_active) {
                statusEl.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Status Aktif';
                statusEl.className = 'px-3 py-1 rounded-full text-[10px] font-bold shadow-sm bg-green-100 text-green-700 uppercase tracking-wider';
            } else {
                statusEl.innerHTML = '<i class="fas fa-times-circle mr-1"></i> Status Nonaktif';
                statusEl.className = 'px-3 py-1 rounded-full text-[10px] font-bold shadow-sm bg-red-100 text-red-700 uppercase tracking-wider';
            }

            const modal = document.getElementById('employeeDetailModal');
            modal.classList.remove('hidden');
            // Trigger reflow
            void modal.offsetWidth;
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
        }

        function closeEmployeeDetail() {
            const modal = document.getElementById('employeeDetailModal');
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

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