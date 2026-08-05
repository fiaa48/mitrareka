@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Profil Perusahaan')

@section('content')
@php
    $managementRows = old('management', collect(preg_split('/\r\n|\r|\n/', $profile->management ?: ''))->map(function ($line) { $parts = array_map('trim', array_pad(explode('|', $line, 2), 2, '')); return ['name' => $parts[0], 'role' => $parts[1]]; })->filter(fn ($item) => filled($item['name']))->values()->all());
    $organizationRows = old('organization', collect(preg_split('/\r\n|\r|\n/', $profile->organization ?: ''))->map(function ($line) { $parts = array_map('trim', array_pad(explode('|', $line, 2), 2, '')); return ['unit' => $parts[0], 'function' => $parts[1]]; })->filter(fn ($item) => filled($item['unit']))->values()->all());
@endphp

<!-- Header Section -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-building" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-building text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Profil Perusahaan</h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Atur konten dan foto yang ditampilkan pada halaman Tentang Kami di website.</p>
            </div>
        </div>
    </div>
</div>

@if(session('status'))
    <div class="mb-6 p-4 rounded-2xl border border-emerald-200 bg-emerald-50 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
            <i class="fas fa-check text-emerald-600"></i>
        </div>
        <div>
            <h4 class="text-sm font-bold text-emerald-800">Berhasil</h4>
            <p class="text-xs font-medium text-emerald-600 mt-0.5">{{ session('status') }}</p>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 rounded-2xl border border-rose-200 bg-rose-50 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
            <i class="fas fa-exclamation text-rose-600"></i>
        </div>
        <div>
            <h4 class="text-sm font-bold text-rose-800">Terdapat Kesalahan</h4>
            <p class="text-xs font-medium text-rose-600 mt-0.5">{{ $errors->first() }}</p>
        </div>
    </div>
@endif

