<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit News - Mitra Reka</title>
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
                <a href="/admin/berita" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">News</a>
                <a href="/admin/kategori-berita" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Categories</a>
                <a href="/admin/pesan-masuk" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Contacts</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Users</a>
                <form action="/admin/logout" method="POST">@csrf<button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button></form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div><p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">News Management</p><h1 class="mt-1 text-3xl font-black">Edit News</h1></div>
                    @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                <a href="/admin/berita" class="w-fit rounded border border-black/15 px-4 py-2 text-sm font-bold">Kembali ke News</a>

                @if ($errors->any())
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">Data belum tersimpan. Cek lagi field wajib dan format gambar.</div>
                @endif

                <section class="rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5"><h2 class="text-xl font-black">{{ $article->title }}</h2><p class="mt-1 text-sm text-[#4b5565]">Changes to a published article appear immediately on the website.</p></div>
                    <form action="/admin/berita/{{ $article->slug }}" method="POST" enctype="multipart/form-data" class="grid gap-4 p-5 lg:grid-cols-2" data-rich-form>
                        @csrf @method('PUT')
                        <label class="grid gap-2 lg:col-span-2"><span class="text-sm font-bold">Title</span><input name="title" value="{{ old('title', $article->title) }}" required class="rounded border border-black/15 px-4 py-3">@error('title') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror</label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Slug</span><input name="slug" value="{{ old('slug', $article->slug) }}" class="rounded border border-black/15 px-4 py-3">@error('slug') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror</label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Category</span><select name="category" required class="rounded border border-black/15 px-4 py-3">@foreach ($categories as $category)<option value="{{ $category }}" @selected(old('category', $article->category) === $category)>{{ $category }}</option>@endforeach</select></label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Author</span><input name="author" value="{{ old('author', $article->author) }}" required class="rounded border border-black/15 px-4 py-3"></label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Publish Date</span><input type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="rounded border border-black/15 px-4 py-3"></label>
                        <label class="grid gap-2"><span class="text-sm font-bold">Status</span><select name="status" class="rounded border border-black/15 px-4 py-3"><option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option><option value="published" @selected(old('status', $article->status) === 'published')>Published</option></select></label>
                        <label class="grid gap-2 lg:col-span-2"><span class="text-sm font-bold">Short Description</span><textarea name="excerpt" required rows="3" class="rounded border border-black/15 px-4 py-3">{{ old('excerpt', $article->excerpt) }}</textarea>@error('excerpt') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror</label>
                        <div class="grid gap-2 lg:col-span-2">
                            <span class="text-sm font-bold">Full Content</span>
                            <div class="flex flex-wrap gap-2 rounded-t border border-b-0 border-black/15 bg-[#f4f7fb] p-2">
                                <button type="button" data-command="bold" class="rounded border border-black/10 bg-white px-3 py-1 text-xs font-black">B</button>
                                <button type="button" data-command="italic" class="rounded border border-black/10 bg-white px-3 py-1 text-xs font-black">I</button>
                                <button type="button" data-command="insertUnorderedList" class="rounded border border-black/10 bg-white px-3 py-1 text-xs font-black">List</button>
                            </div>
                            <div contenteditable="true" data-editor class="min-h-72 rounded-b border border-black/15 bg-white px-4 py-3 leading-8 outline-none">{{ old('body', $article->body) }}</div>
                            <textarea name="body" data-editor-output required class="hidden">{{ old('body', $article->body) }}</textarea>
                            @error('body') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid gap-3 lg:col-span-2">
                            <span class="text-sm font-bold">Featured Image</span>
                            @if ($article->imageUrl())<img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="max-h-64 w-full rounded border border-black/10 object-cover">@endif
                            <input type="file" name="image" accept="image/*" class="rounded border border-black/15 px-4 py-3">
                            <p class="text-xs font-semibold text-[#4b5565]">Leave empty to keep the current image.</p>
                            @error('image') <span class="text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex gap-3 lg:col-span-2"><button class="rounded bg-[#07113d] px-5 py-3 text-sm font-bold text-white">Save Changes</button><a href="/admin/berita" class="rounded border border-black/15 px-5 py-3 text-sm font-bold">Cancel</a></div>
                    </form>
                </section>
            </div>
        </main>
    </div>
    <script>
        document.querySelectorAll('[data-rich-form]').forEach(function (form) {
            const editor = form.querySelector('[data-editor]');
            const output = form.querySelector('[data-editor-output]');
            form.querySelectorAll('[data-command]').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.execCommand(button.dataset.command, false, null);
                    editor.focus();
                });
            });
            form.addEventListener('submit', function () {
                output.value = editor.innerHTML.trim();
            });
        });
    </script>
</body>
</html>
