@extends('layouts.company', ['title' => 'Legalitas | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Legalitas',
        'title' => 'Kredensial, asosiasi, dan sertifikat badan usaha.',
        'subtitle' => 'Data legalitas disusun dari company profile perusahaan, mencakup akta, pengesahan, NIB, NPWP, asosiasi, dan SBU konstruksi maupun non-konstruksi.',
        'image' => 'project-1.png',
    ])

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Dokumen Utama</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Fondasi administrasi perusahaan.</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach (config('mireka.legalities') as $index => $item)
                    <article class="reveal border border-black/10 bg-[#f6f8fb] p-6" style="--delay: {{ ($index % 3) * 80 }}ms">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">{{ $item['title'] }}</p>
                        <h3 class="mt-3 text-2xl font-black leading-tight text-[#07113d]">{{ $item['value'] }}</h3>
                        <p class="mt-4 leading-7 text-[#4b5565]">{{ $item['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">SBU Konstruksi</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Subklasifikasi dan masa berlaku.</h2>
            </div>
            <div class="overflow-hidden bg-white shadow-sm ring-1 ring-black/5 reveal">
                <div class="grid bg-[#07113d] px-5 py-4 text-sm font-black uppercase tracking-[0.12em] text-white md:grid-cols-[0.18fr_1fr_0.28fr_0.28fr]">
                    <span>Kode</span>
                    <span>Subklasifikasi</span>
                    <span>Masa Berlaku</span>
                    <span>Penerbit</span>
                </div>
                @foreach (config('mireka.sbu') as $item)
                    <div class="grid gap-2 border-t border-black/10 px-5 py-4 text-sm md:grid-cols-[0.18fr_1fr_0.28fr_0.28fr] md:items-center">
                        <strong class="text-[#f39a1e]">{{ $item['code'] }}</strong>
                        <span class="font-semibold text-[#07113d]">{{ $item['title'] }}</span>
                        <span class="text-[#4b5565]">{{ $item['valid'] }}</span>
                        <span class="text-[#4b5565]">{{ $item['issuer'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#07113d] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f6b35a]">SBU Non-Konstruksi</p>
                <h2 class="mt-4 text-3xl font-black leading-tight sm:text-5xl">Bidang pendukung untuk kebutuhan jasa profesional.</h2>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 reveal" style="--delay: 120ms">
                @foreach (['Jasa Khusus', 'Jasa Konsultansi Manajemen', 'Jasa Studi Penelitian dan Bantuan Teknik', 'Jasa Survey', 'Keuangan', 'Telematika', 'Transportasi'] as $item)
                    <div class="border border-white/15 bg-white/[0.08] px-5 py-4 text-sm font-bold text-white/88">{{ $item }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
