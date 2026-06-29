<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $publishedCount = $projects->where('is_published', true)->count();
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#07113d] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-5 lg:block">
                <a href="/admin" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-[#e6f3fb] text-sm font-black text-[#0c62a2]">MR</span>
                    <span>
                        <span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span>
                        <span class="block text-xs text-white/60">Admin Panel</span>
                    </span>
                </a>
                <div class="flex gap-2 lg:mt-8 lg:grid">
                    <a href="/" class="rounded border border-white/20 px-3 py-2 text-xs font-semibold text-white/80">Lihat Website</a>
                </div>
            </div>
            <nav class="grid gap-1 px-3 pb-4 text-sm font-medium text-white/70 lg:px-4">
                <a href="/admin" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="#" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Halaman Website</a>
                <a href="/admin/layanan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Layanan</a>
                <a href="/admin/portfolio" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">Portfolio</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Absensi Karyawan</a>
                <a href="/admin/pesan-masuk" class="flex items-center justify-between rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">
                    <span>Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="rounded-full bg-[#1599d3] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="/admin/pengaturan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Pengaturan</a>
                <form action="/admin/logout" method="POST">
                    @csrf
                    <button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button>
                </form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Website</p>
                        <h1 class="mt-1 text-3xl font-black">Portfolio</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('portfolio') }}" target="_blank" class="rounded border border-black/15 px-4 py-2 text-sm font-bold transition hover:bg-[#f4f7fb]">Lihat Halaman User</a>
                        @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-4 py-3 text-sm font-bold text-[#0c62a2]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        Data belum tersimpan. Buka form tambah project dan cek lagi field yang wajib diisi.
                    </div>
                @endif

                <section class="grid gap-4 md:grid-cols-3">
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#4b5565]">Total Project</p>
                        <p class="mt-3 text-4xl font-black">{{ $projects->count() }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#4b5565]">Tayang Publik</p>
                        <p class="mt-3 text-4xl font-black">{{ $publishedCount }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#4b5565]">Status</p>
                        <p class="mt-3 text-4xl font-black">{{ $publishedCount > 0 ? 'Live' : 'Draft' }}</p>
                    </article>
                </section>

                <section class="rounded border border-black/10 bg-white">
                    <div class="flex flex-col justify-between gap-4 border-b border-black/10 p-5 md:flex-row md:items-center">
                        <div>
                            <h2 class="text-xl font-black">Daftar Project</h2>
                            <p class="mt-1 text-sm text-[#4b5565]">Data yang dipublish akan otomatis muncul di halaman publik Portofolio.</p>
                        </div>
                        <a href="/admin/portfolio/create" class="w-fit rounded bg-[#07113d] px-5 py-3 text-sm font-bold text-white">Tambah Project</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] table-fixed border-collapse text-left">
                            <colgroup>
                                <col class="w-[48%]">
                                <col class="w-[24%]">
                                <col class="w-[15%]">
                                <col class="w-[13%]">
                            </colgroup>
                            <thead class="bg-[#f4f7fb] text-xs font-black uppercase tracking-[0.12em] text-[#4b5565]">
                                <tr>
                                    <th class="px-5 py-3">Project</th>
                                    <th class="px-5 py-3">Detail</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10">
                                @forelse ($projects as $project)
                                    <tr class="align-middle transition hover:bg-[#f8fbff]">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-4">
                                                @if ($project->imageUrl())
                                                    <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="h-14 w-20 shrink-0 rounded border border-black/10 object-cover">
                                                @else
                                                    <div class="grid h-14 w-20 shrink-0 place-items-center rounded border border-black/10 bg-[#f6f8fb] text-[11px] font-bold text-[#4b5565]">No Image</div>
                                                @endif
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h3 class="text-sm font-black leading-snug">{{ $project->title }}</h3>
                                                        <span class="rounded bg-[#eaf6ff] px-2 py-1 text-[10px] font-black uppercase tracking-[0.1em] text-[#0c62a2]">{{ $project->category }}</span>
                                                    </div>
                                                    <p class="mt-1 line-clamp-1 text-xs leading-5 text-[#4b5565]">{{ $project->description }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="grid gap-1 text-xs font-semibold leading-5 text-[#4b5565]">
                                                <p class="font-bold text-[#111827]">{{ $project->client ?: 'Klien belum diisi' }}</p>
                                                <p>{{ collect([$project->location, $project->year])->filter()->join(' - ') ?: 'Lokasi/tahun belum diisi' }}</p>
                                                <p>Urutan: <span class="font-black text-[#111827]">{{ $project->sort_order }}</span></p>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex flex-wrap gap-1.5">
                                                <span class="rounded bg-[#e6f3fb] px-2 py-1 text-[11px] font-black uppercase tracking-[0.08em] text-[#0c62a2]">{{ $project->is_published ? 'Live' : 'Draft' }}</span>
                                                @if ($project->is_featured)
                                                    <span class="rounded bg-[#1599d3] px-2 py-1 text-[11px] font-black uppercase tracking-[0.08em] text-[#07113d]">Unggulan</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex justify-end gap-2">
                                                <a href="/admin/portfolio/{{ $project->id }}/edit" class="rounded border border-black/15 bg-white px-3 py-2 text-xs font-bold transition hover:bg-[#f4f7fb]">Edit</a>
                                                <form action="/admin/portfolio/{{ $project->id }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded border border-red-200 bg-white px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-50">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-12 text-center">
                                            <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0c62a2]">Belum ada project</p>
                                            <h2 class="mt-3 text-2xl font-black">Tambahkan pengalaman project pertama.</h2>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
