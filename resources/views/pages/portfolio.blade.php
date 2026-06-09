@extends('layouts.company', ['title' => 'Portofolio | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Portofolio',
        'title' => 'Dokumen pendukung, bidang kerja, dan ruang pengembangan portofolio.',
        'subtitle' => 'Halaman ini menampilkan cuplikan dokumen company profile dan disiapkan untuk dikembangkan menjadi daftar proyek, klien, berita, serta galeri pekerjaan lapangan.',
        'image' => 'project-3.png',
    ])

    @if ($projects->isNotEmpty())
        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
                <div class="mb-12 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                    <div class="reveal">
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Pengalaman Project</p>
                        <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Project yang pernah ditangani Mitra Reka.</h2>
                    </div>
                    <p class="reveal max-w-xl leading-8 text-[#4b5565]" style="--delay: 100ms">Daftar ini dikelola dari admin panel dan dapat diperbarui saat ada pengalaman, dokumentasi, atau kategori pekerjaan baru.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $index => $project)
                        <article class="service-card reveal overflow-hidden bg-[#f6f8fb] shadow-sm ring-1 ring-black/5" style="--delay: {{ ($index % 3) * 90 }}ms">
                            @if ($project->imageUrl())
                                <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="aspect-[4/3] w-full object-cover">
                            @endif
                            <div class="p-6">
                                <div class="flex flex-wrap gap-2">
                                    <span class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">{{ $project->category }}</span>
                                    @if ($project->is_featured)
                                        <span class="rounded bg-[#f39a1e]/15 px-2 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-[#a7660d]">Unggulan</span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-xl font-black leading-snug text-[#07113d]">{{ $project->title }}</h3>
                                <p class="mt-4 leading-7 text-[#4b5565]">{{ $project->description }}</p>
                                <div class="mt-5 grid gap-1 text-sm font-bold text-[#07113d]">
                                    @if ($project->client)
                                        <p>Klien: {{ $project->client }}</p>
                                    @endif
                                    @if ($project->location || $project->year)
                                        <p>{{ collect([$project->location, $project->year])->filter()->join(' - ') }}</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
                <div class="mb-12 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                    <div class="reveal">
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Galeri Dokumen</p>
                        <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Cuplikan kredensial perusahaan.</h2>
                    </div>
                    <p class="reveal max-w-xl leading-8 text-[#4b5565]" style="--delay: 100ms">Aset ini diambil dari dokumen company profile. Saat data proyek aktual sudah tersedia, bagian ini bisa diganti menjadi studi kasus lengkap.</p>
                </div>
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @foreach (['project-1.png', 'project-2.jpg', 'project-3.png', 'project-4.jpg'] as $index => $image)
                        <article class="service-card reveal overflow-hidden bg-[#f6f8fb] shadow-sm ring-1 ring-black/5" style="--delay: {{ $index * 90 }}ms">
                            <img src="{{ asset('images/mireka/' . $image) }}" alt="Dokumen pendukung {{ $index + 1 }}" class="aspect-[3/2] w-full object-cover">
                            <div class="p-5">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">Lampiran {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                                <h3 class="mt-2 text-lg font-black text-[#07113d]">Kredensial Perusahaan</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Bidang Portofolio</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Kategori pekerjaan yang siap ditampilkan sebagai studi kasus.</h2>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach (['Perencanaan dan rekayasa infrastruktur', 'Survey, pemetaan, dan sistem informasi geografis', 'Studi kelayakan, penelitian, dan bantuan teknis', 'Tata ruang, pengembangan wilayah, dan perkotaan', 'Dokumen lingkungan dan pengawasan teknik', 'Manajemen, telematika, dan jasa khusus'] as $index => $item)
                    <div class="reveal border border-black/10 bg-white p-6" style="--delay: {{ ($index % 3) * 80 }}ms">
                        <span class="text-sm font-black text-[#f39a1e]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span>
                        <h3 class="mt-4 text-xl font-black leading-snug text-[#07113d]">{{ $item }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
