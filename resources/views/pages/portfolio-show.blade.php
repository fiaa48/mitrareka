@extends('layouts.company', ['title' => $portfolioProject->title.' | Portofolio Mitra Reka'])

@section('content')
@php
    $images = $portfolioProject->imageUrls();
    if (empty($images)) $images = [asset('images/mireka/project-3.png')];
    $coverImage = $portfolioProject->coverImageUrl() ?: $images[0];
@endphp

<section class="bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 lg:px-6 lg:py-16">
        <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 text-sm font-black text-[#0c62a2] transition hover:text-[#07113d]">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Portofolio
        </a>

        <article class="mt-6 rounded-xl bg-[#f8fbff] shadow-sm ring-1 ring-black/5">
            <div class="grid overflow-hidden rounded-xl lg:grid-cols-[0.95fr_1.05fr]">
                <div class="self-start bg-[#f4f7fb]">
                    <div class="relative min-h-[280px] overflow-hidden bg-[#dbe4ef] lg:min-h-[400px] lg:max-h-[460px]">
                        <img id="portfolioMainImage" src="{{ $coverImage }}" alt="{{ $portfolioProject->title }}" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 rounded-xl bg-white/95 px-5 py-4 shadow-lg">
                            <p class="text-sm font-black uppercase tracking-[.18em] text-[#f39a1e]">Portofolio Proyek</p>
                            <p id="imageCounter" class="mt-1 text-sm font-bold text-[#07113d]">Dokumentasi Proyek</p>
                        </div>
                    </div>

                    @if (count($images) > 1)
                        <div class="p-3 lg:hidden">
                            <p class="mb-2 text-xs font-black uppercase tracking-[.16em] text-[#07113d]">Galeri Dokumentasi</p>
                            <div id="portfolioThumbnails" class="flex gap-2 overflow-x-auto pb-1"></div>
                        </div>
                    @endif
                </div>

                <div class="bg-white p-6 sm:p-8 lg:p-10">
                    <p class="text-sm font-black uppercase tracking-[.18em] text-[#f39a1e]">{{ $portfolioProject->category }}</p>
                    <h1 class="mt-3 text-3xl font-black leading-tight text-[#07113d] sm:text-4xl">{{ $portfolioProject->title }}</h1>

                    <dl class="mt-8 grid gap-5 sm:grid-cols-2">
                        <div class="rounded-xl bg-[#f4f7fb] p-4 ring-1 ring-black/5"><dt class="text-xs font-black uppercase tracking-[.12em] text-[#8a94a6]">Klien</dt><dd class="mt-2 font-bold text-[#07113d]">{{ $portfolioProject->client ?: '-' }}</dd></div>
                        <div class="rounded-xl bg-[#f4f7fb] p-4 ring-1 ring-black/5"><dt class="text-xs font-black uppercase tracking-[.12em] text-[#8a94a6]">Tahun</dt><dd class="mt-2 font-bold text-[#07113d]">{{ $portfolioProject->year ?: '-' }}</dd></div>
                        <div class="rounded-xl bg-[#f4f7fb] p-4 ring-1 ring-black/5 sm:col-span-2"><dt class="text-xs font-black uppercase tracking-[.12em] text-[#8a94a6]">Lokasi</dt><dd class="mt-2 font-bold text-[#07113d]">{{ $portfolioProject->location ?: $portfolioProject->provinceName() ?: '-' }}</dd></div>
                    </dl>

                    <div class="mt-7">
                        <h2 class="text-sm font-black uppercase tracking-[.16em] text-[#07113d]">Tentang Proyek</h2>
                        <p class="mt-3 whitespace-pre-line leading-8 text-[#4b5565]">{{ $portfolioProject->description }}</p>
                    </div>

                    @if (count($images) > 1)
                        <div class="mt-7 hidden lg:block">
                            <h2 class="text-sm font-black uppercase tracking-[.16em] text-[#07113d]">Galeri Dokumentasi</h2>
                            <div class="mt-3 rounded-xl bg-[#f4f7fb] p-2 ring-1 ring-black/5">
                                <div id="portfolioDesktopThumbnails" class="flex gap-2 overflow-x-auto pb-1"></div>
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center rounded-lg bg-[#f39a1e] px-6 py-4 text-sm font-black text-white shadow-lg transition hover:bg-[#d98212] focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/25">Hubungi Kami</a>
                </div>
            </div>
        </article>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const images = @json($images);
    const main = document.getElementById('portfolioMainImage');
    const counter = document.getElementById('imageCounter');
    const title = @json($portfolioProject->title);
    const coverImage = @json($coverImage);
    const galleries = [document.getElementById('portfolioThumbnails'), document.getElementById('portfolioDesktopThumbnails')].filter(Boolean);
    let activeImage = coverImage;

    const renderThumbnails = () => {
        const markup = images.map((source, index) => source === activeImage ? '' : `<button type="button" data-gallery-index="${index}" class="h-14 w-20 shrink-0 overflow-hidden rounded-lg ring-2 ring-transparent transition hover:ring-[#f39a1e] focus:outline-none focus:ring-[#f39a1e]" aria-label="Tampilkan foto ${index + 1}"><img src="${source}" alt="${title} dokumentasi ${index + 1}" class="h-full w-full object-cover"></button>`).join('');
        galleries.forEach((gallery) => { gallery.innerHTML = markup; gallery.querySelectorAll('[data-gallery-index]').forEach((button) => button.onclick = () => showImage(Number(button.dataset.galleryIndex))); });
    };
    const showImage = (index) => {
        activeImage = images[index];
        main.src = activeImage;
        main.alt = title + ' dokumentasi ' + (index + 1);
        counter.textContent = 'Dokumentasi ' + (index + 1) + ' dari ' + images.length;
        renderThumbnails();
    };
    main.addEventListener('error', () => {
        const fallback = images.find((source) => source !== activeImage);
        if (fallback) { activeImage = fallback; main.src = fallback; renderThumbnails(); }
    });
    renderThumbnails();
});
</script>
@endsection
