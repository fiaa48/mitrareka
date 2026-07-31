@extends('layouts.company', ['title' => 'Layanan | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $hasManagedServices = $constructionServices->isNotEmpty() || $nonConstructionServices->isNotEmpty();
        $fallbackImages = ['building.jpg', 'planning.jpg', 'water.jpg', 'landscape.jpg', 'project-1.png', 'project-2.jpg'];
        $constructionDefaults = collect(config('mireka.construction_services'))->keyBy('code');
        $constructionTitleDefaults = collect(config('mireka.construction_services'))->keyBy('title');
        $nonConstructionDefaults = collect(config('mireka.non_construction_services'))->keyBy('title');
        $managedConstructionExtras = $hasManagedServices
            ? $constructionServices->filter(fn ($service) => ! $constructionDefaults->has($service->code) && ! $constructionTitleDefaults->has($service->title))
            : collect();
        $managedNonConstructionExtras = $hasManagedServices
            ? $nonConstructionServices->filter(fn ($service) => ! $nonConstructionDefaults->has($service->title))
            : collect();
        $constructionList = collect(config('mireka.construction_services'))->concat($managedConstructionExtras);
        $nonConstructionList = collect(config('mireka.non_construction_services'))->concat($managedNonConstructionExtras);

        // Lookup ke record database berdasarkan code/title, dipakai buat SEMUA service
        // (baik yang default config maupun yang extra) supaya foto selalu ambil dari database.
        $constructionByCode = $constructionServices->keyBy('code');
        $constructionByTitle = $constructionServices->keyBy('title');
        $nonConstructionByTitle = $nonConstructionServices->keyBy('title');

        $normalizeService = function ($service, $index, $category) use ($fallbackImages, $constructionDefaults, $constructionTitleDefaults, $nonConstructionDefaults, $constructionByCode, $constructionByTitle, $nonConstructionByTitle) {
            $isManagedService = is_object($service);
            $rawCode = $isManagedService ? $service->code : ($service['code'] ?? null);
            $rawTitle = $isManagedService ? $service->title : $service['title'];
            $default = $category === 'construction'
                ? ($constructionDefaults->get($rawCode) ?? $constructionTitleDefaults->get($rawTitle))
                : $nonConstructionDefaults->get($rawTitle);

            // Cari record database yang cocok, walaupun service ini defaultnya dari config.
            $dbService = $isManagedService
                ? $service
                : ($category === 'construction'
                    ? ($constructionByCode->get($rawCode) ?? $constructionByTitle->get($rawTitle))
                    : $nonConstructionByTitle->get($rawTitle));

            $items = collect($default['items'] ?? ($isManagedService ? ($service->items ?? []) : ($service['items'] ?? [])));
            $details = collect($default['details'] ?? ($isManagedService ? ($service->details ?? []) : ($service['details'] ?? [])));
            $summary = $default['summary'] ?? ($isManagedService ? $service->summary : ($service['summary'] ?? $items->join(', ')));
            $imageName = $default['image'] ?? ($isManagedService ? $fallbackImages[$index % count($fallbackImages)] : ($service['image'] ?? $fallbackImages[$index % count($fallbackImages)]));
            $fallbackImage = asset('images/mireka/' . $imageName);

            // Foto SELALU diprioritaskan dari database kalau ada record yang cocok.
            $managedImages = $dbService ? collect($dbService->imageUrls()) : collect();
            $image = $managedImages->first() ?: $fallbackImage;
            $images = $managedImages->isNotEmpty() ? $managedImages->values() : collect([$fallbackImage]);

            return [
                'id' => $category . '-' . $index,
                'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'title' => $default['title'] ?? $rawTitle,
                'summary' => $summary,
                'code' => $default['code'] ?? $rawCode,
                'items' => $items,
                'details' => $details,
                'image' => $image,
                'images' => $images,
                'category' => $category === 'construction' ? 'Konstruksi' : 'Non-Konstruksi',
            ];
        };

        $constructionDirectory = $constructionList->values()->map(fn ($service, $index) => $normalizeService($service, $index, 'construction'));
        $nonConstructionDirectory = $nonConstructionList->values()->map(fn ($service, $index) => $normalizeService($service, $index, 'non-construction'));
    @endphp

    @include('partials.page-hero', [
        'eyebrow' => 'Layanan',
        'title' => 'Lingkup Layanan Konsultansi PT Mitra Reka Infrastruktur.',
        'subtitle' => 'Mitra Reka mendukung kebutuhan proyek sejak kajian awal, perencanaan teknis, survey lapangan, pengawasan, sampai pendampingan administrasi pekerjaan.',
        'image' => 'building.jpg',
    ])

    <section class="service-stage bg-[#f4f7fb]" data-service-list>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-6 lg:py-20">
            <div class="reveal mx-auto mb-14 max-w-4xl text-center">
                <p class="service-eyebrow mx-auto text-sm font-black uppercase tracking-[0.24em] text-[#0c62a2]">Lingkup Layanan</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Solusi Konsultansi untuk Pekerjaan Konstruksi dan Non-Konstruksi.</h2>
                <p class="mx-auto mt-5 max-w-3xl text-base font-semibold leading-8 text-[#4b5565]">Setiap layanan disiapkan untuk membantu pemilik pekerjaan, instansi, maupun mitra proyek memperoleh dasar teknis yang jelas, data lapangan yang akurat, dan dokumen kerja yang siap digunakan.</p>
            </div>

            <div class="service-section">
                <div class="service-section-heading reveal mx-auto mb-8 max-w-3xl text-center">
                    <span class="inline-flex rounded-full bg-[#07113d] px-5 py-2 text-xs font-black uppercase tracking-[0.16em] text-[#f39a1e]">Layanan Konstruksi</span>
                    <h3 class="mt-4 text-3xl font-black text-[#07113d] sm:text-4xl">Konsultansi Konstruksi</h3>
                    <p class="mt-3 text-sm font-semibold leading-7 text-[#4b5565]">Layanan rekayasa bangunan, sumber daya air, transportasi, tata ruang, wilayah, perkotaan, dan lingkungan bangunan.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($constructionDirectory as $service)
                        <button type="button" data-open-service-modal="{{ $service['id'] }}" class="service-tile service-tile-card group min-h-44 rounded-lg border px-5 py-6 text-left transition" style="--delay: {{ $loop->index * 55 }}ms">
                            <span class="service-tile-number grid h-12 w-12 place-items-center rounded-full text-sm font-black">{{ $service['number'] }}</span>
                            <span class="mt-6 block text-lg font-black leading-snug text-[#07113d]">{{ $service['title'] }}</span>
                            @if ($service['code'])
                                <span class="mt-4 inline-flex rounded bg-[#fff4df] px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-[#b76800]">{{ $service['code'] }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="service-section mt-16">
                <div class="service-section-heading reveal mx-auto mb-8 max-w-3xl text-center">
                    <span class="inline-flex rounded-full bg-[#07113d] px-5 py-2 text-xs font-black uppercase tracking-[0.16em] text-[#37b7ff]">Layanan Non-Konstruksi</span>
                    <h3 class="mt-4 text-3xl font-black text-[#07113d] sm:text-4xl">Konsultansi Non-Konstruksi</h3>
                    <p class="mt-3 text-sm font-semibold leading-7 text-[#4b5565]">Layanan pendukung untuk kebutuhan pertanian, transportasi, telematika, survey, studi, manajemen, dan jasa khusus.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($nonConstructionDirectory as $service)
                        @php
                            $isSurveyDetail = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($service['title']), ['jasa survey', 'jasa survei']);
                        @endphp

                        @if ($isSurveyDetail)
                            <a href="{{ route('services.survey') }}" class="service-tile service-tile-card group min-h-44 rounded-lg border px-5 py-6 text-left transition" style="--delay: {{ $loop->index * 55 }}ms">
                                <span class="service-tile-number grid h-12 w-12 place-items-center rounded-full text-sm font-black">{{ $service['number'] }}</span>
                                <span class="mt-6 block text-lg font-black leading-snug text-[#07113d]">{{ $service['title'] }}</span>
                                <span class="mt-4 inline-flex rounded bg-[#eef7fd] px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-[#0c62a2]">{{ $service['category'] }}</span>
                            </a>
                        @else
                            <button type="button" data-open-service-modal="{{ $service['id'] }}" class="service-tile service-tile-card group min-h-44 rounded-lg border px-5 py-6 text-left transition" style="--delay: {{ $loop->index * 55 }}ms">
                                <span class="service-tile-number grid h-12 w-12 place-items-center rounded-full text-sm font-black">{{ $service['number'] }}</span>
                                <span class="mt-6 block text-lg font-black leading-snug text-[#07113d]">{{ $service['title'] }}</span>
                                <span class="mt-4 inline-flex rounded bg-[#eef7fd] px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-[#0c62a2]">{{ $service['category'] }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="reveal mt-12 grid gap-6 rounded-lg bg-[#07113d] px-6 py-8 text-white shadow-xl sm:px-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.2em] text-[#37b7ff]">Butuh arahan?</p>
                    <h3 class="mt-3 text-2xl font-black sm:text-3xl">Ceritakan Kebutuhan Proyek, Tim Kami Akan Bantu Pilih Layanan yang Paling Sesuai.</h3>
                </div>
                <a href="{{ route('contact') }}" class="w-fit rounded bg-white px-6 py-4 text-sm font-black text-[#07113d] transition hover:bg-[#f39a1e]">Hubungi Tim</a>
            </div>
        </div>

        @foreach ($constructionDirectory->concat($nonConstructionDirectory) as $service)
            <div data-service-modal="{{ $service['id'] }}" class="service-modal fixed inset-0 z-[90] hidden overflow-y-auto bg-[#07113d]/80 px-4 py-6 backdrop-blur-sm sm:py-10" role="dialog" aria-modal="true" aria-labelledby="service-title-{{ $service['id'] }}">
                <div class="service-modal-card mx-auto max-w-5xl overflow-hidden rounded-lg bg-white shadow-2xl">
                    <div class="grid lg:grid-cols-[0.96fr_1.04fr]">
                        <div class="relative min-h-72 bg-[#07113d]">
                            <img data-service-image="{{ $service['id'] }}" src="{{ $service['image'] }}" alt="{{ $service['title'] }}" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-5 left-5 right-5 flex flex-wrap gap-2">
                                @if ($service['code'])
                                    <span class="rounded bg-[#f39a1e] px-3 py-2 text-xs font-black uppercase tracking-[0.14em] text-[#07113d]">{{ $service['code'] }}</span>
                                @endif
                                <span class="rounded bg-white px-3 py-2 text-xs font-black uppercase tracking-[0.14em] text-[#0c62a2]">{{ $service['category'] }}</span>
                            </div>
                            @if ($service['images']->count() > 1)
                                <div class="absolute left-5 top-5 flex flex-wrap gap-2">
                                    @foreach ($service['images'] as $imgIndex => $imgUrl)
                                        <button type="button" data-service-thumb data-target="{{ $service['id'] }}" data-src="{{ $imgUrl }}" class="h-10 w-10 overflow-hidden rounded border-2 border-white/70 transition hover:border-[#f39a1e]" aria-label="Lihat foto {{ $imgIndex + 1 }}">
                                            <img src="{{ $imgUrl }}" alt="Foto {{ $service['title'] }} {{ $imgIndex + 1 }}" class="h-full w-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="relative max-h-[82vh] overflow-y-auto p-6 sm:p-8">
                            <button type="button" data-close-service-modal class="absolute right-4 top-4 grid h-10 w-10 place-items-center rounded-full border border-[#dbe4ef] text-xl font-black text-[#07113d] transition hover:bg-[#07113d] hover:text-white" aria-label="Tutup detail layanan">x</button>
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-[#1599d3]">Detail Layanan {{ $service['number'] }}</p>
                            <h4 id="service-title-{{ $service['id'] }}" class="mt-4 pr-10 text-2xl font-black leading-tight text-[#07113d] sm:text-4xl">{{ $service['title'] }}</h4>
                            @if ($service['summary'])
                                <p class="mt-5 text-sm font-semibold leading-7 text-[#4b5565]">{{ $service['summary'] }}</p>
                            @endif
                            @if ($service['details']->isNotEmpty())
                                <div class="mt-7 grid gap-5">
                                    <p class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Detail jasa survey</p>
                                    @foreach ($service['details'] as $detail)
                                        <article class="overflow-hidden rounded-lg border border-[#dbe4ef] bg-[#f8fbff]">
                                            <div class="grid md:grid-cols-[0.36fr_0.64fr]">
                                                <div class="relative min-h-48 bg-[#07113d]">
                                                    <img src="{{ asset('images/mireka/' . ($detail['image'] ?? 'planning.jpg')) }}" alt="{{ $detail['title'] }}" class="absolute inset-0 h-full w-full object-cover">
                                                </div>
                                                <div class="p-5">
                                                    <h5 class="text-xl font-black leading-snug text-[#07113d]">{{ $detail['title'] }}</h5>
                                                    <p class="mt-4 text-xs font-black uppercase tracking-[0.16em] text-[#0c62a2]">Deskripsi</p>
                                                    <p class="mt-3 border-l-4 border-[#dbe4ef] pl-4 text-sm font-semibold leading-7 text-[#334155]">{{ $detail['description'] }}</p>
                                                    @if (! empty($detail['scope']))
                                                        <p class="mt-5 text-xs font-black uppercase tracking-[0.16em] text-[#07113d]">Cakupan pekerjaan</p>
                                                        <ul class="mt-3 grid gap-2 text-sm font-semibold leading-6 text-[#334155]">
                                                            @foreach ($detail['scope'] as $scope)
                                                                <li class="flex gap-2">
                                                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#f39a1e]"></span>
                                                                    <span>{{ $scope }}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @elseif ($service['items']->isNotEmpty())
                                <div class="mt-7 rounded-lg border border-[#dbe4ef] bg-[#f8fbff] p-5">
                                    <p class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Cakupan pekerjaan</p>
                                    <ol class="mt-5 grid gap-4 text-sm font-semibold leading-7 text-[#334155]">
                                        @foreach ($service['items'] as $item)
                                            <li class="flex gap-3">
                                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded bg-[#0c62a2] text-[11px] font-black text-white">{{ $loop->iteration }}</span>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endif
                            <a href="{{ route('contact') }}" class="mt-7 inline-flex rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white transition hover:bg-[#07113d]">Konsultasi layanan</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <script>
        (() => {
            const serviceList = document.querySelector('[data-service-list]');
            if (! serviceList) {
                return;
            }

            const modals = serviceList.querySelectorAll('[data-service-modal]');

            const closeModals = () => {
                modals.forEach((modal) => modal.classList.add('hidden'));
                document.body.classList.remove('overflow-hidden');
            };

            serviceList.addEventListener('click', (event) => {
                const thumb = event.target.closest('[data-service-thumb]');
                if (thumb) {
                    const mainImage = serviceList.querySelector(`[data-service-image="${thumb.dataset.target}"]`);
                    if (mainImage && thumb.dataset.src) {
                        mainImage.src = thumb.dataset.src;
                    }
                    return;
                }

                const trigger = event.target.closest('[data-open-service-modal]');
                const closeButton = event.target.closest('[data-close-service-modal]');

                if (closeButton) {
                    closeModals();
                    return;
                }

                if (! trigger) {
                    return;
                }

                const modal = serviceList.querySelector(`[data-service-modal="${trigger.dataset.openServiceModal}"]`);
                if (! modal) {
                    return;
                }

                closeModals();
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });

            modals.forEach((modal) => {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModals();
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeModals();
                }
            });
        })();
    </script>
@endsection
