@extends('layouts.company', ['title' => $portfolioProject->title.' | Portofolio Mitra Reka'])

@section('content')
@php
    $images = $portfolioProject->imageUrls();
    if (empty($images)) $images = [asset('images/mireka/project-3.png')];
    $coverImage = $portfolioProject->coverImageUrl() ?: $images[0];
    $totalImages = count($images);
@endphp

{{-- HERO SECTION — SAMA SEPERTI INVENTARIS SHOW --}}
<section class="relative overflow-hidden bg-[#07113d] pt-28 text-white">
    @if ($coverImage)
        <img src="{{ $coverImage }}" alt="{{ $portfolioProject->title }}" class="absolute inset-0 h-full w-full object-cover opacity-20">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-[#07113d]/95 via-[#07113d]/80 to-[#07113d]/40"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:py-20 lg:px-6">
        {{-- <a href="{{ route('portfolio') }}" class="group inline-flex items-center gap-2 text-sm font-black text-white/70 transition-all duration-300 hover:text-white hover:translate-x-[-4px]">
            <i class="fa-solid fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
            <span class="border-b border-transparent group-hover:border-white/30">Kembali ke Portofolio</span>
        </a> --}}
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 rounded-full bg-[#f39a1e]/10 px-4 py-1.5 text-xs font-black uppercase tracking-[0.2em] text-[#f39a1e] ring-1 ring-[#f39a1e]/20">
                <i class="fa-regular fa-folder"></i> {{ $portfolioProject->category }}
            </span>
            @if($portfolioProject->year)
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.15em] text-white/80 ring-1 ring-white/10">
                    <i class="fa-regular fa-calendar"></i> {{ $portfolioProject->year }}
                </span>
            @endif
        </div>
        <h1 class="mt-6 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">{{ $portfolioProject->title }}</h1>
        <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/60">
            @if($portfolioProject->client)
                <span><i class="fa-regular fa-user mr-1.5"></i> {{ $portfolioProject->client }}</span>
            @endif
            @if($portfolioProject->location || $portfolioProject->provinceName())
                <span><i class="fa-solid fa-location-dot mr-1.5"></i> {{ $portfolioProject->location ?: $portfolioProject->provinceName() }}</span>
            @endif
            @if($totalImages > 1)
                <span><i class="fa-regular fa-image mr-1.5"></i> {{ $totalImages }} foto dokumentasi</span>
            @endif
        </div>
    </div>
</section>

{{-- KONTEN UTAMA — TETAP SEPERTI SEBELUMNYA --}}
<section class="bg-[#f8faff] py-10 md:py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Card Utama --}}
        <article class="rounded-2xl bg-white shadow-[0_8px_30px_rgba(7,17,61,0.08)] ring-1 ring-black/5 transition-all duration-500 hover:shadow-[0_25px_60px_rgba(7,17,61,0.15)] hover:-translate-y-1.5 transform-gpu perspective-800">

            <div class="grid overflow-hidden rounded-2xl lg:grid-cols-[0.9fr_1.1fr]">

                {{-- Kolom Kiri: Gambar Utama + Galeri Mobile --}}
                <div class="bg-[#f4f7fb] lg:h-full relative">
                    <div class="relative min-h-[300px] md:min-h-[400px] lg:h-full lg:min-h-[520px] overflow-hidden bg-[#dbe4ef]">
                        <img id="portfolioMainImage"
                             src="{{ $coverImage }}"
                             alt="{{ $portfolioProject->title }}"
                             class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500 ease-out">

                        {{-- Overlay gradien --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07113d]/70 via-transparent to-transparent"></div>

                        {{-- Badge informasi --}}
                        <div class="absolute bottom-6 left-6 rounded-xl bg-white/95 backdrop-blur-sm px-5 py-4 shadow-lg ring-1 ring-black/5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-[#f39a1e]">Portofolio Project</p>
                            <p id="imageCounter" class="mt-1 text-sm font-bold text-[#07113d]">
                                @if($totalImages > 1)
                                    Dokumentasi 1 dari {{ $totalImages }}
                                @else
                                    Dokumentasi Project
                                @endif
                            </p>
                        </div>

                        {{-- Indikator jumlah gambar --}}
                        @if($totalImages > 1)
                            <div class="absolute top-4 right-4 rounded-full bg-black/40 backdrop-blur-sm px-3 py-1.5 text-xs font-bold text-white ring-1 ring-white/20">
                                <i class="fa-regular fa-image mr-1.5"></i> {{ $totalImages }} Foto
                            </div>
                        @endif
                    </div>

                    {{-- Galeri Mobile --}}
                    @if($totalImages > 1)
                        <div class="p-3 lg:hidden">
                            <p class="mb-2 text-xs font-black uppercase tracking-[0.16em] text-[#07113d]">Galeri Dokumentasi</p>
                            <div id="portfolioThumbnails" class="flex gap-2 overflow-x-auto pb-1 scrollbar-thin scrollbar-thumb-[#1599d3] scrollbar-track-transparent"></div>
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Konten --}}
                <div class="bg-white p-6 sm:p-8 lg:p-10 xl:p-12">

                    {{-- Deskripsi --}}
                    <div>
                        <h2 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">
                            <i class="fa-regular fa-file-lines text-[#1599d3]"></i> Tentang Project
                        </h2>
                        <div class="mt-3 whitespace-pre-line leading-8 text-[#4b5565]">
                            {{ $portfolioProject->description }}
                        </div>
                    </div>

                    {{-- Galeri Desktop --}}
                    @if($totalImages > 1)
                        <div class="mt-8 hidden lg:block border-t border-black/5 pt-8">
                            <h2 class="flex items-center gap-2 text-sm font-black uppercase tracking-[0.16em] text-[#07113d]">
                                <i class="fa-regular fa-images text-[#1599d3]"></i> Galeri Dokumentasi
                            </h2>
                            <div class="mt-3 rounded-xl bg-[#f4f7fb] p-2 ring-1 ring-black/5">
                                <div id="portfolioDesktopThumbnails" class="flex gap-2 overflow-x-auto pb-1 scrollbar-thin scrollbar-thumb-[#1599d3] scrollbar-track-transparent"></div>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol CTA --}}
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-[#f39a1e] px-8 py-4 text-sm font-black text-white shadow-lg transition-all duration-300 hover:bg-[#d98212] hover:shadow-2xl hover:scale-[1.03] active:scale-[0.97] focus:outline-none focus:ring-4 focus:ring-[#f39a1e]/30">
                            <i class="fa-regular fa-paper-plane mr-2.5"></i> Hubungi Kami
                        </a>
                        <a href="{{ route('portfolio') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-[#f4f7fb] px-8 py-4 text-sm font-black text-[#4b5565] transition-all duration-300 hover:bg-[#e8edf5] hover:scale-[1.02] active:scale-[0.97] ring-1 ring-black/5">
                            <i class="fa-regular fa-grid-2 mr-2.5"></i> Lihat Semua Portofolio
                        </a>
                    </div>

                </div>
            </div>
        </article>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const images = @json($images);
    const mainImage = document.getElementById('portfolioMainImage');
    const counter = document.getElementById('imageCounter');
    const title = @json($portfolioProject->title);
    const coverImage = @json($coverImage);
    const total = images.length;

    const galleries = [
        document.getElementById('portfolioThumbnails'),
        document.getElementById('portfolioDesktopThumbnails')
    ].filter(Boolean);

    let activeIndex = images.indexOf(coverImage);
    if (activeIndex === -1) activeIndex = 0;
    let activeImage = images[activeIndex];

    function renderThumbnails() {
        const markup = images.map((src, idx) => {
            if (idx === activeIndex) return '';
            return `
                <button type="button"
                        data-gallery-index="${idx}"
                        class="thumbnail-btn group relative h-14 w-20 shrink-0 overflow-hidden rounded-lg ring-2 ring-transparent transition-all duration-300 hover:ring-[#f39a1e] hover:scale-105 active:scale-95 focus:outline-none focus:ring-[#f39a1e] shadow-sm hover:shadow-md">
                    <img src="${src}"
                         alt="${title} dokumentasi ${idx + 1}"
                         class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/0 transition-colors duration-300 group-hover:bg-black/10"></div>
                </button>
            `;
        }).join('');

        galleries.forEach(gallery => {
            gallery.innerHTML = markup;
            gallery.querySelectorAll('[data-gallery-index]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const idx = Number(this.dataset.galleryIndex);
                    showImage(idx);
                });
            });
        });
    }

    function showImage(index) {
        if (index < 0 || index >= total) return;
        if (index === activeIndex) return;

        activeIndex = index;
        activeImage = images[index];

        mainImage.style.opacity = '0';
        setTimeout(() => {
            mainImage.src = activeImage;
            mainImage.alt = title + ' dokumentasi ' + (index + 1);
            mainImage.style.opacity = '1';
            if (total > 1) {
                counter.textContent = 'Dokumentasi ' + (index + 1) + ' dari ' + total;
            }
            renderThumbnails();
        }, 250);
    }

    mainImage.addEventListener('error', function() {
        const fallbackIndex = images.findIndex((src) => src !== activeImage);
        if (fallbackIndex !== -1) {
            showImage(fallbackIndex);
        }
    });

    renderThumbnails();

    if (total > 1) {
        counter.textContent = 'Dokumentasi ' + (activeIndex + 1) + ' dari ' + total;
    }
});
</script>

<style>
    .scrollbar-thin::-webkit-scrollbar {
        height: 6px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: transparent;
        border-radius: 10px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: #1599d3;
    }

    .perspective-800 {
        perspective: 800px;
    }

    #portfolioMainImage {
        transition: opacity 0.25s ease-out;
    }

    .thumbnail-btn {
        will-change: transform;
    }

    article {
        animation: fadeUp 0.6s ease forwards;
        opacity: 0;
    }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(30px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    @media (prefers-reduced-motion: reduce) {
        article { animation: none; opacity: 1; }
        .thumbnail-btn:hover { transform: none !important; }
    }

    @media (max-width: 400px) {
        .rounded-2xl { border-radius: 1rem; }
        .p-6 { padding: 1.25rem; }
    }
</style>
@endsection
