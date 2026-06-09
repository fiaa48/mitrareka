<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Portfolio - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eef2ef] text-[#1b1d1c] antialiased">
    @php($unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())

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
                        <h1 class="mt-1 text-3xl font-black">Edit Portfolio</h1>
                    </div>
                    @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                <a href="/admin/portfolio" class="w-fit rounded border border-black/15 px-4 py-2 text-sm font-bold">Kembali ke Portfolio</a>

                @if ($errors->any())
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        Data belum tersimpan. Cek lagi field yang wajib diisi dan format gambar.
                    </div>
                @endif

                <section class="rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">{{ $portfolioProject->title }}</h2>
                        <p class="mt-1 text-sm text-[#59615c]">Perubahan akan langsung memengaruhi halaman publik jika statusnya ditampilkan.</p>
                    </div>
                    <form action="/admin/portfolio/{{ $portfolioProject->id }}" method="POST" enctype="multipart/form-data" class="grid gap-4 p-5 lg:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Nama project</span>
                            <input name="title" value="{{ old('title', $portfolioProject->title) }}" required class="rounded border border-black/15 px-4 py-3">
                            @error('title') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Kategori bidang</span>
                            <input name="category" value="{{ old('category', $portfolioProject->category) }}" required class="rounded border border-black/15 px-4 py-3">
                            @error('category') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Klien</span>
                            <input name="client" value="{{ old('client', $portfolioProject->client) }}" class="rounded border border-black/15 px-4 py-3">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Lokasi</span>
                            <input name="location" value="{{ old('location', $portfolioProject->location) }}" class="rounded border border-black/15 px-4 py-3">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Tahun</span>
                            <input name="year" value="{{ old('year', $portfolioProject->year) }}" class="rounded border border-black/15 px-4 py-3">
                        </label>
                        <label class="grid gap-2">
                            <span class="text-sm font-bold">Urutan</span>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $portfolioProject->sort_order) }}" min="0" class="rounded border border-black/15 px-4 py-3">
                        </label>
                        <label class="grid gap-2 lg:col-span-2">
                            <span class="text-sm font-bold">Deskripsi project</span>
                            <textarea name="description" required rows="5" class="rounded border border-black/15 px-4 py-3">{{ old('description', $portfolioProject->description) }}</textarea>
                            @error('description') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <div class="grid gap-3 lg:col-span-2">
                            <span class="text-sm font-bold">Gambar project</span>
                            @if ($portfolioProject->imageUrl())
                                <img src="{{ $portfolioProject->imageUrl() }}" alt="{{ $portfolioProject->title }}" class="max-h-72 w-full rounded border border-black/10 object-cover">
                            @endif
                            <input type="file" name="image" accept="image/*" class="rounded border border-black/15 px-4 py-3">
                            <p class="text-xs font-semibold text-[#59615c]">Kosongkan jika tidak ingin mengganti gambar.</p>
                            @error('image') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex flex-wrap gap-5 lg:col-span-2">
                            <label class="flex items-center gap-2 text-sm font-bold">
                                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $portfolioProject->is_published)) class="size-4">
                                Tampilkan di website
                            </label>
                            <label class="flex items-center gap-2 text-sm font-bold">
                                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolioProject->is_featured)) class="size-4">
                                Jadikan unggulan
                            </label>
                        </div>
                        <div class="flex gap-3 lg:col-span-2">
                            <button class="rounded bg-[#132120] px-5 py-3 text-sm font-bold text-white">Simpan Perubahan</button>
                            <a href="/admin/portfolio" class="rounded border border-black/15 px-5 py-3 text-sm font-bold">Batal</a>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
