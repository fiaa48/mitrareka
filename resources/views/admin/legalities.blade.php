@extends('admin.layouts.app')

@section('title', 'Legalitas - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Legalitas & Perizinan')

@section('content')
@php
    $documents = old('legal_documents', collect($profile->legal_documents ?: config('mireka.legalities', []))->values()->all());
    $sbuDocuments = old('sbu_documents', collect($profile->sbu_documents ?: config('mireka.sbu', []))->values()->all());
    $nonConstruction = old('non_construction_legalities', collect($profile->non_construction_legalities ?: ['Jasa Khusus', 'Jasa Konsultansi Manajemen', 'Jasa Studi Penelitian dan Bantuan Teknik', 'Jasa Survey', 'Keuangan', 'Telematika', 'Transportasi'])->map(fn ($title) => ['title' => $title])->values()->all());
@endphp

<!-- Header Section -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-balance-scale" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-balance-scale text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Data Legalitas</h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola dokumen perizinan, SBU, dan legalitas yang ditunjukkan di company profile.</p>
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

<form id="legalitiesForm" method="POST" action="{{ route('admin.legalities.update') }}" class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden mb-8">
    @csrf @method('PUT')
    
    <div class="p-6 sm:p-8 border-b border-slate-200 bg-slate-50/50">
        <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
            <i class="fas fa-file-signature text-[#1599d3]"></i> Form Legalitas Perusahaan
        </h3>
        <p class="text-sm text-slate-500 mt-1 font-medium">Baris yang dibiarkan kosong otomatis akan dihapus saat disimpan.</p>
    </div>

    <div class="p-6 sm:p-8 space-y-10">
        
        <!-- Dokumen Utama -->
        <div>
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-file-alt text-[#1599d3]"></i> Dokumen Utama
                </h4>
                <button type="button" data-add-row="documents" class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#1599d3]/10 text-[#0c62a2] text-[11px] uppercase tracking-wide font-bold rounded-lg border border-[#1599d3]/20 hover:bg-[#1599d3]/20 transition-colors">
                    <i class="fas fa-plus"></i> Tambah Dokumen
                </button>
            </div>
            
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap min-w-[700px]">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-extrabold">
                            <tr>
                                <th class="px-5 py-3 w-3/12">Judul Dokumen</th>
                                <th class="px-5 py-3 w-3/12">Nomor / Nilai</th>
                                <th class="px-5 py-3 w-5/12">Keterangan Singkat</th>
                                <th class="px-5 py-3 w-1/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="documents" class="divide-y divide-slate-100 bg-white">
                            @foreach($documents as $index => $item)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <input type="text" name="legal_documents[{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Akta Pendirian">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="legal_documents[{{ $index }}][value]" value="{{ $item['value'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: No. 12, Tgl 15 Mei">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="legal_documents[{{ $index }}][detail]" value="{{ $item['detail'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Notaris Budi S.H.">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus dokumen">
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

        <!-- SBU Konstruksi -->
        <div>
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-hard-hat text-[#1599d3]"></i> SBU Konstruksi / Sertifikat
                </h4>
                <button type="button" data-add-row="sbu" class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#1599d3]/10 text-[#0c62a2] text-[11px] uppercase tracking-wide font-bold rounded-lg border border-[#1599d3]/20 hover:bg-[#1599d3]/20 transition-colors">
                    <i class="fas fa-plus"></i> Tambah SBU
                </button>
            </div>
            
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap min-w-[700px]">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-extrabold">
                            <tr>
                                <th class="px-5 py-3 w-2/12">Kode SBU</th>
                                <th class="px-5 py-3 w-4/12">Subklasifikasi</th>
                                <th class="px-5 py-3 w-2/12">Masa Berlaku</th>
                                <th class="px-5 py-3 w-3/12">Penerbit</th>
                                <th class="px-5 py-3 w-1/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sbu" class="divide-y divide-slate-100 bg-white">
                            @foreach($sbuDocuments as $index => $item)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <input type="text" name="sbu_documents[{{ $index }}][code]" value="{{ $item['code'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: AR001">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="sbu_documents[{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Jasa Arsitektural">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="sbu_documents[{{ $index }}][valid]" value="{{ $item['valid'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: 2025">
                                </td>
                                <td class="px-4 py-2.5">
                                    <input type="text" name="sbu_documents[{{ $index }}][issuer]" value="{{ $item['issuer'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: LPJK">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus SBU">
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

        <!-- Bidang Non-Konstruksi -->
        <div>
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-file-contract text-[#1599d3]"></i> Bidang Non-Konstruksi
                </h4>
                <button type="button" data-add-row="nonConstruction" class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#1599d3]/10 text-[#0c62a2] text-[11px] uppercase tracking-wide font-bold rounded-lg border border-[#1599d3]/20 hover:bg-[#1599d3]/20 transition-colors">
                    <i class="fas fa-plus"></i> Tambah Bidang
                </button>
            </div>
            
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm max-w-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-extrabold">
                            <tr>
                                <th class="px-5 py-3 w-10/12">Nama Bidang Layanan</th>
                                <th class="px-5 py-3 w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="nonConstruction" class="divide-y divide-slate-100 bg-white">
                            @foreach($nonConstruction as $index => $item)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-2.5">
                                    <input type="text" name="non_construction_legalities[{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Jasa Konsultansi Manajemen">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus bidang">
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
        
        // Handle Dynamic Tables
        document.querySelectorAll('[data-add-row]').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-add-row');
                const tbody = document.getElementById(targetId);
                const index = Date.now(); // Unique index
                
                const tr = document.createElement('tr');
                tr.className = 'group hover:bg-slate-50/50 transition-colors';
                
                if (targetId === 'documents') {
                    tr.innerHTML = `
                        <td class="px-4 py-2.5">
                            <input type="text" name="legal_documents[${index}][title]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Akta Pendirian">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="legal_documents[${index}][value]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: No. 12, Tgl 15 Mei">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="legal_documents[${index}][detail]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Notaris Budi S.H.">
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </td>
                    `;
                } else if (targetId === 'sbu') {
                    tr.innerHTML = `
                        <td class="px-4 py-2.5">
                            <input type="text" name="sbu_documents[${index}][code]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: AR001">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="sbu_documents[${index}][title]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Jasa Arsitektural">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="sbu_documents[${index}][valid]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: 2025">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="text" name="sbu_documents[${index}][issuer]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: LPJK">
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <button type="button" class="remove-row w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors flex items-center justify-center mx-auto opacity-70 group-hover:opacity-100" aria-label="Hapus">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </td>
                    `;
                } else if (targetId === 'nonConstruction') {
                    tr.innerHTML = `
                        <td class="px-4 py-2.5">
                            <input type="text" name="non_construction_legalities[${index}][title]" value="" class="w-full border border-transparent hover:border-slate-300 focus:border-[#1599d3] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 transition-all font-medium text-slate-900 bg-transparent focus:bg-white" placeholder="Cth: Jasa Konsultansi Manajemen">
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

        // Event delegation for remove row buttons with hard-delete submit
        document.body.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-row');
            if (removeBtn) {
                const tr = removeBtn.closest('tr');
                let typeText = 'baris ini';
                if (tr.closest('#documents')) typeText = 'dokumen ini';
                if (tr.closest('#sbu')) typeText = 'SBU ini';
                if (tr.closest('#nonConstruction')) typeText = 'bidang ini';

                confirmDialog({
                    title: 'Hapus Data?',
                    description: `Apakah Anda yakin ingin menghapus ${typeText}? Tindakan ini akan langsung menghapus data secara permanen.`,
                    confirmText: 'Ya, Hapus!',
                    cancelText: 'Batal',
                    variant: 'destructive',
                    onConfirm: () => {
                        tr.remove();
                        const form = document.getElementById('legalitiesForm');
                        if(form) form.submit();
                    }
                });
            }
        });
    });
</script>
@endpush