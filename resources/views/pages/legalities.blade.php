@extends('layouts.company', ['title' => 'Legalitas | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $legalDocuments = collect($companyProfile->legal_documents ?: config('mireka.legalities', []));
        $sbuDocuments = collect($companyProfile->sbu_documents ?: config('mireka.sbu', []));
        $nonConstructionLegalities = collect($companyProfile->non_construction_legalities ?: [
            'Jasa Khusus', 'Jasa Konsultansi Manajemen', 'Jasa Studi Penelitian dan Bantuan Teknik',
            'Jasa Survey', 'Keuangan', 'Telematika', 'Transportasi',
        ]);
    @endphp
    @include('partials.page-hero', [
        'eyebrow' => 'Legalitas',
        'title' => 'Kredensial, Asosiasi, dan Sertifikat Badan Usaha.',
        'subtitle' => 'Data legalitas disusun dari company profile perusahaan, mencakup akta, pengesahan, NIB, NPWP, asosiasi, dan SBU konstruksi maupun non-konstruksi.',
        'image' => 'project-1.png',
    ])

    <!-- DOKUMEN UTAMA -->
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Dokumen Utama</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Fondasi Administrasi Perusahaan.</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($legalDocuments as $index => $item)
                    <article class="reveal rounded-xl border-2 border-black/10 bg-[#f6f8fb] p-6 shadow-md transition-shadow hover:shadow-lg" style="--delay: {{ ($index % 3) * 80 }}ms">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">{{ $item['title'] }}</p>
                        <h3 class="mt-3 text-2xl font-black leading-tight text-[#07113d]">{{ $item['value'] }}</h3>
                        <p class="mt-4 leading-7 text-[#4b5565]">{{ $item['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SBU KONSTRUKSI & DOKUMEN LAYANAN -->
    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">SBU Konstruksi Layanan.</h2>
                <p class="mt-4 text-base font-medium leading-7 text-[#4b5565]">Berikut adalah daftar sertifikat SBU konstruksi layanan yang dapat dilihat secara langsung.</p>
            </div>

            @php
                // Gabungkan data SBU dan dokumen layanan dari database
                $allItems = collect();

                // 1. Ambil data SBU yang dikelola dari halaman admin
                if ($sbuDocuments->isNotEmpty()) {
                    foreach ($sbuDocuments as $sbu) {
                        $allItems->push([
                            'code'   => $sbu['code'] ?? '',
                            'title'  => $sbu['title'] ?? '',
                            'valid'  => $sbu['valid'] ?? '—',
                            'issuer' => $sbu['issuer'] ?? '—',
                            'type'   => 'sbu',
                            'color'  => '#f39a1e',
                        ]);
                    }
                }

                // // 2. Ambil data dokumen layanan dari database (model ServiceOffering)
                // if (isset($serviceDocuments) && $serviceDocuments->isNotEmpty()) {
                //     foreach ($serviceDocuments as $service) {
                //         $allItems->push([
                //             'code'   => $service->code ?: ($service->type === 'construction' ? 'KON' : 'NON'),
                //             'title'  => $service->title,
                //             'valid'  => $service->masa_berlaku ?: '—',
                //             'issuer' => $service->penerbit ?: '—',
                //             'type'   => 'service',
                //             'color'  => '#1599d3',
                //         ]);
                //     }
                // }

                // Urutkan: SBU dulu, lalu layanan
                $allItems = $allItems->sortBy(function($item) {
                    return $item['type'] === 'sbu' ? 0 : 1;
                });
            @endphp

            @if ($allItems->isNotEmpty())
                <div class="overflow-x-auto rounded-xl bg-white shadow-md reveal">
                    <table class="w-full table-fixed border-collapse text-sm">
                        <thead class="bg-[#07113d] text-white">
                            <tr>
                                <th class="w-[12%] border border-white/20 px-4 py-3 text-left font-black uppercase tracking-[0.12em]">Kode</th>
                                <th class="w-[46%] border border-white/20 px-4 py-3 text-left font-black uppercase tracking-[0.12em]">Nama / Subklasifikasi</th>
                                <th class="w-[22%] border border-white/20 px-4 py-3 text-left font-black uppercase tracking-[0.12em]">Masa Berlaku</th>
                                <th class="w-[20%] border border-white/20 px-4 py-3 text-left font-black uppercase tracking-[0.12em]">Penerbit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allItems as $item)
                                <tr>
                                    <td class="border border-black/10 px-4 py-3 font-bold" style="color: {{ $item['color'] }};">
                                        {{ $item['code'] }}
                                    </td>
                                    <td class="border border-black/10 px-4 py-3 font-semibold text-[#07113d]">
                                        {{ $item['title'] }}
                                    </td>
                                    <td class="border border-black/10 px-4 py-3 text-[#4b5565]">{{ $item['valid'] }}</td>
                                    <td class="border border-black/10 px-4 py-3 text-[#4b5565]">{{ $item['issuer'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="rounded-xl bg-white p-10 text-center shadow-md reveal">
                    <p class="mt-4 text-lg font-semibold text-[#4b5565]">Belum ada dokumen SBU atau layanan.</p>
                    <p class="text-sm text-[#4b5565]/70">Tambahkan data melalui halaman admin.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- SBU NON-KONSTRUKSI -->
    <section class="bg-[#07113d] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f6b35a]">SBU Non-Konstruksi</p>
                <h2 class="mt-4 text-3xl font-black leading-tight sm:text-5xl">Bidang Pendukung untuk Kebutuhan Jasa Profesional.</h2>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 reveal" style="--delay: 120ms">
                @foreach ($nonConstructionLegalities as $item)
                    <div class="rounded-xl border-2 border-white/15 bg-white/[0.08] px-5 py-4 text-sm font-bold text-white/88 shadow-sm transition-shadow hover:shadow-md">{{ $item }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
