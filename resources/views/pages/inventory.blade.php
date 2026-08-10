@extends('layouts.company', ['title' => 'Inventaris | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Inventaris',
        'title' => 'Daftar inventaris barang PT Mitra Reka Infrastruktur.',
        'subtitle' => 'Pantau kode inventaris, kategori, jumlah, kondisi, lokasi, tanggal pengadaan, status, dan keterangan barang dalam satu halaman.',
        'image' => 'planning.jpg',
    ])

    <section class="bg-[#f8faff] py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header & Filter --}}
            <div class="mb-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0c62a2]">
                        <i class="fa-regular fa-boxes mr-1.5"></i> Data Barang
                    </p>
                    <h2 class="mt-3 text-3xl font-black text-[#07113d] sm:text-4xl">Inventaris Terbaru</h2>
                    <p class="mt-1.5 text-sm font-semibold text-[#4b5565]">Total {{ $articles->total() }} barang terdaftar</p>
                </div>

                <form method="GET" class="flex flex-wrap items-end gap-3 rounded-2xl bg-white p-4 shadow-[0_4px_16px_rgba(7,17,61,0.06)] ring-1 ring-black/5 transition-all duration-300 hover:shadow-[0_8px_30px_rgba(7,17,61,0.08)] lg:min-w-[780px]">
                    <div class="min-w-[160px] flex-1">
                        <label for="inventorySearch" class="flex items-center gap-1.5 text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">
                            <i class="fa-regular fa-search text-[#1599d3]"></i> Cari
                        </label>
                        <input id="inventorySearch" name="search" value="{{ $search }}" class="mt-1 w-full rounded-xl border border-black/10 bg-[#f4f7fb] px-4 py-2.5 text-sm font-semibold text-[#07113d] transition-all duration-300 focus:border-[#1599d3] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 hover:border-[#1599d3]/30" placeholder="Nama barang...">
                    </div>

                    <div class="w-40">
                        <label for="inventoryCategory" class="flex items-center gap-1.5 text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">
                            <i class="fa-regular fa-tag text-[#1599d3]"></i> Kategori
                        </label>
                        <select id="inventoryCategory" name="category" class="mt-1 w-full rounded-xl border border-black/10 bg-[#f4f7fb] px-4 py-2.5 text-sm font-semibold text-[#07113d] transition-all duration-300 focus:border-[#1599d3] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 hover:border-[#1599d3]/30">
                            <option value="">Semua</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-40">
                        <label for="inventoryStatus" class="flex items-center gap-1.5 text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">
                            <i class="fa-regular fa-circle-check text-[#1599d3]"></i> Status
                        </label>
                        <select id="inventoryStatus" name="status" class="mt-1 w-full rounded-xl border border-black/10 bg-[#f4f7fb] px-4 py-2.5 text-sm font-semibold text-[#07113d] transition-all duration-300 focus:border-[#1599d3] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1599d3]/20 hover:border-[#1599d3]/30">
                            <option value="">Semua</option>
                            @foreach (($statuses ?? collect()) as $status)
                                <option value="{{ $status }}" @selected(($activeStatus ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#07113d] px-5 py-2.5 text-sm font-bold text-white transition-all duration-300 hover:bg-[#1599d3] hover:shadow-lg hover:-translate-y-0.5 active:scale-[0.97]">
                        <i class="fa-regular fa-magnifying-glass"></i> Cari
                    </button>

                    <a href="{{ route('inventory.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-black/10 bg-white px-5 py-2.5 text-sm font-bold text-[#4b5565] transition-all duration-300 hover:bg-[#07113d] hover:text-white hover:-translate-y-0.5 active:scale-[0.97]">
                        <i class="fa-regular fa-rotate-right"></i> Reset
                    </a>
                </form>
            </div>

            {{-- Grid Artikel --}}
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    <article class="group relative overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(7,17,61,0.06)] ring-1 ring-black/5 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(7,17,61,0.12)] hover:ring-[#1599d3]/20 transform-gpu perspective-800">

                        {{-- Gambar --}}
                        @if ($article->imageUrl())
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#dbe4ef]">
                                <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                                {{-- Overlay gradien ringan --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                            </div>
                        @else
                            <div class="aspect-[4/3] bg-gradient-to-br from-[#f4f7fb] to-[#e8edf5] flex items-center justify-center">
                                <i class="fa-regular fa-box text-5xl text-[#8a99b0]"></i>
                            </div>
                        @endif

                        {{-- Konten --}}
                        <div class="p-5 sm:p-6">
                            {{-- Header: Kode & Status --}}
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-black uppercase tracking-[0.16em] text-[#0c62a2]">
                                    <i class="fa-regular fa-hashtag mr-1"></i> {{ $article->inventory_code }}
                                </span>
                                <span class="rounded-full px-3 py-1 text-[11px] font-black uppercase tracking-[0.12em] ring-1
                                    @if($article->status === 'available' || $article->status === 'baik') bg-emerald-50 text-emerald-700 ring-emerald-200
                                    @elseif($article->status === 'maintenance' || $article->status === 'perbaikan') bg-amber-50 text-amber-700 ring-amber-200
                                    @elseif($article->status === 'damaged' || $article->status === 'rusak') bg-red-50 text-red-700 ring-red-200
                                    @else bg-gray-50 text-gray-700 ring-gray-200
                                    @endif
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $article->status)) }}
                                </span>
                            </div>

                            {{-- Nama --}}
                            <h3 class="mt-3 text-xl font-black leading-snug text-[#07113d] group-hover:text-[#1599d3] transition-colors duration-300">
                                {{ $article->name }}
                            </h3>

                            {{-- Detail Grid --}}
                            <dl class="mt-4 grid grid-cols-2 gap-2 text-sm font-semibold text-[#66758a]">
                                <div class="rounded-lg bg-[#f4f7fb] p-2.5 ring-1 ring-black/5">
                                    <dt class="text-[10px] font-black uppercase tracking-[0.12em] text-[#07113d]">
                                        <i class="fa-regular fa-tag mr-1 text-[#1599d3]"></i> Kategori
                                    </dt>
                                    <dd class="mt-0.5">{{ $article->category }}</dd>
                                </div>
                                <div class="rounded-lg bg-[#f4f7fb] p-2.5 ring-1 ring-black/5">
                                    <dt class="text-[10px] font-black uppercase tracking-[0.12em] text-[#07113d]">
                                        <i class="fa-regular fa-cubes mr-1 text-[#1599d3]"></i> Jumlah
                                    </dt>
                                    <dd class="mt-0.5">{{ $article->quantity }}</dd>
                                </div>
                                <div class="rounded-lg bg-[#f4f7fb] p-2.5 ring-1 ring-black/5">
                                    <dt class="text-[10px] font-black uppercase tracking-[0.12em] text-[#07113d]">
                                        <i class="fa-regular fa-clipboard mr-1 text-[#1599d3]"></i> Kondisi
                                    </dt>
                                    <dd class="mt-0.5">{{ $article->condition }}</dd>
                                </div>
                                <div class="rounded-lg bg-[#f4f7fb] p-2.5 ring-1 ring-black/5">
                                    <dt class="text-[10px] font-black uppercase tracking-[0.12em] text-[#07113d]">
                                        <i class="fa-solid fa-location-dot mr-1 text-[#1599d3]"></i> Lokasi
                                    </dt>
                                    <dd class="mt-0.5">{{ $article->location ?: '-' }}</dd>
                                </div>
                            </dl>

                            {{-- Keterangan --}}
                            <p class="mt-4 line-clamp-2 text-sm font-medium leading-6 text-[#66758a]">
                                {{ $article->additional_notes ?: 'Tidak ada keterangan tambahan.' }}
                            </p>

                            {{-- Tombol Detail --}}
                            <a href="{{ route('inventory.show', $article) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-black text-[#1599d3] transition-all duration-300 hover:text-[#f39a1e] hover:gap-3 group/link">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right transition-transform duration-300 group-hover/link:translate-x-1"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-black/10 bg-white p-12 text-center transition-all duration-300 hover:border-[#1599d3]/30 hover:bg-[#f4f7fb]">
                        <i class="fa-regular fa-box-open text-5xl text-[#8a99b0] block mb-4"></i>
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0f3d3e]">Inventaris tidak ditemukan</p>
                        <h2 class="mt-2 text-2xl font-black text-[#07113d]">Coba kata kunci, kategori, atau status lain.</h2>
                        <a href="{{ route('inventory.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#07113d] px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:bg-[#1599d3] hover:-translate-y-0.5">
                            <i class="fa-regular fa-rotate-right"></i> Reset Filter
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Paginasi --}}
            <div class="mt-12">
                {{ $articles->links() }}
            </div>
        </div>
    </section>

    {{-- CSS Tambahan --}}
    <style>
        /* Efek 3D perspektif */
        .perspective-800 {
            perspective: 800px;
        }
        .group {
            transform-style: preserve-3d;
        }
        .group:hover {
            transform: rotateX(0.8deg) rotateY(1.2deg);
        }

        /* Scrollbar custom (opsional) */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #1599d3;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0f7fb3;
        }

        /* Animasi fade-up saat load */
        .group {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
        }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .group:nth-child(1) { animation-delay: 0.05s; }
        .group:nth-child(2) { animation-delay: 0.10s; }
        .group:nth-child(3) { animation-delay: 0.15s; }
        .group:nth-child(4) { animation-delay: 0.20s; }
        .group:nth-child(5) { animation-delay: 0.25s; }
        .group:nth-child(6) { animation-delay: 0.30s; }
        @media (prefers-reduced-motion: reduce) {
            .group { animation: none; opacity: 1; }
            .group:hover { transform: none !important; }
        }
    </style>
@endsection
