@extends('layouts.company', ['title' => 'Jasa Survei | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $activeService = $surveyServices->first();
        $interactiveSurveyServices = $surveyServices->map(fn ($service) => [
            'id' => $service['id'],
            'number' => $service['number'],
            'title' => $service['title'],
            'summary' => $service['summary'],
            'image' => asset($service['image']),
            'gallery' => collect($service['gallery'])->map(fn ($image) => asset($image))->values(),
            'what' => $service['what'],
            'objectives' => $service['objectives'],
            'benefits' => $service['benefits'],
            'applications' => $service['applications'],
            'deliverables' => $service['deliverables'],
        ])->values();
    @endphp

    <section class="relative isolate min-h-[520px] overflow-hidden bg-[#07113d]">
        <img src="{{ asset('images/services/jasa-survei-hero.jpg') }}" alt="Jasa Survei PT Mitra Reka Infrastruktur" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[#07113d]/95 via-[#07113d]/78 to-[#07113d]/35"></div>
        <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white to-transparent"></div>
        <div class="relative mx-auto flex min-h-[520px] max-w-7xl flex-col justify-end px-4 pb-16 pt-32 lg:px-6">
            <nav class="mb-8 flex flex-wrap items-center gap-3 text-sm font-bold text-white/80" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-[#f39a1e]">Home</a>
                <span class="text-white/45">/</span>
                <a href="{{ route('services') }}" class="transition hover:text-[#f39a1e]">Layanan</a>
                <span class="text-white/45">/</span>
                <span class="text-[#f39a1e]">Jasa Survei</span>
            </nav>
            <div class="max-w-4xl">
                <p class="text-sm font-black uppercase tracking-[0.28em] text-[#f39a1e]">Engineering Survey Services</p>
                <h1 class="mt-5 text-5xl font-black leading-tight text-white sm:text-6xl lg:text-7xl">Jasa Survei</h1>
                <p class="mt-6 max-w-3xl text-lg font-semibold leading-8 text-white/85">Layanan survei teknis, pemetaan, investigasi lapangan, pengujian lingkungan, dan asesmen struktur untuk mendukung keputusan perencanaan infrastruktur yang akurat.</p>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:px-6">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Ruang Lingkup</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Data lapangan yang presisi untuk desain, kajian, dan konstruksi.</h2>
            </div>
            <div class="space-y-6 text-base font-medium leading-8 text-[#4b5565]">
                <p>PT Mitra Reka Infrastruktur menyediakan berbagai layanan survei untuk kebutuhan perencanaan infrastruktur, rekayasa teknik, kajian lingkungan, studi kelayakan, pengawasan konstruksi, dan evaluasi aset eksisting.</p>
                <p>Pilih salah satu layanan di bawah untuk melihat detail metodologi, tujuan, manfaat, aplikasi, dan output yang dapat disiapkan oleh tim teknis kami.</p>
            </div>
        </div>
    </section>

    <section class="bg-[#f4f7fb]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-12 max-w-3xl">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#0c62a2]">Pilih Layanan</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Katalog jasa survei teknis.</h2>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($surveyServices as $index => $service)
                    <button
                        type="button"
                        data-survey-card="{{ $index }}"
                        class="survey-card group flex min-h-[245px] w-full flex-col rounded-xl bg-white p-6 text-left shadow-sm ring-1 ring-black/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:ring-[#f39a1e]/35 focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/25"
                    >
                        <div class="flex items-start gap-5">
                            <div class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-[#fff4df] text-[#f39a1e] ring-1 ring-[#f39a1e]/20 transition duration-300 group-hover:bg-[#f39a1e] group-hover:text-white">
                                @include('pages.partials.survey-icon', ['icon' => $service['icon']])
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">{{ $service['number'] }}</p>
                                <h3 class="mt-2 text-2xl font-black leading-snug text-[#07113d]">{{ $service['title'] }}</h3>
                            </div>
                        </div>

                        <p class="mt-5 leading-7 text-[#4b5565]">{{ $service['summary'] }}</p>

                        <span class="mt-auto flex justify-end pt-7">
                            <span class="inline-flex items-center gap-2 text-sm font-black text-[#f39a1e] transition group-hover:translate-x-1">
                                Pelajari
                                <span aria-hidden="true">-&gt;</span>
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section id="survey-detail" class="hidden bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-6">
            <article id="survey-detail-panel" class="rounded-xl bg-[#f8fbff] shadow-sm ring-1 ring-black/5 transition duration-300">
                <div class="grid overflow-hidden rounded-xl lg:grid-cols-[0.95fr_1.05fr]">
                    <div class="relative min-h-[340px] bg-[#dbe4ef] lg:min-h-full">
                        <img id="survey-detail-image" src="{{ asset($activeService['image']) }}" alt="{{ $activeService['title'] }}" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 rounded-xl bg-white/95 px-5 py-4 shadow-lg">
                            <p id="survey-detail-number" class="text-sm font-black uppercase tracking-[0.18em] text-[#f39a1e]">{{ $activeService['number'] }}</p>
                            <p class="mt-1 text-sm font-bold text-[#07113d]">Survey Documentation</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-8 lg:p-10">
                        <h3 id="survey-detail-title" class="text-3xl font-black leading-tight text-[#07113d] sm:text-4xl">{{ $activeService['title'] }}</h3>

                        <div class="mt-8 space-y-7">
                            <div>
                                <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Apa itu?</h4>
                                <p id="survey-detail-what" class="mt-3 leading-8 text-[#4b5565]">{{ $activeService['what'] }}</p>
                            </div>

                            <div class="grid gap-5 xl:grid-cols-2">
                                <div class="rounded-xl bg-[#fff8ec] p-5 ring-1 ring-[#f39a1e]/15">
                                    <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#a7660d]">Objectives</h4>
                                    <ul id="survey-detail-objectives" class="mt-4 space-y-3">
                                        @foreach ($activeService['objectives'] as $objective)
                                            <li class="flex gap-3 text-sm font-semibold leading-6 text-[#4b5565]">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#f39a1e]"></span>
                                                <span>{{ $objective }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="rounded-xl bg-[#edf7ff] p-5 ring-1 ring-[#0c62a2]/15">
                                    <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#0c62a2]">Benefits</h4>
                                    <ul id="survey-detail-benefits" class="mt-4 space-y-3">
                                        @foreach ($activeService['benefits'] as $benefit)
                                            <li class="flex gap-3 text-sm font-semibold leading-6 text-[#4b5565]">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0c62a2]"></span>
                                                <span>{{ $benefit }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Typical Applications</h4>
                                <div id="survey-detail-applications" class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($activeService['applications'] as $application)
                                        <span class="rounded-full bg-[#f4f7fb] px-3 py-2 text-xs font-bold text-[#4b5565] ring-1 ring-black/5">{{ $application }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Deliverables / Outputs</h4>
                                <ul id="survey-detail-deliverables" class="mt-4 grid gap-3 sm:grid-cols-2">
                                    @foreach ($activeService['deliverables'] as $deliverable)
                                        <li class="flex gap-3 text-sm font-semibold leading-6 text-[#4b5565]">
                                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#f39a1e]"></span>
                                            <span>{{ $deliverable }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <h4 class="text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">Documentation Gallery</h4>
                                <div id="survey-detail-gallery" class="mt-4 grid gap-3 sm:grid-cols-3">
                                    @foreach ($activeService['gallery'] as $galleryImage)
                                        <img src="{{ asset($galleryImage) }}" alt="{{ $activeService['title'] }} documentation {{ $loop->iteration }}" class="aspect-[4/3] w-full rounded-xl object-cover ring-1 ring-black/10">
                                    @endforeach
                                </div>
                            </div>

                            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-lg bg-[#f39a1e] px-6 py-4 text-sm font-black text-white shadow-lg transition hover:bg-[#d98212] focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/25">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <script>
        (() => {
            const services = @json($interactiveSurveyServices);
            const cards = document.querySelectorAll('[data-survey-card]');
            const detailSection = document.getElementById('survey-detail');
            const detailPanel = document.getElementById('survey-detail-panel');
            const detailImage = document.getElementById('survey-detail-image');
            const detailNumber = document.getElementById('survey-detail-number');
            const detailTitle = document.getElementById('survey-detail-title');
            const detailWhat = document.getElementById('survey-detail-what');
            const objectivesList = document.getElementById('survey-detail-objectives');
            const benefitsList = document.getElementById('survey-detail-benefits');
            const applicationsList = document.getElementById('survey-detail-applications');
            const deliverablesList = document.getElementById('survey-detail-deliverables');
            const gallery = document.getElementById('survey-detail-gallery');

            const listItem = (text, colorClass = 'bg-[#f39a1e]') => `
                <li class="flex gap-3 text-sm font-semibold leading-6 text-[#4b5565]">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full ${colorClass}"></span>
                    <span>${text}</span>
                </li>
            `;

            const renderService = (service) => {
                detailImage.src = service.image;
                detailImage.alt = service.title;
                detailNumber.textContent = service.number;
                detailTitle.textContent = service.title;
                detailWhat.textContent = service.what;
                objectivesList.innerHTML = service.objectives.map((item) => listItem(item, 'bg-[#f39a1e]')).join('');
                benefitsList.innerHTML = service.benefits.map((item) => listItem(item, 'bg-[#0c62a2]')).join('');
                applicationsList.innerHTML = service.applications.map((item) => `<span class="rounded-full bg-[#f4f7fb] px-3 py-2 text-xs font-bold text-[#4b5565] ring-1 ring-black/5">${item}</span>`).join('');
                deliverablesList.innerHTML = service.deliverables.map((item) => listItem(item, 'bg-[#f39a1e]')).join('');
                gallery.innerHTML = service.gallery.map((image, index) => `<img src="${image}" alt="${service.title} documentation ${index + 1}" class="aspect-[4/3] w-full rounded-xl object-cover ring-1 ring-black/10">`).join('');
            };

            cards.forEach((card) => {
                card.addEventListener('click', () => {
                    const service = services[Number(card.dataset.surveyCard)];

                    cards.forEach((item) => item.classList.remove('ring-[#f39a1e]', 'shadow-xl'));
                    card.classList.add('ring-[#f39a1e]', 'shadow-xl');

                    detailPanel.classList.add('opacity-0', 'translate-y-4');

                    window.setTimeout(() => {
                        renderService(service);
                        detailSection.classList.remove('hidden');
                        detailSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        detailPanel.classList.remove('opacity-0', 'translate-y-4');
                    }, 180);
                });
            });
        })();
    </script>
@endsection
