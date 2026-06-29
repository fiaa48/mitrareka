<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $publishedCount = \App\Models\NewsArticle::query()->where('status', 'published')->count();
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#07113d] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="px-5 py-5">
                <a href="/admin" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-[#e6f3fb] text-sm font-black text-[#0c62a2]">MR</span>
                    <span><span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span><span class="block text-xs text-white/60">Admin Panel</span></span>
                </a>
                <a href="/" class="mt-8 inline-flex rounded border border-white/20 px-3 py-2 text-xs font-semibold text-white/80">Lihat Website</a>
            </div>
            <nav class="grid gap-1 px-3 pb-4 text-sm font-medium text-white/70 lg:px-4">
                <a href="/admin" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Projects / Portfolio</a>
                <a href="/admin/layanan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Services</a>
                <div class="rounded bg-white/10 p-2 text-white">
                    <a href="/admin/berita" class="block rounded px-2 py-2 font-black">News</a>
                    <a href="/admin/berita" class="block rounded px-2 py-2 text-xs text-white/72 hover:bg-white/10">All News</a>
                    <a href="/admin/berita/create" class="block rounded px-2 py-2 text-xs text-white/72 hover:bg-white/10">Add News</a>
                    <a href="/admin/kategori-berita" class="block rounded px-2 py-2 text-xs text-white/72 hover:bg-white/10">Categories</a>
                </div>
                <a href="/admin/pesan-masuk" class="flex items-center justify-between rounded px-3 py-3 transition hover:bg-white/10 hover:text-white"><span>Contacts</span>@if($unreadMessagesCount > 0)<span class="rounded-full bg-[#1599d3] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadMessagesCount }}</span>@endif</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Users</a>
                <form action="/admin/logout" method="POST">@csrf<button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button></form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">News Management</p>
                        <h1 class="mt-1 text-3xl font-black">Company News</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('news.index') }}" target="_blank" class="rounded border border-black/15 px-4 py-2 text-sm font-bold transition hover:bg-[#f4f7fb]">Lihat Halaman News</a>
                        <a href="/admin/berita/create" class="rounded bg-[#07113d] px-4 py-2 text-sm font-bold text-white">Tambah News</a>
                        @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-4 py-3 text-sm font-bold text-[#0c62a2]">{{ session('status') }}</div>
                @endif

                <section class="grid gap-4 md:grid-cols-3">
                    <article class="rounded border border-black/10 bg-white p-5"><p class="text-sm font-semibold text-[#4b5565]">Total Artikel</p><p class="mt-3 text-4xl font-black">{{ $articles->total() }}</p></article>
                    <article class="rounded border border-black/10 bg-white p-5"><p class="text-sm font-semibold text-[#4b5565]">Published</p><p class="mt-3 text-4xl font-black">{{ $publishedCount }}</p></article>
                    <article class="rounded border border-black/10 bg-white p-5"><p class="text-sm font-semibold text-[#4b5565]">Draft</p><p class="mt-3 text-4xl font-black">{{ \App\Models\NewsArticle::query()->where('status', 'draft')->count() }}</p></article>
                </section>

                <section class="rounded border border-black/10 bg-white p-5">
                    <form class="grid gap-3 md:grid-cols-[1fr_220px_auto]" method="GET">
                        <input name="search" value="{{ request('search') }}" class="rounded border border-black/15 px-4 py-3 text-sm" placeholder="Search title, summary, or author">
                        <select name="category" class="rounded border border-black/15 px-4 py-3 text-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <button class="rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white">Filter</button>
                    </form>
                </section>

                <section class="overflow-hidden rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">All News</h2>
                        <p class="mt-1 text-sm text-[#4b5565]">Published articles appear automatically on the public News page.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[980px] table-fixed border-collapse text-left">
                            <colgroup><col class="w-[42%]"><col class="w-[14%]"><col class="w-[16%]"><col class="w-[12%]"><col class="w-[16%]"></colgroup>
                            <thead class="bg-[#f4f7fb] text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">
                                <tr><th class="px-5 py-3">Article</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Author</th><th class="px-5 py-3">Status</th><th class="px-5 py-4 text-right">Action</th></tr>
                            </thead>
                            <tbody class="divide-y divide-black/10">
                                @forelse ($articles as $article)
                                    <tr class="align-middle transition hover:bg-[#f8fbff]">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-4">
                                                @if ($article->imageUrl())
                                                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="h-14 w-20 shrink-0 rounded border border-black/10 object-cover">
                                                @else
                                                    <div class="grid h-14 w-20 shrink-0 place-items-center rounded border border-black/10 bg-[#f6f8fb] text-[11px] font-bold text-[#4b5565]">No Image</div>
                                                @endif
                                                <div class="min-w-0">
                                                    <h3 class="text-sm font-black leading-snug">{{ $article->title }}</h3>
                                                    <p class="mt-1 line-clamp-1 text-xs leading-5 text-[#4b5565]">{{ $article->excerpt }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3 text-xs font-bold text-[#4b5565]">{{ $article->category }}<br>{{ optional($article->published_at)->format('d M Y') ?: '-' }}</td>
                                        <td class="px-5 py-3 text-xs font-bold text-[#4b5565]">{{ $article->author }}</td>
                                        <td class="px-5 py-3"><span class="rounded px-2 py-1 text-[11px] font-black uppercase tracking-[0.08em] {{ $article->status === 'published' ? 'bg-[#e6f3fb] text-[#0c62a2]' : 'bg-black/5 text-[#4b5565]' }}">{{ $article->status }}</span></td>
                                        <td class="px-5 py-3">
                                            <div class="flex justify-end gap-2">
                                                <a href="/admin/berita/{{ $article->slug }}/edit" class="rounded border border-black/15 bg-white px-3 py-2 text-xs font-bold transition hover:bg-[#f4f7fb]">Edit</a>
                                                <form action="/admin/berita/{{ $article->slug }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="rounded border border-red-200 bg-white px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-50">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-5 py-12 text-center"><p class="text-sm font-black uppercase tracking-[0.18em] text-[#0c62a2]">Belum ada berita</p><h2 class="mt-3 text-2xl font-black">Tambahkan artikel pertama.</h2></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-black/10 p-5">{{ $articles->links() }}</div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
