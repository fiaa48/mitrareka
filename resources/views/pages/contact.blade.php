@extends('layouts.company', ['title' => 'Kontak | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Kontak',
        'title' => 'Terhubung dengan PT Mitra Reka Infrastruktur.',
        'subtitle' => 'Hubungi tim kami untuk kebutuhan perencanaan, survey, studi, pengawasan, dokumen teknis, atau kerja sama konsultansi lainnya.',
        'image' => 'landscape.jpg',
    ])

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-20 lg:grid-cols-[0.95fr_1.05fr] lg:px-6">
            <div class="reveal bg-[#07113d] p-8 text-white">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f6b35a]">Informasi Kontak</p>
                <h2 class="mt-4 text-3xl font-black leading-tight">{{ config('mireka.company.name') }}</h2>
                <div class="mt-8 grid gap-6 text-white/78">
                    <p><span class="block font-black text-white">Alamat</span>{{ config('mireka.company.address') }}</p>
                    <p><span class="block font-black text-white">Email</span>{{ config('mireka.company.email') }}</p>
                    <p><span class="block font-black text-white">Telepon</span>{{ config('mireka.company.phone') }}</p>
                    <p><span class="block font-black text-white">Relasi Bank</span>{{ config('mireka.company.bank') }}</p>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode(config('mireka.company.email')) }}&su={{ urlencode('Permintaan Informasi Layanan Mitra Reka') }}" target="_blank" rel="noopener" class="rounded bg-[#f39a1e] px-5 py-3 text-sm font-black text-[#07113d] transition hover:bg-white">Kirim Email</a>
                        <a href="/admin/login" class="rounded border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:bg-white hover:text-[#07113d]">Masuk Admin</a>
                </div>
            </div>
            <div class="grid gap-5">
                @foreach (['Perencanaan umum dan studi kelayakan', 'Perencanaan teknik dan rekayasa konstruksi', 'Survey, pemetaan, dan penelitian', 'Pengawasan teknik dan bantuan teknis'] as $index => $item)
                    <div class="reveal border border-black/10 bg-[#f6f8fb] p-6" style="--delay: {{ $index * 80 }}ms">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">Kebutuhan {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-3 text-2xl font-black text-[#07113d]">{{ $item }}</h3>
                        <p class="mt-3 leading-7 text-[#4b5565]">Sampaikan ruang lingkup pekerjaan, lokasi, jadwal, dan dokumen pendukung agar tim dapat menyiapkan arahan awal yang sesuai.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
