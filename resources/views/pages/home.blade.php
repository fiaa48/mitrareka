@extends('layouts.company', ['title' => 'Beranda | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $stats = config('mireka.stats');
        $imageSrc = fn ($path) => str_starts_with($path, 'http') ? $path : asset('images/mireka/' . $path);
        $heroSlides = [
            [
                'image' => 'https://images.pexels.com/photos/12164194/pexels-photo-12164194.jpeg?auto=compress&cs=tinysrgb&w=2200',
                'title' => 'Membangun Kepercayaan Melalui Konsultansi Infrastruktur',
                'summary' => 'PT Mitra Reka Infrastruktur mendampingi perencanaan, survey, pengawasan, dan dokumen teknis untuk proyek pemerintah, BUMN, dan swasta.',
            ],
            [
                'image' => 'https://images.pexels.com/photos/32569686/pexels-photo-32569686.jpeg?auto=compress&cs=tinysrgb&w=2200',
                'title' => 'Solusi Teknis Terintegrasi',
                'summary' => 'Kami menyusun studi kelayakan, gambar kerja, RAB, dokumen lingkungan, dan rekomendasi teknis yang siap dipakai.',
            ],
            [
                'image' => 'https://images.pexels.com/photos/32569757/pexels-photo-32569757.jpeg?auto=compress&cs=tinysrgb&w=2200',
                'title' => 'Mitra Profesional Untuk Pembangunan Berkelanjutan',
                'summary' => 'Pendekatan lintas disiplin untuk konstruksi, tata ruang, sumber daya air, transportasi, lingkungan, dan manajemen proyek.',
            ],
        ];
        $serviceCards = [
            ['title' => 'Rekayasa Konstruksi', 'summary' => 'Desain teknis bangunan, struktur, spesifikasi, RAB, dan pendampingan tender.', 'image' => 'https://images.pexels.com/photos/11701519/pexels-photo-11701519.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['title' => 'Survey & Studi Teknis', 'summary' => 'Survey terestris, hidrografi, GIS, studi kelayakan, penelitian, dan bantuan teknis.', 'image' => 'https://images.pexels.com/photos/5691622/pexels-photo-5691622.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['title' => 'Tata Ruang & Wilayah', 'summary' => 'Pengembangan wilayah, pemanfaatan ruang, perkotaan, lansekap, dan lingkungan.', 'image' => 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['title' => 'Pengawasan Teknik', 'summary' => 'Pengendalian mutu, review dokumen, monitoring progres, dan koordinasi konstruksi.', 'image' => 'https://images.pexels.com/photos/8961065/pexels-photo-8961065.jpeg?auto=compress&cs=tinysrgb&w=1200'],
        ];
        $pillars = [
            ['number' => '01', 'title' => 'Kredensial Legal', 'body' => 'NIB, NPWP, INKINDO, KADIN, dan SBU menjadi dasar kepercayaan dalam pekerjaan formal.'],
            ['number' => '02', 'title' => 'Tim Lintas Bidang', 'body' => 'Sipil, arsitektur, tata ruang, lingkungan, survey, manajemen, dan bantuan teknis.'],
            ['number' => '03', 'title' => 'Dokumen Siap Pakai', 'body' => 'Output disusun agar jelas untuk tender, perizinan, pengawasan, dan keputusan proyek.'],
        ];
        $clients = ['INKINDO', 'KADIN', 'LPJK', 'LSBU', 'Pemerintah Daerah', 'BUMN', 'Swasta Nasional', 'Kawasan Industri'];
        $news = [
            ['tag' => 'Insight', 'title' => 'Studi kelayakan sebagai fondasi keputusan investasi infrastruktur', 'image' => 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=900'],
            ['tag' => 'Legalitas', 'title' => 'Mengapa kredensial konsultan penting dalam proses tender', 'image' => 'https://images.pexels.com/photos/8297478/pexels-photo-8297478.jpeg?auto=compress&cs=tinysrgb&w=900'],
            ['tag' => 'Survey', 'title' => 'Survey teknis membantu mengurangi risiko desain dan pelaksanaan', 'image' => 'https://images.pexels.com/photos/5584052/pexels-photo-5584052.jpeg?auto=compress&cs=tinysrgb&w=900'],
        ];
    @endphp

    <section class="relative min-h-screen overflow-hidden bg-[#07113d] text-white" data-slider>
        <div class="absolute inset-0">
            @foreach ($heroSlides as $index => $slide)
                <img src="{{ $imageSrc($slide['image']) }}" alt="{{ $slide['title'] }}" class="slider-image {{ $index === 0 ? 'is-active' : '' }}" data-slider-image>
            @endforeach
        </div>
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(5,16,48,0.92),rgba(5,16,48,0.54),rgba(5,16,48,0.16))]"></div>
        <div class="absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-[#07113d] to-transparent"></div>

        <div class="relative mx-auto flex min-h-screen max-w-7xl items-center px-4 pb-32 pt-28 lg:px-6">
            <div class="max-w-4xl reveal">
                <p class="mb-5 inline-flex max-w-full rounded bg-white/12 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-white backdrop-blur">{{ config('mireka.company.tagline') }}</p>
                <div class="relative min-h-[320px] sm:min-h-[350px] lg:min-h-[390px]">
                    @foreach ($heroSlides as $index => $slide)
                        <div class="slider-copy {{ $index === 0 ? 'is-active' : '' }}" data-slider-copy>
                            <h1 class="max-w-4xl text-4xl font-black leading-[1.05] sm:text-5xl lg:text-[54px] xl:text-[62px]">{{ $slide['title'] }}</h1>
                            <p class="mt-5 max-w-2xl text-base font-semibold leading-8 text-white/82">{{ $slide['summary'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="absolute inset-x-0 bottom-8 z-10 flex flex-col items-center gap-3 text-white">
            <a href="#profil" class="text-lg font-black">Explore</a>
            <a href="#profil" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/40 text-2xl font-black transition hover:bg-white hover:text-[#07113d]" aria-label="Explore section">&darr;</a>
        </div>

        <div class="absolute bottom-8 left-6 z-10 hidden items-center gap-3 lg:flex">
            <button type="button" class="slider-arrow" data-slider-prev aria-label="Slide sebelumnya">&lsaquo;</button>
            <div class="flex gap-2">
                @foreach ($heroSlides as $index => $slide)
                    <button type="button" class="slider-dot {{ $index === 0 ? 'is-active' : '' }}" data-slider-dot aria-label="Buka slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <button type="button" class="slider-arrow" data-slider-next aria-label="Slide berikutnya">&rsaquo;</button>
        </div>
    </section>

    <section id="profil" class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">Tentang Kami</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Konsultan mandiri untuk proyek infrastruktur yang membutuhkan ketelitian.</h2>
            </div>
            <div class="reveal grid gap-6">
                <p class="text-lg leading-9 text-[#3f4b63]">{{ config('mireka.company.description') }}</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-[#f1f6fb] p-5">
                        <span class="block text-xs font-black uppercase tracking-[0.18em] text-[#0c62a2]">NIB</span>
                        <strong class="mt-2 block text-xl text-[#07113d]">{{ config('mireka.company.nib') }}</strong>
                    </div>
                    <div class="rounded-lg bg-[#f1f6fb] p-5">
                        <span class="block text-xs font-black uppercase tracking-[0.18em] text-[#0c62a2]">Domisili</span>
                        <strong class="mt-2 block text-xl text-[#07113d]">Bandung</strong>
                    </div>
                    <div class="rounded-lg bg-[#f1f6fb] p-5">
                        <span class="block text-xs font-black uppercase tracking-[0.18em] text-[#0c62a2]">Asosiasi</span>
                        <strong class="mt-2 block text-xl text-[#07113d]">INKINDO & KADIN</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f4f7fb]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="reveal mb-10 max-w-3xl">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">Layanan Kami</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Solusi terintegrasi untuk kebutuhan teknis dan manajemen proyek.</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($serviceCards as $index => $service)
                    <article class="service-card reveal group overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-black/5" style="--delay: {{ $index * 80 }}ms">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ $imageSrc($service['image']) }}" alt="{{ $service['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-black text-[#07113d]">{{ $service['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-[#4b5565]">{{ $service['summary'] }}</p>
                            <a href="{{ route('services') }}" class="mt-5 inline-flex text-sm font-black text-[#0c62a2]">Learn More</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#07113d] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-20 lg:grid-cols-[0.75fr_1.25fr] lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-[#37b7ff]">Pilar Keunggulan</p>
                <h2 class="mt-4 text-3xl font-black leading-tight sm:text-5xl">Dibangun untuk hasil kerja yang terukur dan dapat dipercaya.</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($pillars as $index => $pillar)
                    <div class="reveal rounded-lg border border-white/14 bg-white/[0.08] p-6 backdrop-blur" style="--delay: {{ $index * 80 }}ms">
                        <span class="text-sm font-black text-[#37b7ff]">{{ $pillar['number'] }}</span>
                        <h3 class="mt-5 text-xl font-black">{{ $pillar['title'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-white/72">{{ $pillar['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="reveal mb-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">Pencapaian</p>
                    <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Fondasi kredibilitas Mitra Reka.</h2>
                </div>
                <p class="max-w-xl leading-8 text-[#4b5565]">Angka berikut merangkum legalitas, klasifikasi, dan ruang lingkup layanan yang menjadi dasar kerja perusahaan.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $index => $stat)
                    <div class="counter-card reveal rounded-lg border border-black/10 p-6" style="--delay: {{ $index * 70 }}ms">
                        <strong class="block text-5xl font-black text-[#0c62a2]">{{ $stat['value'] }}</strong>
                        <span class="mt-3 block text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#f4f7fb]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">Mitra & Klien</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Bekerja dalam ekosistem profesional.</h2>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($clients as $index => $client)
                    <div class="reveal rounded-lg bg-white px-5 py-6 text-center text-lg font-black text-[#07113d] shadow-sm ring-1 ring-black/5" style="--delay: {{ $index * 45 }}ms">{{ $client }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="reveal mb-10 max-w-3xl">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">News & Article</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Update dan insight terbaru.</h2>
            </div>
            <div class="grid gap-6 lg:grid-cols-3">
                @foreach ($news as $index => $item)
                    <article class="service-card reveal overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-black/10" style="--delay: {{ $index * 80 }}ms">
                        <div class="aspect-video overflow-hidden">
                            <img src="{{ $imageSrc($item['image']) }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-black uppercase tracking-[0.18em] text-[#0c62a2]">{{ $item['tag'] }}</span>
                            <h3 class="mt-4 text-xl font-black leading-snug text-[#07113d]">{{ $item['title'] }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#0c62a2] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-16 lg:grid-cols-[1fr_auto] lg:items-center lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.24em] text-white/70">Connect With Us</p>
                <h2 class="mt-4 text-3xl font-black sm:text-5xl">Butuh solusi spesifik untuk proyek Anda?</h2>
                <p class="mt-5 max-w-2xl leading-8 text-white/78">Tim Mitra Reka siap membantu membaca kebutuhan, ruang lingkup, legalitas, dan langkah teknis berikutnya.</p>
            </div>
            <a href="{{ route('contact') }}" class="reveal inline-flex rounded bg-white px-7 py-4 text-sm font-black text-[#0c62a2] transition hover:bg-[#07113d] hover:text-white">Contact Us</a>
        </div>
    </section>
@endsection
