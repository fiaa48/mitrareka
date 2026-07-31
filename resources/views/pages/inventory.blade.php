@extends('layouts.company', ['title' => 'Inventaris | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Inventaris',
        'title' => 'Daftar inventaris barang PT Mitra Reka Infrastruktur.',
        'subtitle' => 'Pantau kode inventaris, kategori, jumlah, kondisi, lokasi, tanggal pengadaan, status, dan keterangan barang dalam satu halaman.',
        'image' => 'planning.jpg',
    ])

    <section class="bg-[#f4f7fb]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-6">
            <div class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0c62a2]">Data Barang</p>
                    <h2 class="mt-3 text-3xl font-black text-[#07113d] sm:text-4xl">Inventaris terbaru.</h2>
                </div>
                <form method="GET" class="flex flex-wrap items-end gap-4 rounded-xl bg-[#f6f8fb] p-4 shadow-sm ring-1 ring-black/5 lg:min-w-[760px]">
                    <div class="min-w-[180px] flex-1">
                        <label for="inventorySearch" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Cari Inventaris</label>
                        <input id="inventorySearch" name="search" value="{{ $search }}" class="mt-1 w-full rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-semibold focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20" placeholder="Kode, nama, lokasi...">
                    </div>
                    <div class="w-44">
                        <label for="inventoryCategory" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Kategori</label>
                        <select id="inventoryCategory" name="category" class="mt-1 w-full rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-semibold focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                            <option value="">Semua</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-44">
                        <label for="inventoryStatus" class="block text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">Status</label>
                        <select id="inventoryStatus" name="status" class="mt-1 w-full rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-semibold focus:border-[#f39a1e] focus:outline-none focus:ring-2 focus:ring-[#f39a1e]/20">
                            <option value="">Semua</option>
                            @foreach (($statuses ?? collect()) as $status)
                                <option value="{{ $status }}" @selected(($activeStatus ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="rounded-lg bg-[#07113d] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#f39a1e]">Cari</button>
                    <a href="{{ route('inventory.index') }}" class="rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-bold text-[#4b5565] transition hover:bg-[#07113d] hover:text-white">Atur Ulang</a>
                </form>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    <article class="group overflow-hidden rounded-lg border border-[#dbe4ef] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        @if ($article->imageUrl())
                            <div class="aspect-[4/3] overflow-hidden">
                                <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-xs font-black uppercase tracking-[0.16em] text-[#0c62a2]">{{ $article->inventory_code }}</span>
                                <span class="rounded bg-[#edf7fc] px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-[#0c62a2]">{{ str_replace('_', ' ', $article->status) }}</span>
                            </div>
                            <h3 class="mt-4 text-xl font-black leading-snug text-[#111827]">{{ $article->name }}</h3>
                            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm font-semibold text-[#66758a]">
                                <div><dt class="text-[11px] font-black uppercase tracking-[0.12em] text-[#07113d]">Kategori</dt><dd class="mt-1">{{ $article->category }}</dd></div>
                                <div><dt class="text-[11px] font-black uppercase tracking-[0.12em] text-[#07113d]">Jumlah</dt><dd class="mt-1">{{ $article->quantity }}</dd></div>
                                <div><dt class="text-[11px] font-black uppercase tracking-[0.12em] text-[#07113d]">Kondisi</dt><dd class="mt-1">{{ $article->condition }}</dd></div>
                                <div><dt class="text-[11px] font-black uppercase tracking-[0.12em] text-[#07113d]">Lokasi</dt><dd class="mt-1">{{ $article->location ?: '-' }}</dd></div>
                            </dl>
                            <p class="mt-4 line-clamp-3 text-sm font-semibold leading-6 text-[#66758a]">{{ $article->additional_notes ?: 'Tidak ada keterangan tambahan.' }}</p>
                            <a href="{{ route('inventory.show', $article) }}" class="mt-5 inline-flex text-sm font-black text-[#0073b8]">Lihat Detail</a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-black/20 bg-white p-10 text-center md:col-span-2 lg:col-span-3">
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0f3d3e]">Inventaris tidak ditemukan</p>
                        <h2 class="mt-3 text-2xl font-black">Coba kata kunci, kategori, atau status lain.</h2>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">{{ $articles->links() }}</div>
        </div>
    </section>
@endsection
