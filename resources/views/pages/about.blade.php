@extends('layouts.company', ['title' => 'Tentang Kami | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Tentang Kami',
        'title' => 'Profil Perusahaan, Pengurus, dan Struktur Organisasi.',
        'subtitle' => 'Mitra Reka Infrastruktur dibangun sebagai konsultan mandiri yang memadukan tenaga ahli berpengalaman, sistem administrasi profesional, dan pendekatan teknis yang tepat guna.',
        'image' => isset($companyProfile) && $companyProfile->hero_image_path
            ? 'storage/' . $companyProfile->hero_image_path
            : 'hero.jpg',
    ])

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-[0.78fr_1.22fr] lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Latar Belakang</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Berpikir ke Depan, Bekerja Cepat, dan Menyelesaikan Masalah Secara Terukur.</h2>
            </div>
            <div class="grid gap-6 text-[#4b5565] md:grid-cols-2">
                <p class="reveal leading-8">Menghadapi perubahan yang cepat dan kompleks, perusahaan dituntut berpandangan ke depan dengan visi dan misi yang akurat, kreativitas, kecepatan bertindak, serta dukungan teknologi.</p>
                <p class="reveal leading-8" style="--delay: 80ms">PT Mitra Reka Infrastruktur hadir untuk memberi bantuan dan pelayanan dalam perencanaan umum, studi kelayakan, perencanaan teknik, dokumen lingkungan, pengawasan teknik, penelitian, dan pengembangan berbagai bidang.</p>
                <div class="reveal border-l-4 border-[#f39a1e] bg-[#f6f8fb] p-6 md:col-span-2" style="--delay: 120ms">
                    <p class="text-xl font-black leading-8 text-[#07113d]">Setiap pekerjaan diselesaikan dengan sistem teknis dan administrasi profesional agar berdaya guna dan berhasil guna secara maksimal.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f6f8fb]">
        @php
            $teamImages = isset($companyProfile)
                ? collect($companyProfile->team_image_paths ?: [])->map(fn ($path) => asset('storage/' . $path))->values()
                : collect();
        @endphp
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-20 lg:grid-cols-[0.95fr_1.05fr] lg:items-center lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#1599d3]">Kebersamaan Tim</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Didukung Tim yang Solid dan Saling Menguatkan.</h2>
                <p class="mt-5 max-w-2xl text-base font-medium leading-8 text-[#4b5565]">Kolaborasi internal menjadi bagian penting dalam menjaga kualitas layanan, kecepatan koordinasi, dan ketepatan hasil kerja di setiap proyek.</p>
            </div>
            <figure class="reveal relative overflow-hidden rounded-lg border border-[#1599d3]/20 bg-white p-2 shadow-xl shadow-[#07113d]/10" style="--delay: 80ms" data-team-slider>
                <div class="flex transition-transform duration-500 ease-out" data-team-track>
                    @forelse ($teamImages as $image)
                        <img src="{{ $image }}" alt="Kebersamaan tim PT Mitra Reka Infrastruktur" class="aspect-[4/3] min-w-full rounded-md object-cover">
                    @empty
                        <img src="{{ asset('images/mireka/team-about.jpeg') }}" alt="Kebersamaan tim PT Mitra Reka Infrastruktur" class="aspect-[4/3] min-w-full rounded-md object-cover">
                    @endforelse
                </div>
                @if ($teamImages->count() > 1)
                    <button type="button" data-team-prev aria-label="Foto sebelumnya" class="absolute left-5 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-[#07113d]/75 text-white transition hover:bg-[#07113d]">&#10094;</button>
                    <button type="button" data-team-next aria-label="Foto berikutnya" class="absolute right-5 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-[#07113d]/75 text-white transition hover:bg-[#07113d]">&#10095;</button>
                    <div class="absolute bottom-5 left-1/2 flex -translate-x-1/2 gap-2">
                        @foreach ($teamImages as $image)
                            <button type="button" data-team-dot="{{ $loop->index }}" aria-label="Tampilkan foto {{ $loop->iteration }}" class="h-2.5 w-2.5 rounded-full bg-white/70"></button>
                        @endforeach
                    </div>
                @endif
            </figure>
        </div>
    </section>

    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            @php
                $management = collect(config('mireka.management'))
                    ->values()
                    ->map(function ($person, $index) {
                        return array_merge($person, [
                            'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                            'initial' => match ($index) {
                                0 => 'SR',
                                1 => 'GS',
                                default => 'AH',
                            },
                            'tone' => match ($index) {
                                0 => 'orange',
                                1 => 'blue',
                                default => 'teal',
                            },
                        ]);
                    });
                $leadManager = $management->first();
                $otherManagers = $management->slice(1)->values();
            @endphp
            <div class="mb-10 reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Pengurus Perusahaan</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Manajemen Inti Perusahaan.</h2>
            </div>
            <div class="management-chart reveal">
                <article class="management-node management-node-lead" style="--tone: #f39a1e; --tone-soft: #fff4df;">
                    <span class="management-avatar">
                        <span>{{ $leadManager['initial'] }}</span>
                    </span>
                    <div class="management-copy">
                        <span class="management-number">{{ $leadManager['number'] }}.</span>
                        <h3>{{ $leadManager['name'] }}</h3>
                        <p>{{ $leadManager['role'] }}</p>
                    </div>
                </article>

                <div class="management-branch" aria-hidden="true">
                    <span></span>
                </div>

                <div class="management-grid">
                    @foreach ($otherManagers as $index => $person)
                        <article class="management-node" style="--tone: {{ $person['tone'] === 'blue' ? '#1d5795' : '#25b8aa' }}; --tone-soft: {{ $person['tone'] === 'blue' ? '#e8f3ff' : '#e7fbf7' }};">
                            <span class="management-avatar">
                                <span>{{ $person['initial'] }}</span>
                            </span>
                            <div class="management-copy">
                                <span class="management-number">{{ $person['number'] }}.</span>
                                <h3>{{ $person['name'] }}</h3>
                                <p>{{ $person['role'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-12 max-w-4xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Struktur Organisasi</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-4xl">Struktur Pengurus dan Pembagian Fungsi Perusahaan.</h2>
                <p class="mt-4 max-w-3xl text-base font-medium leading-8 text-[#4b5565]">Alur organisasi ditata dari pengawasan, kepemimpinan, operasional, hingga divisi pendukung agar setiap fungsi terlihat jelas.</p>
            </div>
            <div class="org-chart reveal">
                <div class="org-chart-scroll">
                    <div class="org-top-stack">
                        <article class="org-node" style="--tone: #f39a1e; --tone-soft: #fff4df;">
                            <span class="org-avatar"><span>DK</span></span>
                            <span class="org-node-copy">
                                <span class="org-node-title">Dewan Komisaris</span>
                                <span class="org-node-label">Pengawasan</span>
                            </span>
                        </article>
                        <span class="org-line-vertical" aria-hidden="true"></span>
                        <article class="org-node" style="--tone: #1d5795; --tone-soft: #e8f3ff;">
                            <span class="org-avatar"><span>DU</span></span>
                            <span class="org-node-copy">
                                <span class="org-node-title">Direktur Utama</span>
                                <span class="org-node-label">Kepemimpinan</span>
                            </span>
                        </article>
                        <span class="org-line-vertical" aria-hidden="true"></span>
                        <article class="org-node org-node-wide" style="--tone: #25b8aa; --tone-soft: #e7fbf7;">
                            <span class="org-avatar"><span>DO</span></span>
                            <span class="org-node-copy">
                                <span class="org-node-title">Direktur Operasional dan Teknis</span>
                                <span class="org-node-label">Operasional</span>
                            </span>
                        </article>
                    </div>

                    <div class="org-main-branch" aria-hidden="true">
                        <span></span>
                    </div>

                    <div class="org-branch-grid">
                        <section class="org-branch">
                            <article class="org-node org-node-branch" style="--tone: #f39a1e; --tone-soft: #fff4df;">
                                <span class="org-avatar"><span>PG</span></span>
                                <span class="org-node-copy">
                                    <span class="org-node-title">Divisi Pengembangan</span>
                                    <span class="org-node-label">Koordinasi fungsi</span>
                                </span>
                            </article>
                            <span class="org-line-vertical org-line-small" aria-hidden="true"></span>
                            <div class="org-child-grid">
                                <article class="org-node org-node-child" style="--tone: #f39a1e; --tone-soft: #fff4df;">
                                    <span class="org-avatar"><span>PR</span></span>
                                    <span class="org-node-copy"><span class="org-node-title">Divisi Pemasaran, Pembina Relasi dan Promosi</span></span>
                                </article>
                                <article class="org-node org-node-child" style="--tone: #f39a1e; --tone-soft: #fff4df;">
                                    <span class="org-avatar"><span>ST</span></span>
                                    <span class="org-node-copy"><span class="org-node-title">Staff</span></span>
                                </article>
                            </div>
                        </section>

                        <section class="org-branch">
                            <article class="org-node org-node-branch" style="--tone: #1d5795; --tone-soft: #e8f3ff;">
                                <span class="org-avatar"><span>TX</span></span>
                                <span class="org-node-copy">
                                    <span class="org-node-title">Divisi Teknis</span>
                                    <span class="org-node-label">Tenaga ahli</span>
                                </span>
                            </article>
                            <span class="org-line-vertical org-line-small" aria-hidden="true"></span>
                            <div class="org-child-grid org-child-grid-technical">
                                @foreach ([
                                    ['title' => 'Divisi Sipil', 'initial' => 'SP'],
                                    ['title' => 'Divisi Tata Ruang', 'initial' => 'TR'],
                                    ['title' => 'Divisi Arsitektur dan Landscaping', 'initial' => 'AL'],
                                    ['title' => 'Divisi Lingkungan', 'initial' => 'LG'],
                                    ['title' => 'Divisi Manajemen', 'initial' => 'MJ'],
                                ] as $item)
                                    <article class="org-node org-node-child" style="--tone: #1d5795; --tone-soft: #e8f3ff;">
                                        <span class="org-avatar"><span>{{ $item['initial'] }}</span></span>
                                        <span class="org-node-copy"><span class="org-node-title">{{ $item['title'] }}</span></span>
                                    </article>
                                @endforeach
                            </div>
                        </section>

                        <section class="org-branch">
                            <article class="org-node org-node-branch" style="--tone: #25b8aa; --tone-soft: #e7fbf7;">
                                <span class="org-avatar"><span>UM</span></span>
                                <span class="org-node-copy">
                                    <span class="org-node-title">Divisi Umum</span>
                                    <span class="org-node-label">Koordinasi fungsi</span>
                                </span>
                            </article>
                            <span class="org-line-vertical org-line-small" aria-hidden="true"></span>
                            <div class="org-child-grid">
                                <article class="org-node org-node-child" style="--tone: #25b8aa; --tone-soft: #e7fbf7;">
                                    <span class="org-avatar"><span>AP</span></span>
                                    <span class="org-node-copy"><span class="org-node-title">Divisi Administrasi dan Personalia</span></span>
                                </article>
                                <article class="org-node org-node-child" style="--tone: #25b8aa; --tone-soft: #e7fbf7;">
                                    <span class="org-avatar"><span>KP</span></span>
                                    <span class="org-node-copy"><span class="org-node-title">Divisi Keuangan dan Perlengkapan</span></span>
                                </article>
                                <article class="org-node org-node-child" style="--tone: #25b8aa; --tone-soft: #e7fbf7;">
                                    <span class="org-avatar"><span>ST</span></span>
                                    <span class="org-node-copy"><span class="org-node-title">Staff</span></span>
                                </article>
                            </div>
                        </section>
                    </div>

                    <div class="org-support">
                        <article class="org-node org-node-support" style="--tone: #1d5795; --tone-soft: #e8f3ff;">
                            <span class="org-avatar"><span>TA</span></span>
                            <span class="org-node-copy">
                                <span class="org-node-title">Tenaga Ahli</span>
                                <span class="org-node-label">Dukungan teknis lintas bidang</span>
                            </span>
                        </article>
                        <span class="org-line-vertical org-line-small" aria-hidden="true"></span>
                        <article class="org-node org-node-support" style="--tone: #07113d; --tone-soft: #edf2f7;">
                            <span class="org-avatar"><span>TP</span></span>
                            <span class="org-node-copy">
                                <span class="org-node-title">Tenaga Pendukung</span>
                                <span class="org-node-label">Dukungan lintas divisi</span>
                            </span>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        document.querySelectorAll('[data-team-slider]').forEach((slider) => {
            const track = slider.querySelector('[data-team-track]');
            const dots = [...slider.querySelectorAll('[data-team-dot]')];
            if (dots.length < 2) return;
            let active = 0;
            const show = (index) => {
                active = (index + dots.length) % dots.length;
                track.style.transform = `translateX(-${active * 100}%)`;
                dots.forEach((dot, i) => dot.classList.toggle('bg-[#1599d3]', i === active));
                dots.forEach((dot, i) => dot.classList.toggle('bg-white/70', i !== active));
            };
            let timer = setInterval(() => show(active + 1), 5000);
            const restart = () => { clearInterval(timer); timer = setInterval(() => show(active + 1), 5000); };
            slider.querySelector('[data-team-prev]')?.addEventListener('click', () => { show(active - 1); restart(); });
            slider.querySelector('[data-team-next]')?.addEventListener('click', () => { show(active + 1); restart(); });
            dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); restart(); }));
            show(0);
        });
    </script>
@endsection
