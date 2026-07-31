@extends('layouts.company', ['title' => $article->name . ' | PT Mitra Reka Infrastruktur'])

@section('content')
    <section class="relative overflow-hidden bg-[#07113d] pt-28 text-white">
        @if ($article->imageUrl())
            <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="absolute inset-0 h-full w-full object-cover opacity-24">
        @endif
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,17,61,0.98),rgba(7,17,61,0.82),rgba(7,17,61,0.48))]"></div>
        <div class="relative mx-auto max-w-5xl px-4 py-20 lg:px-6">
            <a href="{{ route('inventory.index') }}" class="inline-flex text-sm font-black text-white/80 transition hover:text-white">&larr; Kembali ke Inventaris</a>
            <p class="mt-8 inline-flex border-l-4 border-[#f39a1e] bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white">{{ $article->inventory_code }}</p>
            <h1 class="mt-6 text-4xl font-black leading-tight sm:text-5xl">{{ $article->name }}</h1>
            <p class="mt-5 text-sm font-bold text-white/70">{{ $article->category }}</p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-[1fr_340px] lg:px-6">
            <article>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'Kategori' => $article->category,
                        'Jumlah' => $article->quantity,
                        'Kondisi' => $article->condition,
                        'Lokasi' => $article->location ?: '-',
                        'Tanggal Pengadaan' => optional($article->procurement_date)->format('d M Y') ?: '-',
                        'Status' => ucfirst(str_replace('_', ' ', $article->status)),
                    ] as $label => $value)
                        <div class="rounded border border-black/10 bg-[#f4f7fb] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.14em] text-[#0c62a2]">{{ $label }}</p>
                            <p class="mt-2 text-lg font-black text-[#07113d]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8 rounded border border-black/10 bg-white p-6">
                    <h2 class="text-xl font-black text-[#07113d]">Keterangan Tambahan</h2>
                    <p class="mt-4 text-base font-medium leading-8 text-[#4b5565]">{{ $article->additional_notes ?: 'Tidak ada keterangan tambahan.' }}</p>
                </div>
                @if ($article->imageUrls())
                    <div class="mt-8">
                        <h2 class="text-xl font-black text-[#07113d]">Foto Inventaris</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($article->imageUrls() as $imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $article->name }} foto {{ $loop->iteration }}" class="aspect-[4/3] w-full rounded-lg object-cover ring-1 ring-black/10">
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="h-fit rounded-lg border border-black/10 bg-[#f4f7fb] p-5">
                <h2 class="text-lg font-black text-[#07113d]">Inventaris Terkait</h2>
                <div class="mt-5 grid gap-4">
                    @forelse ($relatedArticles as $related)
                        <a href="{{ route('inventory.show', $related) }}" class="block rounded bg-white p-4 shadow-sm ring-1 ring-black/5 transition hover:-translate-y-0.5 hover:shadow-md">
                            <p class="text-[11px] font-black uppercase tracking-[0.14em] text-[#0c62a2]">{{ $related->inventory_code }}</p>
                            <h3 class="mt-2 text-sm font-black leading-snug text-[#111827]">{{ $related->name }}</h3>
                        </a>
                    @empty
                        <p class="text-sm font-semibold leading-6 text-[#66758a]">Belum ada inventaris terkait.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
@endsection
