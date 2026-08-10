@extends('layouts.company', ['title' => $article->name . ' | PT Mitra Reka Infrastruktur'])

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-[#07113d] pt-28 text-white">
        @if ($article->imageUrl())
            <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="absolute inset-0 h-full w-full object-cover opacity-20">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#07113d]/95 via-[#07113d]/80 to-[#07113d]/40"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:py-20 lg:px-6">
            <a href="{{ route('inventory.index') }}" class="group inline-flex items-center gap-2 text-sm font-black text-white/70 transition-all duration-300 hover:text-white hover:translate-x-[-4px]">
                <i class="fa-solid fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
                <span class="border-b border-transparent group-hover:border-white/30">Kembali ke Inventaris</span>
            </a>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#f39a1e]/10 px-4 py-1.5 text-xs font-black uppercase tracking-[0.2em] text-[#f39a1e] ring-1 ring-[#f39a1e]/20">
                    <i class="fa-regular fa-hashtag"></i> {{ $article->inventory_code }}
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.15em] text-white/80 ring-1 ring-white/10">
                    <i class="fa-regular fa-folder"></i> {{ $article->category }}
                </span>
            </div>
            <h1 class="mt-6 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">{{ $article->name }}</h1>
            <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/60">
                <span><i class="fa-regular fa-calendar mr-1.5"></i> {{ optional($article->procurement_date)->format('d M Y') ?: 'Tanggal tidak tersedia' }}</span>
                <span><i class="fa-regular fa-circle-check mr-1.5"></i> Status: <span class="font-bold text-white/80">{{ ucfirst(str_replace('_', ' ', $article->status)) }}</span></span>
            </div>
        </div>
    </section>

    <!-- Konten Utama -->
    <section class="bg-[#f8faff] py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[1fr_320px] xl:grid-cols-[1fr_360px]">

                <!-- Kolom Kiri: Detail -->
                <div class="space-y-8">

                    <!-- Grid Info -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @php
                            $infoItems = [
                                ['icon' => 'fa-regular fa-tag', 'label' => 'Kategori', 'value' => $article->category],
                                ['icon' => 'fa-regular fa-cubes', 'label' => 'Jumlah', 'value' => $article->quantity],
                                ['icon' => 'fa-regular fa-clipboard', 'label' => 'Kondisi', 'value' => $article->condition],
                                ['icon' => 'fa-solid fa-location-dot', 'label' => 'Lokasi', 'value' => $article->location ?: '-'],
                                ['icon' => 'fa-regular fa-calendar-plus', 'label' => 'Tanggal Pengadaan', 'value' => optional($article->procurement_date)->format('d M Y') ?: '-'],
                                ['icon' => 'fa-regular fa-circle-check', 'label' => 'Status', 'value' => ucfirst(str_replace('_', ' ', $article->status))],
                            ];
                        @endphp
                        @foreach ($infoItems as $item)
                            <div class="group rounded-2xl bg-white p-5 shadow-[0_2px_12px_rgba(7,17,61,0.04)] ring-1 ring-black/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_32px_rgba(7,17,61,0.08)] hover:ring-[#1599d3]/20">
                                <p class="flex items-center gap-1.5 text-xs font-black uppercase tracking-[0.14em] text-[#0c62a2]">
                                    <i class="{{ $item['icon'] }} text-[#1599d3]"></i> {{ $item['label'] }}
                                </p>
                                <p class="mt-2 text-lg font-bold text-[#07113d]">{{ $item['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Keterangan Tambahan -->
                    <div class="rounded-2xl bg-white p-6 shadow-[0_2px_12px_rgba(7,17,61,0.04)] ring-1 ring-black/5 transition-all duration-300 hover:shadow-[0_12px_32px_rgba(7,17,61,0.08)]">
                        <h2 class="flex items-center gap-2 text-xl font-black text-[#07113d]">
                            <i class="fa-regular fa-pen-to-square text-[#1599d3]"></i> Keterangan Tambahan
                        </h2>
                        <div class="mt-4 text-base font-medium leading-8 text-[#4b5565]">
                            {{ $article->additional_notes ?: 'Tidak ada keterangan tambahan.' }}
                        </div>
                    </div>

                    <!-- Galeri Foto -->
                    @if ($article->imageUrls())
                        <div class="rounded-2xl bg-white p-6 shadow-[0_2px_12px_rgba(7,17,61,0.04)] ring-1 ring-black/5 transition-all duration-300 hover:shadow-[0_12px_32px_rgba(7,17,61,0.08)]">
                            <h2 class="flex items-center gap-2 text-xl font-black text-[#07113d]">
                                <i class="fa-regular fa-images text-[#1599d3]"></i> Foto Inventaris
                            </h2>
                            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3">
                                @foreach ($article->imageUrls() as $imageUrl)
                                    <div class="group relative overflow-hidden rounded-xl ring-1 ring-black/5 transition-all duration-300 hover:ring-[#1599d3]/30 hover:shadow-lg hover:-translate-y-1">
                                        <img src="{{ $imageUrl }}" alt="{{ $article->name }} foto {{ $loop->iteration }}" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Kolom Kanan: Sidebar -->
                <aside class="space-y-6">
                    <div class="sticky top-8 rounded-2xl bg-white p-6 shadow-[0_2px_12px_rgba(7,17,61,0.04)] ring-1 ring-black/5 transition-all duration-300 hover:shadow-[0_12px_32px_rgba(7,17,61,0.08)]">
                        <h2 class="flex items-center gap-2 text-lg font-black text-[#07113d]">
                            <i class="fa-regular fa-link text-[#1599d3]"></i> Inventaris Terkait
                        </h2>
                        <div class="mt-5 space-y-3">
                            @forelse ($relatedArticles as $related)
                                <a href="{{ route('inventory.show', $related) }}" class="group block rounded-xl bg-[#f4f7fb] p-4 transition-all duration-300 hover:bg-white hover:shadow-md hover:-translate-y-0.5 ring-1 ring-black/5">
                                    <p class="text-[11px] font-black uppercase tracking-[0.14em] text-[#0c62a2]">
                                        <i class="fa-regular fa-hashtag mr-1"></i> {{ $related->inventory_code }}
                                    </p>
                                    <h3 class="mt-1.5 text-sm font-bold leading-snug text-[#07113d] transition-colors duration-300 group-hover:text-[#1599d3]">
                                        {{ $related->name }}
                                    </h3>
                                    <p class="mt-1 text-xs text-[#66758a]">{{ $related->category }}</p>
                                </a>
                            @empty
                                <div class="rounded-xl bg-[#f4f7fb] p-5 text-center text-sm font-semibold text-[#66758a]">
                                    <i class="fa-regular fa-inbox text-2xl block mb-2 text-[#8a99b0]"></i>
                                    Belum ada inventaris terkait.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- CTA Mini -->
                    <div class="rounded-2xl bg-gradient-to-br from-[#07113d] to-[#0f1f4a] p-6 text-white ring-1 ring-white/10 transition-all duration-300 hover:shadow-xl">
                        <h3 class="text-lg font-black">Butuh informasi lebih lanjut?</h3>
                        <p class="mt-2 text-sm text-white/70">Hubungi tim kami untuk konsultasi lebih detail tentang inventaris ini.</p>
                        <a href="{{ route('contact') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#f39a1e] px-4 py-3 text-sm font-black text-white transition-all duration-300 hover:bg-[#d98212] hover:scale-[1.02] active:scale-[0.98]">
                            <i class="fa-regular fa-paper-plane mr-2"></i> Hubungi Kami
                        </a>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <style>
        /* Efek 3D perspektif ringan */
        .group {
            transform: perspective(800px) rotateX(0) rotateY(0);
            will-change: transform;
        }
        .group:hover {
            transform: perspective(800px) rotateX(0.8deg) rotateY(1.2deg) translateY(-2px);
        }

        /* Responsive fine-tuning */
        @media (max-width: 640px) {
            .grid-cols-2 {
                grid-template-columns: 1fr;
            }
            .sm\:grid-cols-2 {
                grid-template-columns: 1fr;
            }
            .sm\:grid-cols-3 {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endsection
