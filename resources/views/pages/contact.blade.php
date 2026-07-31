@extends('layouts.company', ['title' => 'Kontak | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $companyContact = \App\Models\AdminProfile::companyContact();
        $contactAddresses = $companyContact->contactAddresses();
    @endphp

    @include('partials.page-hero', [
        'eyebrow' => 'Kontak',
        'title' => 'Terhubung dengan PT Mitra Reka Infrastruktur.',
        'subtitle' => 'Hubungi tim kami untuk kebutuhan perencanaan, survey, studi, pengawasan, dokumen teknis, atau kerja sama konsultansi lainnya.',
        'image' => 'landscape.jpg',
    ])

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-20 lg:grid-cols-[0.95fr_1.05fr] lg:px-6">
            <div class="reveal rounded-soft border border-[#1599d3]/30 bg-[#07113d] p-8 text-white shadow-lg">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f6b35a]">Informasi Kontak</p>
                <h2 class="mt-4 text-3xl font-black leading-tight">{{ config('mireka.company.name') }}</h2>

                <div class="mt-8 grid gap-6 text-white/78">
                    @foreach ($contactAddresses as $address)
                        <div>
                            <span class="block font-black text-white">Alamat {{ $address['label'] }}</span>
                            <p class="mt-1">{{ $address['address'] }}</p>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($address['address']) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-[#f39a1e] transition hover:translate-x-1 hover:text-[#ffd966]">
                                <i class="fas fa-map-marked-alt"></i> Buka di Google Maps
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    @endforeach

                    <div>
                        <span class="block font-black text-white">Email</span>
                        <a href="mailto:{{ $companyContact->contactEmail() }}" class="transition hover:text-[#f39a1e]">{{ $companyContact->contactEmail() }}</a>
                    </div>
                    <div>
                        <span class="block font-black text-white">Telepon / WhatsApp</span>
                        <a href="{{ $companyContact->whatsappUrl('Halo Mitra Reka, saya ingin berkonsultasi.') }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#f39a1e]">{{ $companyContact->whatsappPhone() }}</a>
                    </div>
                    <div>
                        <span class="block font-black text-white">Relasi Bank</span>
                        <p>{{ $companyContact->bankRelation() }}</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5">
                @foreach (['Perencanaan Umum dan Studi Kelayakan', 'Perencanaan Teknik dan Rekayasa Konstruksi', 'Survey, Pemetaan, dan Penelitian', 'Pengawasan Teknik dan Bantuan Teknis'] as $index => $item)
                    <div class="reveal rounded-soft border border-black/10 bg-[#f6f8fb] p-6 transition hover:-translate-y-1 hover:border-[#1599d3]/30 hover:shadow-md" style="--delay: {{ $index * 80 }}ms">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">Kebutuhan {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-3 text-2xl font-black text-[#07113d]">{{ $item }}</h3>
                        <p class="mt-3 leading-7 text-[#4b5565]">Sampaikan ruang lingkup pekerjaan, lokasi, jadwal, dan dokumen pendukung agar tim dapat menyiapkan arahan awal yang sesuai.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
