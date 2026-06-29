@extends('layouts.company', ['title' => 'News | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'News Center',
        'title' => 'Publikasi perusahaan, berita infrastruktur, dan hari penting nasional.',
        'subtitle' => 'Ikuti artikel PT Mitra Reka Infrastruktur, pembaruan sektor konstruksi, serta momentum nasional yang relevan untuk publik dan mitra kerja.',
        'image' => 'planning.jpg',
    ])

    <section class="bg-[#f4f7fb]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-6">
            @if (($featuredNews ?? collect())->isNotEmpty())
                <div class="mb-12 overflow-hidden rounded-lg bg-[#07113d] text-white shadow-lg" data-news-slider>
                    <div class="grid lg:grid-cols-[1.1fr_0.9fr]">
                        <div class="relative min-h-[340px]">
                            @foreach ($featuredNews as $index => $item)
                                @php($image = data_get($item, 'type') === 'company' ? $item->imageUrl() : asset(data_get($item, 'image_path')))
                                <img src="{{ $image }}" alt="{{ data_get($item, 'title') }}" class="absolute inset-0 h-full w-full object-cover transition duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}" data-news-slide-image>
                            @endforeach
                            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,17,61,0.72),rgba(7,17,61,0.18))]"></div>
                        </div>
                        <div class="relative min-h-[340px] p-7 sm:p-9">
                            @foreach ($featuredNews as $index => $item)
                                <article class="{{ $index === 0 ? 'block' : 'hidden' }}" data-news-slide-copy>
                                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#37b7ff]">{{ data_get($item, 'category') }}</p>
                                    <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">{{ data_get($item, 'title') }}</h2>
                                    <p class="mt-5 line-clamp-4 text-sm font-semibold leading-7 text-white/74">{{ data_get($item, 'excerpt') }}</p>
                                    <a href="{{ data_get($item, 'url') }}" class="mt-7 inline-flex rounded bg-white px-5 py-3 text-sm font-black text-[#07113d] transition hover:bg-[#f39a1e]">Read More</a>
                                </article>
                            @endforeach
                            <div class="absolute bottom-7 left-7 flex gap-2 sm:left-9">
                                @foreach ($featuredNews as $index => $item)
                                    <button type="button" class="h-2.5 w-9 rounded-full {{ $index === 0 ? 'bg-[#37b7ff]' : 'bg-white/30' }}" data-news-slide-dot aria-label="Open featured news {{ $index + 1 }}"></button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($currentHoliday)
                <article class="mb-8 overflow-hidden rounded-lg border border-[#dbe4ef] bg-white shadow-sm">
                    <div class="grid lg:grid-cols-[360px_1fr]">
                        <img src="{{ asset($currentHoliday->image_path) }}" alt="{{ $currentHoliday->title }}" class="h-64 w-full object-cover lg:h-full">
                        <div class="p-6 sm:p-8">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0c62a2]">National Holiday</p>
                            <h2 class="mt-3 text-3xl font-black text-[#07113d]">{{ $currentHoliday->title }}</h2>
                            <p class="mt-2 text-sm font-bold text-[#66758a]">{{ $currentHoliday->published_at->format('d M Y') }}</p>
                            <p class="mt-5 text-xl font-black leading-8 text-[#111827]">{{ $currentHoliday->greeting }}</p>
                            <p class="mt-3 max-w-3xl text-sm font-semibold leading-7 text-[#4b5565]">{{ $currentHoliday->excerpt }}</p>
                            <a href="{{ route('news.index', ['tab' => 'holidays']) }}" class="mt-6 inline-flex text-sm font-black text-[#0c62a2]">Learn More</a>
                        </div>
                    </div>
                </article>
            @endif

            <div class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0c62a2]">Latest News</p>
                    <h2 class="mt-3 text-3xl font-black text-[#07113d] sm:text-4xl">Informasi terbaru dalam satu halaman.</h2>
                </div>
                <form method="GET" class="grid gap-3 sm:grid-cols-[1fr_220px_auto] lg:min-w-[680px]">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <input name="search" value="{{ $search }}" class="rounded border border-[#d4deea] bg-white px-4 py-3 text-sm font-semibold" placeholder="Search news">
                    <select name="category" class="rounded border border-[#d4deea] bg-white px-4 py-3 text-sm font-semibold">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <button class="rounded bg-[#07113d] px-5 py-3 text-sm font-black text-white">Search</button>
                </form>
            </div>

            <div class="mb-8 flex gap-2 overflow-x-auto pb-2 text-sm font-black">
                @foreach (['all' => 'All News', 'company' => 'Company News', 'infrastructure' => 'Infrastructure News', 'holidays' => 'National Holidays'] as $tab => $label)
                    <a href="{{ route('news.index', ['tab' => $tab]) }}" class="shrink-0 rounded border px-4 py-3 transition {{ $activeTab === $tab ? 'border-[#07113d] bg-[#07113d] text-white' : 'border-[#d4deea] bg-white text-[#07113d] hover:bg-[#edf7fc]' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    @php
                        $type = data_get($article, 'type', data_get($article, 'is_auto') ? 'infrastructure' : 'company');
                        $imageUrl = $type === 'company' ? $article->imageUrl() : asset(data_get($article, 'image_path'));
                        $url = data_get($article, 'url', $type === 'company' ? route('news.show', $article) : route('news.index'));
                    @endphp
                    <article class="group overflow-hidden rounded-lg border border-[#dbe4ef] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        @if ($imageUrl)
                            <div class="aspect-[4/3] overflow-hidden">
                                <img src="{{ $imageUrl }}" alt="{{ data_get($article, 'title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-xs font-black uppercase tracking-[0.16em] text-[#0c62a2]">{{ data_get($article, 'category') }}</span>
                                <span class="text-xs font-bold text-[#66758a]">{{ optional(data_get($article, 'published_at'))->format('d M Y') }}</span>
                            </div>
                            <h3 class="mt-4 text-xl font-black leading-snug text-[#111827]">{{ data_get($article, 'title') }}</h3>
                            @if ($type === 'holiday' && data_get($article, 'greeting'))
                                <p class="mt-3 text-sm font-black leading-6 text-[#07113d]">{{ data_get($article, 'greeting') }}</p>
                            @endif
                            <p class="mt-3 line-clamp-3 text-sm font-semibold leading-6 text-[#66758a]">{{ data_get($article, 'excerpt') }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="rounded bg-[#edf7fc] px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-[#0c62a2]">{{ $type === 'company' ? 'Company' : ($type === 'holiday' ? 'Holiday' : data_get($article, 'source', 'Public Feed')) }}</span>
                                <a href="{{ $url }}" {!! $type === 'infrastructure' ? 'target="_blank" rel="noopener"' : '' !!} class="text-sm font-black text-[#0073b8]">Read More</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-black/20 bg-white p-10 text-center md:col-span-2 lg:col-span-3">
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0f3d3e]">No news found</p>
                        <h2 class="mt-3 text-2xl font-black">Try another search or category.</h2>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-news-slider]').forEach(function (slider) {
            const images = slider.querySelectorAll('[data-news-slide-image]');
            const copies = slider.querySelectorAll('[data-news-slide-copy]');
            const dots = slider.querySelectorAll('[data-news-slide-dot]');
            let index = 0;
            function show(next) {
                index = next;
                images.forEach((image, i) => image.classList.toggle('opacity-0', i !== index));
                copies.forEach((copy, i) => copy.classList.toggle('hidden', i !== index));
                dots.forEach((dot, i) => {
                    dot.classList.toggle('bg-[#37b7ff]', i === index);
                    dot.classList.toggle('bg-white/30', i !== index);
                });
            }
            dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
            setInterval(() => show((index + 1) % Math.max(dots.length, 1)), 6500);
        });
    </script>
@endsection
