@extends('layouts.company', ['title' => 'Portofolio | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => $portfolioPage->portfolio_hero_eyebrow ?: 'Portofolio',
        'title' => $portfolioPage->portfolio_hero_title ?: 'Dokumen Pendukung, Bidang Kerja, dan Ruang Pengembangan Portofolio.',
        'subtitle' => $portfolioPage->portfolio_hero_subtitle ?: 'Halaman ini menampilkan cuplikan dokumen company profile dan disiapkan untuk dikembangkan menjadi daftar proyek, klien, berita, serta galeri pekerjaan lapangan.',
        'image' => $portfolioPage->portfolio_hero_image_path ? 'storage/'.$portfolioPage->portfolio_hero_image_path : 'project-3.png',
    ])

    @if ($projects->isNotEmpty())
        @php
            // Ambil semua tahun & kategori unik untuk filter
            $tahunList = $projects->pluck('year')->filter()->unique()->sort()->values();
            $kategoriList = $projects->pluck('category')->filter()->unique()->sort()->values();
            $portfolioDetails = $projects->values()->map(function ($project, $index) {
                $mainImage = $project->imageUrl() ?: asset('images/mireka/project-3.png');
                // Gambar cover kontrak (jika ada kolom 'contract_image' di model, fallback ke mainImage)
                $contractImage = $project->contract_image
                    ? (str_starts_with($project->contract_image, 'http') ? $project->contract_image : asset('storage/' . $project->contract_image))
                    : $mainImage;

                return [
                    'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'title' => $project->title,
                    'category' => $project->category ?: '-',
                    'client' => $project->client ?: '-',
                    'location' => $project->location ?: '-',
                    'province' => $project->provinceName() ?: '-',
                    'year' => $project->year ?: '-',
                    'description' => $project->description ?: 'Deskripsi project belum tersedia.',
                    'image' => $mainImage,
                    'gallery' => $project->imageUrls() ?: [$mainImage],
                    'contract_image' => $contractImage,
                    'is_featured' => $project->is_featured ?? false,
                ];
            });
        @endphp

        <section class="bg-white">
            <div id="portfolio-list" class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
                <div class="mb-12 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                    <div class="reveal">
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Pengalaman Project</p>
                        <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Project yang pernah Ditangani Mitra Reka.</h2>
                    </div>
                    <p class="reveal max-w-xl leading-8 text-[#4b5565]" style="--delay: 100ms">Daftar ini dikelola dari admin dan dapat diperbarui saat ada pengalaman, dokumentasi, atau kategori pekerjaan baru.</p>
                </div>

                <!-- FILTER & PENCARIAN -->
                <div class="reveal mb-6 flex flex-wrap items-end gap-4 rounded-xl bg-[#f6f8fb] p-4 shadow-sm ring-1 ring-black/5" style="--delay: 80ms">
                    <div class="flex-1 min-w-[160px]">
                        <label for="searchInput" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Cari Proyek</label>
                        <input type="text" id="searchInput" placeholder="Judul atau klien..." class="mt-1 w-full rounded-lg border border-black/10 px-4 py-2 text-sm focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                    </div>
                    <div class="w-36">
                        <label for="filterYear" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Tahun</label>
                        <select id="filterYear" class="mt-1 w-full rounded-lg border border-black/10 px-4 py-2 text-sm focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                            <option value="all">Semua</option>
                            @foreach ($tahunList as $tahun)
                                <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-44">
                        <label for="filterCategory" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Kategori</label>
                        <select id="filterCategory" class="mt-1 w-full rounded-lg border border-black/10 px-4 py-2 text-sm focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                            <option value="all">Semua</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-48">
                        <label for="filterProvince" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Provinsi</label>
                        <select id="filterProvince" class="mt-1 w-full rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-[#4b5565] focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                            <option value="all">Semua Provinsi</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province }}">{{ $province }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-2 pb-1">
                        <input type="checkbox" id="filterFeatured" class="h-4 w-4 rounded border-black/10 text-[#f39a1e] focus:ring-2 focus:ring-[#f39a1e]/20">
                        <label for="filterFeatured" class="text-sm font-bold text-[#07113d]">Unggulan saja</label>
                    </div>
                    <button id="resetFilterBtn" class="rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-bold text-[#4b5565] transition hover:bg-[#07113d] hover:text-white">Atur Ulang</button>
                </div>

                <!-- TABEL PORTOFOLIO -->
                <div class="reveal overflow-hidden bg-white shadow-sm ring-1 ring-black/5" style="--delay: 120ms">
                    <div class="overflow-x-auto">
                        <table class="min-w-[900px] w-full border-collapse text-left" id="portfolioTable">
                            <thead class="bg-[#07113d] text-white">
                                <tr>
                                    <th scope="col" class="w-20 px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">No</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Nama Proyek</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Kategori</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Klien</th>
                                    <th scope="col" class="px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Tahun</th>
                                    <th scope="col" class="w-32 px-5 py-4 text-xs font-black uppercase tracking-[0.16em]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 bg-white" id="portfolioTableBody">
                                @foreach ($projects as $index => $project)
                                    @php
                                        $item = $portfolioDetails[$index];
                                    @endphp
                                    <tr class="transition hover:bg-[#f6f8fb]"
                                        data-year="{{ $project->year }}"
                                        data-category="{{ $project->category }}"
                                        data-province="{{ $project->provinceName() }}"
                                        data-featured="{{ $project->is_featured ? '1' : '0' }}"
                                        data-search="{{ strtolower($project->title . ' ' . $project->client) }}">
                                        <td class="px-5 py-5 text-sm font-black text-[#f39a1e]">{{ $item['number'] }}</td>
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
                                            <a href="{{ route('portfolio.show', $project) }}" class="inline-flex items-center justify-center bg-[#f39a1e] px-4 py-2 text-sm font-black text-white shadow-sm transition hover:bg-[#d98212] focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/25">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- MODAL DETAIL -->
        <section id="portfolio-detail" class="portfolio-modal fixed inset-0 z-[80] hidden items-center justify-center bg-[#07113d]/75 px-4 py-6 backdrop-blur-md sm:px-6" role="dialog" aria-modal="true" aria-labelledby="portfolioDetailTitle">
            <button type="button" class="absolute inset-0 cursor-default" data-portfolio-close aria-label="Tutup detail project"></button>

            <article id="portfolio-detail-panel" tabindex="-1" class="portfolio-modal-card relative flex max-h-[88vh] w-full max-w-6xl flex-col overflow-hidden rounded-lg bg-white shadow-2xl ring-1 ring-white/20 focus:outline-none">
                <div class="flex items-center justify-between gap-4 border-b border-black/10 bg-white px-5 py-4 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-[#f39a1e]">Detail Proyek</p>
                        <p id="portfolioDetailModalKicker" class="mt-1 truncate text-sm font-bold text-[#4b5565]"></p>
                    </div>
                    <button type="button" data-portfolio-close class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-black/10 bg-[#f6f8fb] text-2xl font-black leading-none text-[#07113d] transition hover:bg-[#07113d] hover:text-white focus:outline-none focus:ring-4 focus:ring-[#1599d3]/20" aria-label="Tutup detail project">
                        x
                    </button>
                </div>

                <div class="overflow-y-auto">
                    <div class="grid lg:grid-cols-[1.05fr_0.95fr]">
                        <!-- Bagian Gambar dengan Label Cover Kontrak -->
                        <div class="relative min-h-[280px] bg-[#07113d] sm:min-h-[420px] lg:min-h-[560px]">
                            <img id="portfolioDetailImage" src="" alt="" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/92 via-[#07113d]/28 to-transparent"></div>
                            <!-- Label Cover Kontrak (muncul jika ada contract_image) -->
                            <div id="contractLabel" class="absolute left-4 top-4 hidden rounded bg-[#f39a1e] px-3 py-1 text-xs font-black uppercase tracking-wider text-white shadow-lg">
                                Cover Kontrak
                            </div>
                            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                                <span id="portfolioDetailNumber" class="inline-flex rounded-full bg-white/95 px-4 py-2 text-xs font-black uppercase tracking-[0.16em] text-[#07113d]"></span>
                                <p id="portfolioDetailCategory" class="mt-5 text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]"></p>
                                <h2 id="portfolioDetailTitle" class="mt-3 text-2xl font-black leading-tight text-white sm:text-4xl"></h2>
                            </div>
                            <div id="portfolioGallery" class="absolute bottom-5 right-5 flex max-w-[75%] gap-2 overflow-x-auto rounded-lg bg-[#07113d]/70 p-2"></div>
                        </div>

                        <!-- Bagian Detail Info -->
                        <div class="bg-white p-6 sm:p-8">
                            <dl class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Klien</dt>
                                    <dd id="portfolioDetailClient" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Lokasi</dt>
                                    <dd id="portfolioDetailLocation" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Tahun</dt>
                                    <dd id="portfolioDetailYear" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                                <div class="rounded-md border border-black/10 bg-[#f8fbff] p-4">
                                    <dt class="text-[11px] font-black uppercase tracking-[0.16em] text-[#8a94a6]">Kategori</dt>
                                    <dd id="portfolioDetailCategoryMeta" class="mt-2 font-black leading-snug text-[#07113d]"></dd>
                                </div>
                            </dl>

                            <div class="mt-8">
                                <p class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Deskripsi Lengkap</p>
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
                var contractLabel = document.getElementById('contractLabel');
                var number = document.getElementById('portfolioDetailNumber');
                var title = document.getElementById('portfolioDetailTitle');
                var modalKicker = document.getElementById('portfolioDetailModalKicker');
                var category = document.getElementById('portfolioDetailCategory');
                var categoryMeta = document.getElementById('portfolioDetailCategoryMeta');
                var client = document.getElementById('portfolioDetailClient');
                var location = document.getElementById('portfolioDetailLocation');
                var year = document.getElementById('portfolioDetailYear');
                var description = document.getElementById('portfolioDetailDescription');
                var gallery = document.getElementById('portfolioGallery');

                function renderProject(project) {
                    // Tampilkan cover kontrak jika ada, jika tidak tampilkan gambar proyek
                    if (project.contract_image && project.contract_image !== project.image) {
                        image.src = project.contract_image;
                        contractLabel.classList.remove('hidden');
                    } else {
                        image.src = project.image;
                        contractLabel.classList.add('hidden');
                    }
                    var images = project.gallery && project.gallery.length ? project.gallery : [project.image];
                    image.src = images[0];
                    image.alt = project.title;
                    gallery.innerHTML = images.map(function (source, index) {
                        return '<button type="button" class="h-14 w-20 shrink-0 overflow-hidden rounded-md ring-2 ring-transparent transition hover:ring-[#f39a1e]" data-gallery-image="'+index+'"><img src="'+source+'" alt="Foto '+(index + 1)+'" class="h-full w-full object-cover"></button>';
                    }).join('');
                    gallery.querySelectorAll('[data-gallery-image]').forEach(function (button) { button.addEventListener('click', function () { image.src = images[Number(button.dataset.galleryImage)]; image.alt = project.title + ' foto ' + (Number(button.dataset.galleryImage) + 1); }); });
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
                        if (!project) return;
                        openDetail(project, button);
                    });
                });

                closeButtons.forEach(function (button) {
                    button.addEventListener('click', closeDetail);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && !detailSection.classList.contains('hidden')) {
                        closeDetail();
                    }
                });

                // --- FILTER & PENCARIAN ---
                var searchInput = document.getElementById('searchInput');
                var filterYear = document.getElementById('filterYear');
                var filterCategory = document.getElementById('filterCategory');
                var filterProvince = document.getElementById('filterProvince');
                var filterFeatured = document.getElementById('filterFeatured');
                var resetBtn = document.getElementById('resetFilterBtn');
                var tableRows = document.querySelectorAll('#portfolioTableBody tr');

                function filterTable() {
                    var searchTerm = searchInput.value.toLowerCase().trim();
                    var yearVal = filterYear.value;
                    var catVal = filterCategory.value;
                    var featuredOnly = filterFeatured.checked;

                    tableRows.forEach(function (row) {
                        var rowYear = row.dataset.year || '';
                        var rowCat = row.dataset.category || '';
                        var rowProvince = row.dataset.province || '';
                        var rowFeatured = row.dataset.featured === '1';
                        var searchData = row.dataset.search || '';

                        var matchSearch = searchTerm === '' || searchData.includes(searchTerm);
                        var matchYear = yearVal === 'all' || rowYear === yearVal;
                        var matchCat = catVal === 'all' || rowCat === catVal;
                        var matchProvince = filterProvince.value === 'all' || rowProvince === filterProvince.value;
                        var matchFeatured = !featuredOnly || rowFeatured;

                        if (matchSearch && matchYear && matchCat && matchProvince && matchFeatured) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                }

                searchInput.addEventListener('input', filterTable);
                filterYear.addEventListener('change', filterTable);
                filterCategory.addEventListener('change', filterTable);
                filterProvince.addEventListener('change', filterTable);
                filterFeatured.addEventListener('change', filterTable);

                resetBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    filterYear.value = 'all';
                    filterCategory.value = 'all';
                    filterProvince.value = 'all';
                    filterFeatured.checked = false;
                    filterTable();
                });
            });
        </script>

    @else
        <!-- Jika tidak ada projects, tampilkan galeri dokumen (tetap sama) -->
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

    <!-- BIDANG PORTOFOLIO (tetap) -->
    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Bidang Portofolio</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Kategori Pekerjaan yang Siap Ditampilkan sebagai Studi Kasus.</h2>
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
