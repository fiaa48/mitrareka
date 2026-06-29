@extends('layouts.company', ['title' => $article->title . ' | PT Mitra Reka Infrastruktur'])

@section('content')
    <section class="relative overflow-hidden bg-[#07113d] pt-28 text-white">
        @if ($article->imageUrl())
            <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="absolute inset-0 h-full w-full object-cover opacity-24">
        @endif
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,17,61,0.98),rgba(7,17,61,0.82),rgba(7,17,61,0.48))]"></div>
        <div class="relative mx-auto max-w-5xl px-4 py-20 lg:px-6">
            <a href="{{ route('news.index') }}" class="inline-flex text-sm font-black text-white/80 transition hover:text-white">&larr; Kembali ke Berita</a>
            <p class="mt-8 inline-flex border-l-4 border-[#f39a1e] bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white">{{ $article->category }}</p>
            <h1 class="mt-6 text-4xl font-black leading-tight sm:text-5xl">{{ $article->title }}</h1>
            <p class="mt-5 text-sm font-bold text-white/70">{{ optional($article->published_at)->format('d M Y') }}</p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-[1fr_340px] lg:px-6">
            <article class="prose max-w-none">
                <p class="text-xl font-semibold leading-9 text-[#334155]">{{ $article->excerpt }}</p>
                <div class="mt-8 grid gap-6 text-base font-medium leading-8 text-[#4b5565]">
                    @if (str_contains($article->body, '<'))
                        <div class="[&_a]:font-black [&_a]:text-[#0c62a2] [&_li]:ml-5 [&_li]:list-disc [&_p]:mb-5">{!! $article->body !!}</div>
                    @else
                        @foreach (preg_split('/\r\n|\r|\n/', $article->body) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    @endif
                </div>
            </article>

            <aside class="h-fit rounded-lg border border-black/10 bg-[#f4f7fb] p-5">
                <h2 class="text-lg font-black text-[#07113d]">Artikel Terkait</h2>
                <div class="mt-5 grid gap-4">
                    @forelse ($relatedArticles as $related)
                        <a href="{{ route('news.show', $related) }}" class="block rounded bg-white p-4 shadow-sm ring-1 ring-black/5 transition hover:-translate-y-0.5 hover:shadow-md">
                            <p class="text-[11px] font-black uppercase tracking-[0.14em] text-[#0c62a2]">{{ $related->category }}</p>
                            <h3 class="mt-2 text-sm font-black leading-snug text-[#111827]">{{ $related->title }}</h3>
                        </a>
                    @empty
                        <p class="text-sm font-semibold leading-6 text-[#66758a]">Belum ada artikel terkait.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
@endsection