<form id="companyProfileForm" method="POST" action="{{ route('admin.company-profile.update') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden mb-8">
    @csrf @method('PUT')
    
    <div class="p-6 sm:p-8 border-b border-slate-200 bg-slate-50/50">
        <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
            <i class="fas fa-edit text-[#1599d3]"></i> Form Profil Perusahaan
        </h3>
        <p class="text-sm text-slate-500 mt-1 font-medium">Perubahan akan langsung digunakan pada halaman user.</p>
    </div>

    <div class="p-6 sm:p-8 space-y-10">
        
        <!-- Profil Utama -->
        <div>
            <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                <i class="fas fa-info-circle text-[#1599d3]"></i> Profil Utama
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="about_title" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Judul Halaman Tentang</label>
                    <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $profile->about_title) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium">
                </div>
                <div class="md:col-span-2">
                    <label for="about_subtitle" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Subjudul <span class="text-slate-400 font-normal normal-case">(Penjelasan Singkat)</span></label>
                    <textarea id="about_subtitle" name="about_subtitle" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium">{{ old('about_subtitle', $profile->about_subtitle) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Foto Halaman -->
        <div>
            <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                <i class="fas fa-images text-[#1599d3]"></i> Foto Halaman Tentang
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Foto Latar Bagian Atas</label>
                    <div class="border-2 border-dashed border-[#1599d3]/30 bg-[#1599d3]/5 rounded-2xl p-6 text-center hover:bg-[#1599d3]/10 transition-colors relative">
                        <input id="hero_image" type="file" name="hero_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div class="text-[#1599d3] mb-2"><i class="fas fa-cloud-upload-alt text-2xl"></i></div>
                        <p class="text-xs font-bold text-[#1599d3]">Pilih Foto Latar</p>
                        <p class="text-[10px] font-medium text-slate-500 mt-1">JPG, PNG, atau WebP. Maks 5 MB.</p>
                    </div>
                    @if($profile->hero_image_path)
                        <div class="mt-4 rounded-xl overflow-hidden border border-slate-200 relative group shadow-sm">
                            <img src="{{ asset('storage/'.$profile->hero_image_path) }}" alt="Hero Background" class="w-full h-32 object-cover">
                            <div class="absolute inset-0 bg-black/50 hidden group-hover:flex items-center justify-center transition-all backdrop-blur-sm">
                                <span class="text-white text-xs font-bold px-3 py-1.5 rounded-lg bg-black/50">Foto Saat Ini</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">
                        Foto Kebersamaan Tim <span id="teamCount" class="text-[#1599d3] ml-1 bg-[#1599d3]/10 px-2 py-0.5 rounded-full normal-case">({{ count($profile->team_image_paths ?: []) }}/3 terisi)</span>
                    </label>
                    <div class="border-2 border-dashed border-[#1599d3]/30 bg-[#1599d3]/5 rounded-2xl p-6 text-center hover:bg-[#1599d3]/10 transition-colors relative">
                        <input id="team_images" type="file" name="team_images[]" accept="image/*" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div class="text-[#1599d3] mb-2"><i class="fas fa-users text-2xl"></i></div>
                        <p class="text-xs font-bold text-[#1599d3]">Pilih Foto Tim</p>
                        <p id="teamHelp" class="text-[10px] font-medium text-slate-500 mt-1">Boleh upload 1, 2, atau maksimal 3 foto.</p>
                    </div>
                    <div class="grid grid-cols-3 gap-3 mt-4" id="teamPreviewContainer">
                        @foreach($profile->team_image_paths ?: [] as $path)
                            <div class="team-photo relative rounded-xl overflow-hidden border border-slate-200 shadow-sm group">
                                <img src="{{ asset('storage/'.$path) }}" alt="Foto tim" class="w-full h-24 object-cover">
                                <input class="delete-team-photo hidden" type="checkbox" name="deleted_team_images[]" value="{{ $path }}">
                                <button type="button" class="remove-team-photo absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-500/90 text-white flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-md hover:bg-rose-600 hover:scale-110">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Sejarah & Arah Perusahaan -->
        <div>
            <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                <i class="fas fa-landmark text-[#1599d3]"></i> Sejarah & Arah Perusahaan
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="history_title" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Judul Sejarah / Latar Belakang</label>
                    <input type="text" id="history_title" name="history_title" value="{{ old('history_title', $profile->history_title) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium">
                </div>
                <div class="md:col-span-2">
                    <label for="history" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Sejarah / Latar Belakang</label>
                    <textarea id="history" name="history" rows="5" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium leading-relaxed">{{ old('history', $profile->history) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="vision" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Visi</label>
                    <textarea id="vision" name="vision" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium">{{ old('vision', $profile->vision) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="missions" class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Misi <span class="text-slate-400 font-normal ml-1 normal-case">(Satu poin per baris)</span></label>
                    <textarea id="missions" name="missions" rows="6" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 focus:border-[#1599d3] transition-all bg-slate-50 focus:bg-white text-slate-900 font-medium leading-relaxed" placeholder="- Memberikan pelayanan terbaik
- Berinovasi secara konsisten">{{ old('missions', implode("\n", $profile->missions ?: [])) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Pengurus -->
        <div>
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-users-cog text-[#1599d3]"></i> Pengurus
                </h4>
                <button type="button" data-add-row="management" class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#1599d3]/10 text-[#0c62a2] text-[11px] uppercase tracking-wide font-bold rounded-lg border border-[#1599d3]/20 hover:bg-[#1599d3]/20 transition-colors">
                    <i class="fas fa-plus"></i> Tambah Pengurus
                </button>
            </div>
            
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap min-w-[600px]">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-extrabold">
                            <tr>
                                <th class="px-5 py-3 w-5/12">Nama Lengkap</th>
                                <th class="px-5 py-3 w-5/12">Jabatan</th>
                                <th class="px-5 py-3 w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="management" class="divide-y divide-slate-100 bg-white">
                            @foreach($managementRows as $index => $person)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <input type="text" name="management[{{ $index }}][name]" value="{{ $person['name'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Budi Santoso">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="management[{{ $index }}][role]" value="{{ $person['role'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Direktur Utama">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus pengurus">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Struktur Organisasi -->
        <div>
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-sitemap text-[#1599d3]"></i> Struktur Organisasi
                </h4>
                <button type="button" data-add-row="organization" class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#1599d3]/10 text-[#0c62a2] text-[11px] uppercase tracking-wide font-bold rounded-lg border border-[#1599d3]/20 hover:bg-[#1599d3]/20 transition-colors">
                    <i class="fas fa-plus"></i> Tambah Unit
                </button>
            </div>
            
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap min-w-[600px]">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-extrabold">
                            <tr>
                                <th class="px-5 py-3 w-5/12">Nama Unit</th>
                                <th class="px-5 py-3 w-5/12">Fungsi Utama</th>
                                <th class="px-5 py-3 w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="organization" class="divide-y divide-slate-100 bg-white">
                            @foreach($organizationRows as $index => $item)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <input type="text" name="organization[{{ $index }}][unit]" value="{{ $item['unit'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Divisi Teknik">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="organization[{{ $index }}][function]" value="{{ $item['function'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Mengelola operasional teknis">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus struktur organisasi">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Actions -->
    <div class="px-6 py-4 sm:px-8 sm:py-5 border-t border-slate-200 bg-slate-50 flex flex-col-reverse sm:flex-row justify-end gap-3 items-center sticky bottom-0 z-20">
        <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-bold bg-white hover:bg-slate-50 transition-colors text-center">Batal</a>
        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#1599d3] text-white text-sm font-bold shadow-lg shadow-[#1599d3]/30 hover:bg-[#0f7fb3] hover:shadow-[#1599d3]/40 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Handle Team Image Quota
        const teamInput = document.getElementById('team_images');
        const teamCount = document.getElementById('teamCount');
        const teamHelp = document.getElementById('teamHelp');
        const existingPhotosCount = {{ count($profile->team_image_paths ?: []) }};
        
        function updateTeamQuota() {
            const deletedCount = document.querySelectorAll('.delete-team-photo:checked').length;
            const selectedFiles = teamInput.files ? [...teamInput.files] : [];
            const availableQuota = 3 - (existingPhotosCount - deletedCount);
            
            if (selectedFiles.length > availableQuota) {
                const transfer = new DataTransfer();
                selectedFiles.slice(0, Math.max(0, availableQuota)).forEach(file => transfer.items.add(file));
                teamInput.files = transfer.files;
                alert(`Maksimal 3 foto. Pilihan disesuaikan menjadi ${Math.max(0, availableQuota)} foto.`);
            }
            
            const total = existingPhotosCount - deletedCount + (teamInput.files ? teamInput.files.length : 0);
            teamCount.textContent = `(${total}/3 terisi)`;
            
            if (total >= 3) {
                teamHelp.textContent = 'Kuota maksimal 3 foto sudah terpakai. Hapus foto lama untuk menggantinya.';
                teamHelp.classList.replace('text-slate-500', 'text-rose-500');
            } else {
                teamHelp.textContent = 'Boleh upload 1, 2, atau maksimal 3 foto.';
                teamHelp.classList.replace('text-rose-500', 'text-slate-500');
            }
        }

        if (teamInput) {
            teamInput.addEventListener('change', updateTeamQuota);
        }

        document.querySelectorAll('.remove-team-photo').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                confirmDialog({
                    title: 'Hapus Foto Tim?',
                    description: 'Apakah Anda yakin ingin menghapus foto tim ini? Tindakan ini akan langsung menghapus foto secara permanen.',
                    confirmText: 'Ya, Hapus!',
                    cancelText: 'Batal',
                    variant: 'destructive',
                    onConfirm: () => {
                        const photoContainer = button.closest('.team-photo');
                        const checkbox = photoContainer.querySelector('.delete-team-photo');
                        checkbox.checked = true;
                        
                        // Langsung submit form profil perusahaan
                        const form = document.getElementById('companyProfileForm');
                        if(form) form.submit();
                    }
                });
            });
        });
        
        updateTeamQuota();

        // Handle Dynamic Tables (Management & Organization)
        document.querySelectorAll('[data-add-row]').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-add-row');
                const tbody = document.getElementById(targetId);
                const index = Date.now(); // Unique index
                
                const tr = document.createElement('tr');
                tr.className = 'group hover:bg-slate-50/50 transition-colors';
                
                if (targetId === 'management') {
                    tr.innerHTML = `
                        <td class="px-4 py-2.5">
                            <input type="text" name="management[${index}][name]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Budi Santoso">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="management[${index}][role]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Direktur Utama">
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </td>
                    `;
                } else if (targetId === 'organization') {
                    tr.innerHTML = `
                        <td class="px-4 py-2.5">
                            <input type="text" name="organization[${index}][unit]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Divisi Teknik">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="organization[${index}][function]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Mengelola operasional teknis">
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </td>
                    `;
                }
                
                tbody.appendChild(tr);
                
                // Focus on the first input of the newly added row
                setTimeout(() => {
                    tr.querySelector('input').focus();
                }, 10);
            });
        });

        // Event delegation for remove row buttons
        document.body.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-row');
            if (removeBtn) {
                const tr = removeBtn.closest('tr');
                let typeText = 'baris ini';
                if (tr.closest('#management')) typeText = 'pengurus ini';
                if (tr.closest('#organization')) typeText = 'struktur organisasi ini';

                confirmDialog({
                    title: 'Hapus Data?',
                    description: `Apakah Anda yakin ingin menghapus data ${typeText}? Tindakan ini akan langsung menghapus data secara permanen.`,
                    confirmText: 'Ya, Hapus!',
                    cancelText: 'Batal',
                    variant: 'destructive',
                    onConfirm: () => {
                        tr.remove();
                        const form = document.getElementById('companyProfileForm');
                        if(form) form.submit();
                    }
                });
            }
        });
    });
</script>
@endpush
