@extends('layouts.company', ['title' => 'Layanan | PT Mitra Reka Infrastruktur'])

@section('content')
    @php
        $hasManagedServices = $constructionServices->isNotEmpty() || $nonConstructionServices->isNotEmpty();
    @endphp

    @include('partials.page-hero', [
        'eyebrow' => 'Layanan',
        'title' => 'Layanan konsultansi konstruksi dan non-konstruksi.',
        'subtitle' => 'Cakupan layanan Mitra Reka mencakup rekayasa bangunan, sumber daya air, transportasi, tata ruang, pengembangan wilayah, survey, studi, manajemen, telematika, dan jasa khusus.',
        'image' => 'building.jpg',
    ])

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-12 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Konsultansi Konstruksi</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Subklasifikasi layanan teknik dan perencanaan.</h2>
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($hasManagedServices ? $constructionServices : collect(config('mireka.construction_services')) as $index => $service)
                    <article class="service-card group grid overflow-hidden bg-[#f6f8fb] shadow-sm ring-1 ring-black/5 reveal lg:grid-cols-[0.42fr_0.58fr]" style="--delay: {{ ($index % 4) * 80 }}ms">
                        <div class="relative min-h-64 overflow-hidden bg-[#07113d]">
                            @if ($hasManagedServices && $service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                            @elseif (! $hasManagedServices)
                                <img src="{{ asset('images/mireka/' . $service['image']) }}" alt="{{ $service['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                            @endif
                            @if ($hasManagedServices ? $service->code : $service['code'])
                                <span class="absolute left-4 top-4 bg-[#f39a1e] px-3 py-2 text-xs font-black text-[#07113d]">{{ $hasManagedServices ? $service->code : $service['code'] }}</span>
                            @endif
                        </div>
                        <div class="p-7">
                            <h3 class="text-2xl font-black leading-snug text-[#07113d]">{{ $hasManagedServices ? $service->title : $service['title'] }}</h3>
                            <p class="mt-4 leading-7 text-[#4b5565]">{{ $hasManagedServices ? $service->summary : $service['summary'] }}</p>
                            <div class="mt-6 grid gap-3">
                                @foreach ($hasManagedServices ? ($service->items ?? []) : $service['items'] as $item)
                                    <p class="flex gap-3 text-sm font-semibold text-[#243047]"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-[#f39a1e]"></span>{{ $item }}</p>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#07113d] text-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-12 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f6b35a]">Konsultansi Non-Konstruksi</p>
                <h2 class="mt-4 text-3xl font-black sm:text-5xl">Dukungan survey, riset, manajemen, sistem, dan jasa khusus.</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($hasManagedServices ? $nonConstructionServices : collect(config('mireka.non_construction_services')) as $index => $service)
                    <article class="reveal border border-white/15 bg-white/[0.08] p-6" style="--delay: {{ ($index % 3) * 90 }}ms">
                        <h3 class="text-xl font-black">{{ $hasManagedServices ? $service->title : $service['title'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-white/75">{{ $hasManagedServices ? $service->summary : '' }}</p>
                        <div class="mt-5 grid gap-3">
                            @foreach ($hasManagedServices ? ($service->items ?? []) : $service['items'] as $item)
                                <p class="text-sm leading-6 text-white/75">{{ $item }}</p>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
