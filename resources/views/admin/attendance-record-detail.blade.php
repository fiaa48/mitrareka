@extends('admin.layouts.app')

@section('title', 'Detail Absensi - ' . $attendance->employee->name)
@section('page_badge', 'Absensi')
@section('page_title', 'Detail Absensi')

@section('content')
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
    $adminProfile = \App\Models\AdminProfile::current();
    $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
    $initials = strtoupper(substr($adminProfile->name, 0, 2));

    $field = $attendance->check_in_method === 'field';
    $photo = $attendance->check_out_selfie_path ?: $attendance->check_in_selfie_path;
    $location = $field ? ($attendance->check_in_address ?: 'Lokasi lapangan') : ($attendance->workLocation?->name ?? 'Kantor');
    $coordinates = $attendance->check_in_latitude && $attendance->check_in_longitude ? $attendance->check_in_latitude.', '.$attendance->check_in_longitude : null;
@endphp

<!-- HEADER (seperti di Master Lokasi Kantor) -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-clipboard-list" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-user-check text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    Detail Absensi
                </h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">
                    {{ $attendance->employee->name }} &bull; {{ $attendance->attendance_date->translatedFormat('l, d F Y') }}
                    <span class="ml-3 inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold
                        {{ $attendance->status === 'late' ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-emerald-100 text-emerald-700 border border-emerald-200' }}">
                        <i class="fas {{ $attendance->status === 'late' ? 'fa-clock' : 'fa-check-circle' }}"></i>
                        {{ $attendance->status === 'late' ? 'Terlambat' : 'Hadir' }}
                    </span>
                </p>
            </div>
        </div>
        <a href="{{ route('admin.attendance.employee-detail', ['employee' => $attendance->employee, 'month' => $attendance->attendance_date->format('Y-m')]) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm font-bold bg-white hover:bg-slate-50 transition-colors shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Rekap
        </a>
    </div>
</div>

<!-- KONTEN UTAMA (adaptasi dari kode awal) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kolom kiri (2/3) -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Card Informasi Kehadiran -->
        <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4 flex items-center gap-2">
                <i class="fas fa-user text-[#1599d3]"></i>
                <h3 class="text-sm font-extrabold text-slate-900">Informasi Kehadiran</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Nama karyawan</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $attendance->employee->name }}</span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $attendance->attendance_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jenis absen</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $field ? 'Lapangan' : 'Kantor' }}</span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jam masuk</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $attendance->check_in_at?->format('H:i') ?? '-' }} WIB</span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jam pulang</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $attendance->check_out_at?->format('H:i') ?? '-' }} WIB</span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status</span>
                        <span class="text-sm font-bold mt-1 {{ $attendance->status === 'late' ? 'text-amber-700' : 'text-emerald-700' }}">
                            {{ $attendance->status === 'late' ? 'Terlambat' : 'Hadir' }}
                        </span>
                    </div>
                    <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200 sm:col-span-2">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Lokasi</span>
                        <span class="text-sm font-bold text-slate-900 mt-1">{{ $location }}</span>
                    </div>
                    @if($coordinates)
                        <div class="flex flex-col p-3 bg-slate-50 rounded-xl border border-slate-200 sm:col-span-2">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Koordinat</span>
                            <span class="text-sm font-mono font-bold text-slate-900 mt-1">{{ $coordinates }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card Keterangan -->
        <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4 flex items-center gap-2">
                <i class="fas fa-note-sticky text-[#1599d3]"></i>
                <h3 class="text-sm font-extrabold text-slate-900">Keterangan</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-700 leading-relaxed">
                    {{ $attendance->check_out_activity ?: $attendance->check_in_activity ?: $attendance->note ?: 'Tidak ada keterangan tambahan.' }}
                </p>
            </div>
        </div>

        <!-- Card Peta (hanya lapangan) -->
        @if($field && $coordinates)
            <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4 flex items-center gap-2">
                    <i class="fas fa-map-location-dot text-[#1599d3]"></i>
                    <h3 class="text-sm font-extrabold text-slate-900">Lokasi di Peta</h3>
                </div>
                <div class="p-4">
                    <iframe class="w-full h-64 rounded-xl border border-slate-200"
                            title="Peta lokasi absensi"
                            src="https://www.google.com/maps?q={{ urlencode($coordinates) }}&output=embed"
                            loading="lazy">
                    </iframe>
                </div>
            </div>
        @endif

        <!-- Card Validasi (kantor) -->
        @if(!$field)
            <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4 flex items-center gap-2">
                    <i class="fas fa-shield-check text-[#1599d3]"></i>
                    <h3 class="text-sm font-extrabold text-slate-900">Validasi Absensi</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <i class="fas fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                        <span class="text-sm font-medium text-emerald-800">Absensi kantor tercatat melalui QR Code dan lokasi kantor telah tervalidasi oleh sistem.</span>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Kolom kanan (1/3) : Foto Selfie -->
    <div class="lg:col-span-1">
        <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden sticky top-6">
            <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4 flex items-center gap-2">
                <i class="fas fa-camera text-[#1599d3]"></i>
                <h3 class="text-sm font-extrabold text-slate-900">Foto Selfie</h3>
            </div>
            <div class="p-4">
                @if($photo)
                    <img class="w-full aspect-[4/5] object-cover rounded-xl border border-slate-200"
                         src="{{ asset('storage/'.$photo) }}"
                         alt="Selfie {{ $attendance->employee->name }}"
                         loading="lazy">
                    <p class="text-center text-xs text-slate-500 mt-3 font-medium">
                        <i class="fas fa-info-circle"></i> Foto diambil saat {{ $photo === $attendance->check_out_selfie_path ? 'pulang' : 'masuk' }}
                    </p>
                @else
                    <div class="w-full aspect-[4/5] rounded-xl border border-slate-200 bg-slate-100 flex flex-col items-center justify-center text-slate-400">
                        <i class="fas fa-image text-4xl mb-2 opacity-30"></i>
                        <span class="text-sm font-semibold">Foto tidak tersedia</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    /* Tambahan gaya kecil untuk menjaga konsistensi */
    .aspect-\[4\/5\] {
        aspect-ratio: 4 / 5;
    }
    .sticky {
        position: sticky;
        top: 1.5rem;
    }
</style>
@endpush
