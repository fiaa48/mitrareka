<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Masuk - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eef2ef] text-[#1b1d1c] antialiased">
    @php($unreadSidebarCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())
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
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Portfolio</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Absensi Karyawan</a>
                <a href="/admin/pesan-masuk" class="flex items-center justify-between rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">
                    <span>Pesan Masuk</span>
                    @if ($unreadSidebarCount > 0)
                        <span class="rounded-full bg-[#f39a1e] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadSidebarCount }}</span>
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
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0f3d3e]">Inbox</p>
                        <h1 class="mt-1 text-3xl font-black">Pesan Masuk</h1>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/kontak" class="w-fit rounded border border-black/15 px-4 py-2 text-sm font-bold">Lihat Halaman Kontak</a>
                        @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                <section class="grid gap-4 md:grid-cols-3">
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Total Pesan</p>
                        <p class="mt-3 text-4xl font-black">{{ $messages->count() }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Belum Dibaca</p>
                        <p class="mt-3 text-4xl font-black">{{ $unreadMessagesCount }}</p>
                    </article>
                    <article class="rounded border border-black/10 bg-white p-5">
                        <p class="text-sm font-semibold text-[#59615c]">Sumber</p>
                        <p class="mt-3 text-4xl font-black">MIRA</p>
                    </article>
                </section>

                <section class="overflow-hidden rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">Data dari MIRA</h2>
                        <p class="mt-1 text-sm text-[#59615c]">Pesan baru otomatis ditandai dibaca setelah halaman ini dibuka.</p>
                    </div>
                    <div class="divide-y divide-black/10">
                        @forelse ($messages as $message)
                            <article class="grid gap-4 p-5 lg:grid-cols-[260px_1fr_auto]">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-black">{{ $message->name }}</h3>
                                        @if (! $message->read_at)
                                            <span class="rounded-full bg-[#f39a1e] px-2 py-0.5 text-[10px] font-black uppercase text-[#07113d]">Baru</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm text-[#59615c]">{{ $message->company ?: 'Tanpa perusahaan' }}</p>
                                    <p class="mt-3 text-sm font-semibold">{{ $message->email }}</p>
                                    <p class="mt-1 text-sm font-semibold">{{ $message->phone }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-[#59615c]">Pesan terakhir</p>
                                    <p class="mt-2 whitespace-pre-line leading-7 text-[#1b1d1c]">{{ $message->message ?: 'Pengunjung baru mengisi data kontak.' }}</p>
                                </div>
                                <div class="text-sm text-[#59615c] lg:text-right">
                                    <p class="font-bold text-[#1b1d1c]">{{ $message->created_at->format('d M Y') }}</p>
                                    <p>{{ $message->updated_at->format('H:i') }}</p>
                                    <p class="mt-3 rounded bg-[#f7f4ee] px-3 py-1 text-xs font-bold uppercase tracking-[0.12em]">{{ $message->source }}</p>
                                </div>
                            </article>
                        @empty
                            <div class="p-8 text-center">
                                <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0f3d3e]">Belum ada pesan</p>
                                <h2 class="mt-3 text-2xl font-black">Data dari MIRA akan muncul di sini.</h2>
                                <p class="mx-auto mt-3 max-w-2xl leading-7 text-[#59615c]">Saat pengunjung mengisi nama, email, perusahaan, dan telepon di chat MIRA, admin akan mendapat notifikasi Pesan Masuk.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
