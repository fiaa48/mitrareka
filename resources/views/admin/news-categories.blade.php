<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Categories - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php($unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#07113d] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="px-5 py-5"><a href="/admin" class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded bg-[#e6f3fb] text-sm font-black text-[#0c62a2]">MR</span><span><span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span><span class="block text-xs text-white/60">Admin Panel</span></span></a></div>
            <nav class="grid gap-1 px-3 pb-4 text-sm font-medium text-white/70 lg:px-4">
                <a href="/admin" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Projects / Portfolio</a>
                <a href="/admin/layanan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Services</a>
                <a href="/admin/berita" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">News</a>
                <a href="/admin/kategori-berita" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">Categories</a>
                <a href="/admin/pesan-masuk" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Contacts</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Users</a>
                <form action="/admin/logout" method="POST">@csrf<button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button></form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div><p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">News Management</p><h1 class="mt-1 text-3xl font-black">Categories</h1></div>
                    @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:grid-cols-[380px_1fr] lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-4 py-3 text-sm font-bold text-[#0c62a2] lg:col-span-2">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 lg:col-span-2">Kategori belum tersimpan. Pastikan nama kategori unik.</div>
                @endif

                <section class="h-fit rounded border border-black/10 bg-white p-5">
                    <h2 class="text-xl font-black">Add Category</h2>
                    <form action="/admin/kategori-berita" method="POST" class="mt-5 grid gap-4">
                        @csrf
                        <label class="grid gap-2"><span class="text-sm font-bold">Name</span><input name="name" value="{{ old('name') }}" required class="rounded border border-black/15 px-4 py-3"></label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Description</span><textarea name="description" rows="3" class="rounded border border-black/15 px-4 py-3">{{ old('description') }}</textarea></label>
                        <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="is_active" value="1" checked class="size-4"> Active</label>
                        <button class="rounded bg-[#07113d] px-5 py-3 text-sm font-bold text-white">Save Category</button>
                    </form>
                </section>

                <section class="overflow-hidden rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5"><h2 class="text-xl font-black">Category List</h2></div>
                    <div class="divide-y divide-black/10">
                        @forelse ($categories as $category)
                            <form action="/admin/kategori-berita/{{ $category->slug }}" method="POST" class="grid gap-3 p-5 xl:grid-cols-[1fr_1.4fr_auto_auto] xl:items-center">
                                @csrf @method('PUT')
                                <input name="name" value="{{ $category->name }}" required class="rounded border border-black/15 px-4 py-3 text-sm">
                                <input name="description" value="{{ $category->description }}" class="rounded border border-black/15 px-4 py-3 text-sm">
                                <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="size-4"> Active</label>
                                <div class="flex gap-2">
                                    <button class="rounded border border-black/15 px-4 py-2 text-xs font-bold">Update</button>
                                    <button form="delete-category-{{ $category->id }}" class="rounded border border-red-200 px-4 py-2 text-xs font-bold text-red-700" onclick="return confirm('Hapus kategori ini?')">Delete</button>
                                </div>
                            </form>
                            <form id="delete-category-{{ $category->id }}" action="/admin/kategori-berita/{{ $category->slug }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                        @empty
                            <div class="p-8 text-center"><p class="text-sm font-black uppercase tracking-[0.18em] text-[#0c62a2]">Belum ada kategori</p></div>
                        @endforelse
                    </div>
                    <div class="border-t border-black/10 p-5">{{ $categories->links() }}</div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
