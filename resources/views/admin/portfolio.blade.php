<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eef2ef] text-[#1b1d1c] antialiased">
    @php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $publishedCount = $projects->where('is_published', true)->count();
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#132120] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-5 lg:block">
                <a href="/admin" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-[#d6eadf] text-sm font-black text-[#0f3d3e]">MR</span>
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
                        <span class="rounded-full bg-[#f39a1e] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadMessagesCount }}</span>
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
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0f3d3e]">Website</p>
                        <h1 class="mt-1 text-3xl font-black">Portfolio</h1>
                    </div>
                    @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0f3d3e]/20 bg-[#d6eadf] px-4 py-3 text-sm font-bold text-[#0f3d3e]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        Data belum tersimpan. Cek lagi field yang wajib diisi dan format gambar.
                    </div>
                @endif

                <section class="grid gap-4 md:grid-cols-3">
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Total Project</p>
                        <p class="mt-3 text-4xl font-black">{{ $projects->count() }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Tayang Publik</p>
                        <p class="mt-3 text-4xl font-black">{{ $publishedCount }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Status</p>
                        <p class="mt-3 text-4xl font-black">{{ $publishedCount > 0 ? 'Live' : 'Draft' }}</p>
                    </article>
                </section>

                <section class="rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">Tambah Pengalaman Project</h2>
                        <p class="mt-1 text-sm text-[#59615c]">Data yang dipublish akan otomatis muncul di halaman publik Portofolio.</p>
                    </div>
                    <form action="/admin/portfolio" method="POST" enctype="multipart/form-data" class="grid gap-4 p-5 lg:grid-cols-2">
                        @csrf
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Nama project</span>
                            <input name="title" value="{{ old('title') }}" required class="rounded border border-black/15 px-4 py-3" placeholder="Contoh: Penyusunan DED Drainase Kawasan">
                            @error('title') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Kategori bidang</span>
                            <input name="category" value="{{ old('category') }}" required class="rounded border border-black/15 px-4 py-3" placeholder="Contoh: Perencanaan Infrastruktur">
                            @error('category') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Klien</span>
                            <input name="client" value="{{ old('client') }}" class="rounded border border-black/15 px-4 py-3" placeholder="Nama instansi/perusahaan">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Lokasi</span>
                            <input name="location" value="{{ old('location') }}" class="rounded border border-black/15 px-4 py-3" placeholder="Kota / wilayah">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Tahun</span>
                            <input name="year" value="{{ old('year') }}" class="rounded border border-black/15 px-4 py-3" placeholder="2026">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Urutan</span>
                            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="rounded border border-black/15 px-4 py-3">
                        </label>
                        <label class="grid gap-2 lg:col-span-2">
                            <span class="text-sm font-bold">Deskripsi project</span>
                            <textarea name="description" required rows="4" class="rounded border border-black/15 px-4 py-3" placeholder="Ceritakan lingkup pekerjaan, output, atau nilai pengalaman project.">{{ old('description') }}</textarea>
                            @error('description') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="grid gap-2 lg:col-span-2">
                            <span class="text-sm font-bold">Gambar project</span>
                            <input type="file" name="image" accept="image/*" required class="rounded border border-black/15 px-4 py-3">
                            @error('image') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <div class="flex flex-wrap gap-5 lg:col-span-2">
                            <label class="flex items-center gap-2 text-sm font-bold">
                                <input type="checkbox" name="is_published" value="1" checked class="size-4">
                                Tampilkan di website
                            </label>
                            <label class="flex items-center gap-2 text-sm font-bold">
                                <input type="checkbox" name="is_featured" value="1" class="size-4">
                                Jadikan unggulan
                            </label>
                        </div>
                        <div class="lg:col-span-2">
                            <button class="rounded bg-[#132120] px-5 py-3 text-sm font-bold text-white">Tambah Project</button>
                        </div>
                    </form>
                </section>

                <section class="rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">Daftar Project</h2>
                    </div>
                    <div class="grid gap-4 p-5 md:grid-cols-2 xl:grid-cols-3">
                        @forelse ($projects as $project)
                            <article class="overflow-hidden rounded border border-black/10">
                                @if ($project->imageUrl())
                                    <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="aspect-[3/2] w-full object-cover">
                                @else
                                    <div class="grid aspect-[3/2] place-items-center bg-[#eef2ef] text-sm font-bold text-[#59615c]">Belum ada gambar</div>
                                @endif
                                <div class="grid gap-3 p-4">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="rounded bg-[#f7f4ee] px-2 py-1 text-xs font-black uppercase tracking-[0.12em] text-[#0f3d3e]">{{ $project->is_published ? 'Live' : 'Draft' }}</span>
                                        @if ($project->is_featured)
                                            <span class="rounded bg-[#f39a1e] px-2 py-1 text-xs font-black uppercase tracking-[0.12em] text-[#07113d]">Unggulan</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-[#f39a1e]">{{ $project->category }}</p>
                                        <h3 class="mt-2 text-lg font-black">{{ $project->title }}</h3>
                                    </div>
                                    <p class="text-sm leading-6 text-[#59615c]">{{ \Illuminate\Support\Str::limit($project->description, 130) }}</p>
                                    <div class="text-sm font-semibold text-[#59615c]">
                                        <p>{{ $project->client ?: 'Klien belum diisi' }}</p>
                                        <p>{{ collect([$project->location, $project->year])->filter()->join(' - ') ?: 'Lokasi/tahun belum diisi' }}</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="/admin/portfolio/{{ $project->id }}/edit" class="rounded border border-black/15 px-4 py-2 text-sm font-bold">Edit</a>
                                        <form action="/admin/portfolio/{{ $project->id }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded border border-red-200 px-4 py-2 text-sm font-bold text-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded border border-dashed border-black/20 p-8 text-center md:col-span-2 xl:col-span-3">
                                <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0f3d3e]">Belum ada project</p>
                                <h2 class="mt-3 text-2xl font-black">Tambahkan pengalaman project pertama.</h2>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
