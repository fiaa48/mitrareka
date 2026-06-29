@extends('layouts.company', ['title' => 'Portofolio | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Portofolio',
        'title' => 'Dokumen pendukung, bidang kerja, dan ruang pengembangan portofolio.',
        'subtitle' => 'Halaman ini menampilkan cuplikan dokumen company profile dan disiapkan untuk dikembangkan menjadi daftar proyek, klien, berita, serta galeri pekerjaan lapangan.',
        'image' => 'project-3.png',
    ])

    @if ($projects->isNotEmpty())
        @php
            $portfolioDetails = $projects->values()->map(function ($project, $index) {
                $mainImage = $project->imageUrl() ?: asset('images/mireka/project-3.png');

                return [
                    'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'title' => $project->title,
                    'category' => $project->category ?: '-',
                    'client' => $project->client ?: '-',
                    'location' => $project->location ?: '-',
                    'year' => $project->year ?: '-',
                    'description' => $project->description ?: 'Deskripsi project belum tersedia.',
                    'image' => $mainImage,
                ];
            });
        @endphp

        <section class="bg-white">
            <div id="portfolio-list" class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
                <div class="mb-12 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                    <div class="reveal">
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Pengalaman Project</p>
                        <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Project yang pernah ditangani Mitra Reka.</h2>
                    </div>
                    <p class="reveal max-w-xl leading-8 text-[#4b5565]" style="--delay: 100ms">Daftar ini dikelola dari admin panel dan dapat diperbarui saat ada pengalaman, dokumentasi, atau kategori pekerjaan baru.</p>
                </div>
                <div class="reveal overflow-hidden bg-white shadow-sm ring-1 ring-black/5" style="--delay: 120ms">
                    <div class="overflow-x-auto">
                        <table class="min-w-[900px] w-full border-collapse text-left">
                            <thead class="bg-[#07113d] text-white">
                                <tr>
                                    <th scope="col" class="w-20 px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">No</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Project Name</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Category</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Client</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Year</th>
                                    <th scope="col" class="w-32 px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 bg-white">
                                @foreach ($projects as $index => $project)
                                    <tr class="transition hover:bg-[#f6f8fb]">
                                        <td class="px-5 py-5 text-sm font-black text-[#f39a1e]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-5 py-5">
                                            <h3 class="text-base font-black leading-snug text-[#07113d]">{{ $project->title }}</h3>
                                            @if ($project->location)
                                                <p class="mt-1 text-sm font-semibold text-[#4b5565]">{{ $project->location }}</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-5">
                                            <div class="flex flex-wrap gap-2">
                                                <span class="text-xs font-black uppercase tracking-[0.14em] text-[#f39a1e]">{{ $project->category }}</span>
                                                @if ($project->is_featured)
                                                    <span class="rounded bg-[#f39a1e]/15 px-2 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-[#a7660d]">Unggulan</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-5 text-sm font-bold text-[#07113d]">{{ $project->client ?: '-' }}</td>
                                        <td class="px-5 py-5 text-sm font-bold text-[#07113d]">{{ $project->year ?: '-' }}</td>
                                        <td class="px-5 py-5">
                                            <button
                                                type="button"
                                                class="project-detail-button inline-flex items-center justify-center bg-[#f39a1e] px-4 py-2 text-sm font-black text-white shadow-sm transition hover:bg-[#d98212] focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/25"
                                                data-project-index="{{ $index }}"
                                            >
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="portfolio-detail" class="portfolio-modal fixed inset-0 z-[80] hidden items-center justify-center bg-[#07113d]/75 px-4 py-6 backdrop-blur-md sm:px-6" role="dialog" aria-modal="true" aria-labelledby="portfolioDetailTitle">
            <button type="button" class="absolute inset-0 cursor-default" data-portfolio-close aria-label="Tutup detail project"></button>

            <article id="portfolio-detail-panel" tabindex="-1" class="portfolio-modal-card relative flex max-h-[88vh] w-full max-w-6xl flex-col overflow-hidden rounded-lg bg-white shadow-2xl ring-1 ring-white/20 focus:outline-none">
                <div class="flex items-center justify-between gap-4 border-b border-black/10 bg-white px-5 py-4 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-[#f39a1e]">Detail Project</p>
                        <p id="portfolioDetailModalKicker" class="mt-1 truncate text-sm font-bold text-[#4b5565]"></p>
                    </div>
                    <button type="button" data-portfolio-close class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-black/10 bg-[#f6f8fb] text-2xl font-black leading-none text-[#07113d] transition hover:bg-[#07113d] hover:text-white focus:outline-none focus:ring-4 focus:ring-[#1599d3]/20" aria-label="Tutup detail project">
                        x
                    </button>
                </div>

                <div class="overflow-y-auto">
                    <div class="grid lg:grid-cols-[1.05fr_0.95fr]">
                        <div class="relative min-h-[280px] bg-[#07113d] sm:min-h-[420px] lg:min-h-[560px]">
                            <img id="portfolioDetailImage" src="" alt="" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/92 via-[#07113d]/28 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                                <span id="portfolioDetailNumber" class="inline-flex rounded-full bg-white/95 px-4 py-2 text-xs font-black uppercase tracking-[0.16em] text-[#07113d]"></span>
                                <p id="portfolioDetailCategory" class="mt-5 text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]"></p>
                                <h2 id="portfolioDetailTitle" class="mt-3 text-2xl font-black leading-tight text-white sm:text-4xl"></h2>
                            </div>
                        </div>

                        <div class="bg-white p-6 sm:p-8">
                            <dl class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Client</dt>
                                    <dd id="portfolioDetailClient" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Location</dt>
                                    <dd id="portfolioDetailLocation" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Year</dt>
                                    <dd id="portfolioDetailYear" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Category</dt>
                                    <dd id="portfolioDetailCategoryMeta" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                            </dl>

                            <div class="mt-8">
                                <p class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Complete Description</p>
                                <p id="portfolioDetailDescription" class="mt-4 whitespace-pre-line text-sm leading-7 text-[#4b5565] sm:text-base"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var projects = @json($portfolioDetails);
                var detailButtons = document.querySelectorAll('.project-detail-button');
                var detailSection = document.getElementById('portfolio-detail');
                var detailPanel = document.getElementById('portfolio-detail-panel');
                var closeButtons = document.querySelectorAll('[data-portfolio-close]');
                var image = document.getElementById('portfolioDetailImage');
                var number = document.getElementById('portfolioDetailNumber');
                var title = document.getElementById('portfolioDetailTitle');
                var modalKicker = document.getElementById('portfolioDetailModalKicker');
                var category = document.getElementById('portfolioDetailCategory');
                var categoryMeta = document.getElementById('portfolioDetailCategoryMeta');
                var client = document.getElementById('portfolioDetailClient');
                var location = document.getElementById('portfolioDetailLocation');
                var year = document.getElementById('portfolioDetailYear');
                var description = document.getElementById('portfolioDetailDescription');

                function renderProject(project) {
                    image.src = project.image;
                    image.alt = project.title;
                    number.textContent = 'Project ' + project.number;
                    title.textContent = project.title;
                    modalKicker.textContent = project.client + ' - ' + project.year;
                    category.textContent = project.category;
                    categoryMeta.textContent = project.category;
                    client.textContent = project.client;
                    location.textContent = project.location;
                    year.textContent = project.year;
                    description.textContent = project.description;
                }

                function openDetail(project, trigger) {
                    renderProject(project);

                    detailButtons.forEach(function (item) {
                        item.classList.remove('bg-[#07113d]');
                        item.classList.add('bg-[#f39a1e]');
                    });
                    trigger.classList.remove('bg-[#f39a1e]');
                    trigger.classList.add('bg-[#07113d]');

                    detailSection.classList.remove('hidden');
                    detailSection.classList.add('flex');
                    document.body.classList.add('overflow-hidden');

                    window.setTimeout(function () {
                        detailPanel.focus();
                    }, 80);
                }

                function closeDetail() {
                    detailSection.classList.add('hidden');
                    detailSection.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                    detailButtons.forEach(function (item) {
                        item.classList.remove('bg-[#07113d]');
                        item.classList.add('bg-[#f39a1e]');
                    });
                }

                detailButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        var project = projects[Number(button.dataset.projectIndex)];

                        if (! project) {
                            return;
                        }

                        openDetail(project, button);
                    });
                });

                closeButtons.forEach(function (button) {
                    button.addEventListener('click', closeDetail);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && ! detailSection.classList.contains('hidden')) {
                        closeDetail();
                    }
                });
            });
        </script>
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
