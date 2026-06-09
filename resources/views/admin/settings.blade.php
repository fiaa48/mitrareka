<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eef2ef] text-[#1b1d1c] antialiased">
    @php($unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#132120] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="px-5 py-5">
                <a href="/admin" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-[#d6eadf] text-sm font-black text-[#0f3d3e]">MR</span>
                    <span><span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span><span class="block text-xs text-white/60">Admin Panel</span></span>
                </a>
            </div>
            <nav class="grid gap-1 px-3 pb-4 text-sm font-medium text-white/70 lg:px-4">
                <a href="/admin" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Absensi Karyawan</a>
                <a href="/admin/pesan-masuk" class="flex items-center justify-between rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">
                    <span>Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="rounded-full bg-[#f39a1e] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="/admin/profil" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Profil Admin</a>
                <a href="/admin/pengaturan" class="rounded bg-white/10 px-3 py-3 text-white">Pengaturan</a>
                <form action="/admin/logout" method="POST">@csrf<button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button></form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0f3d3e]">Admin</p>
                        <h1 class="mt-1 text-3xl font-black">Pengaturan Sistem</h1>
                    </div>
                    @include('admin.partials.top-actions')
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8 xl:grid-cols-2">
                @foreach ([
                    ['title' => 'Identitas Perusahaan', 'items' => ['Nama perusahaan', 'Logo dan favicon', 'Email, telepon, alamat', 'Link sosial media']],
                    ['title' => 'Konten Website', 'items' => ['Hero section', 'Tentang kami', 'Layanan', 'Portfolio', 'Kontak']],
                    ['title' => 'Absensi', 'items' => ['Jam masuk dan pulang', 'Toleransi terlambat', 'Lokasi kerja dan radius GPS', 'Masa berlaku token QR']],
                    ['title' => 'Keamanan Admin', 'items' => ['Akun admin', 'Ganti password', 'Role dan hak akses', 'Riwayat login']],
                ] as $group)
                    <article class="rounded border border-black/10 bg-white p-6">
                        <h2 class="text-xl font-black">{{ $group['title'] }}</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach ($group['items'] as $item)
                                <div class="flex items-center justify-between rounded border border-black/10 px-4 py-3">
                                    <span class="text-sm font-semibold">{{ $item }}</span>
                                    <button class="rounded border border-black/15 px-3 py-2 text-xs font-bold">Atur</button>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </main>
    </div>
</body>
</html>
