<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php
        $employeesCount = \App\Models\Employee::query()->count();
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $messagesCount = \App\Models\ContactMessage::query()->count();
        $todayAttendances = \App\Models\Attendance::query()->whereDate('attendance_date', today())->count();
        $managedServicesCount = \App\Models\ServiceOffering::query()->count();
        $constructionServicesCount = $managedServicesCount > 0 ? \App\Models\ServiceOffering::query()->where('type', 'construction')->count() : count(config('mireka.construction_services'));
        $nonConstructionServicesCount = $managedServicesCount > 0 ? \App\Models\ServiceOffering::query()->where('type', 'non_construction')->count() : count(config('mireka.non_construction_services'));
        $servicesCount = $constructionServicesCount + $nonConstructionServicesCount;
        $managedPortfolioCount = \App\Models\PortfolioProject::query()->count();
        $portfolioCount = $managedPortfolioCount > 0 ? $managedPortfolioCount : 4;
        $newsCount = \App\Models\NewsArticle::query()->count();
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
                <a href="/admin" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">Dashboard</a>
                <a href="#" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Halaman Website</a>
                <a href="/admin/layanan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Layanan</a>
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Portfolio</a>
                <a href="/admin/berita" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Berita</a>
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
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Dashboard</p>
                        <h1 class="mt-1 text-3xl font-black">Admin Mitra Reka</h1>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @include('admin.partials.top-actions', ['unreadMessagesCount' => $unreadMessagesCount])
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <a href="/admin/layanan" class="rounded border border-black/10 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                        <p class="text-sm font-semibold text-[#4b5565]">Total Layanan</p>
                        <p class="mt-3 text-4xl font-black">{{ $servicesCount }}</p>
                        <p class="mt-3 text-sm text-[#4b5565]">{{ $constructionServicesCount }} konstruksi, {{ $nonConstructionServicesCount }} non-konstruksi</p>
                    </a>
                    <a href="/admin/portfolio" class="rounded border border-black/10 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                        <p class="text-sm font-semibold text-[#4b5565]">Portfolio</p>
                        <p class="mt-3 text-4xl font-black">{{ $portfolioCount }}</p>
                        <p class="mt-3 text-sm text-[#4b5565]">Dokumentasi proyek unggulan</p>
                    </a>
                    <a href="/admin/berita" class="rounded border border-black/10 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                        <p class="text-sm font-semibold text-[#4b5565]">Berita</p>
                        <p class="mt-3 text-4xl font-black">{{ $newsCount }}</p>
                        <p class="mt-3 text-sm text-[#4b5565]">Artikel dan publikasi</p>
                    </a>
                    <a href="/admin/karyawan" class="rounded border border-black/10 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                        <p class="text-sm font-semibold text-[#4b5565]">Karyawan</p>
                        <p class="mt-3 text-4xl font-black">{{ $employeesCount }}</p>
                        <p class="mt-3 text-sm text-[#4b5565]">Data karyawan terdaftar</p>
                    </a>
                    <a href="/admin/pesan-masuk" class="rounded border border-black/10 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                        <p class="text-sm font-semibold text-[#4b5565]">Pesan Masuk</p>
                        <p class="mt-3 text-4xl font-black">{{ $messagesCount }}</p>
                        <p class="mt-3 text-sm text-[#4b5565]">{{ $unreadMessagesCount }} belum dibaca</p>
                    </a>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
                    <article class="overflow-hidden rounded border border-black/10 bg-white">
                        <div class="border-b border-black/10 p-5">
                            <h2 class="text-xl font-black">Aktivitas Terbaru</h2>
                            <p class="mt-1 text-sm text-[#4b5565]">Pesan terbaru dari formulir kontak MIRA.</p>
                        </div>
                        <div class="divide-y divide-black/10">
                            @forelse (\App\Models\ContactMessage::query()->latest()->limit(5)->get() as $message)
                                <article class="grid gap-4 p-5 md:grid-cols-[220px_1fr_auto]">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-black">{{ $message->name }}</h3>
                                            @if (! $message->read_at)
                                                <span class="rounded-full bg-[#1599d3] px-2 py-0.5 text-[10px] font-black uppercase text-[#07113d]">Baru</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 text-sm text-[#4b5565]">{{ $message->company ?: 'Tanpa perusahaan' }}</p>
                                        <p class="mt-3 text-sm font-semibold">{{ $message->email }}</p>
                                    </div>
                                    <p class="line-clamp-3 leading-7 text-[#111827]">{{ $message->message ?: 'Pengunjung memulai chat dengan MIRA.' }}</p>
                                    <div class="text-sm text-[#4b5565] md:text-right">
                                        <p class="font-bold text-[#111827]">{{ $message->created_at->format('d M Y') }}</p>
                                        <p>{{ $message->created_at->format('H:i') }}</p>
                                    </div>
                                </article>
                            @empty
                                <div class="p-8 text-center">
                                    <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0c62a2]">Belum ada pesan</p>
                                    <h2 class="mt-3 text-2xl font-black">Data dari MIRA akan muncul di sini.</h2>
                                </div>
                            @endforelse
                        </div>
                    </article>

                    <aside class="grid gap-6">
                        <article class="rounded border border-black/10 bg-white p-5">
                            <p class="text-sm font-semibold text-[#4b5565]">Absensi Hari Ini</p>
                            <p class="mt-3 text-5xl font-black">{{ $todayAttendances }}</p>
                            <p class="mt-3 text-sm text-[#4b5565]">Dari {{ $employeesCount }} karyawan terdaftar</p>
                            <a href="/admin/absensi" class="mt-5 inline-flex rounded bg-[#07113d] px-4 py-2 text-sm font-bold text-white">Buka Absensi</a>
                        </article>

                        <article class="rounded border border-black/10 bg-white p-5">
                            <h2 class="text-xl font-black">Akses Cepat</h2>
                            <div class="mt-4 grid gap-3 text-sm font-bold">
                                <a href="/admin/layanan" class="rounded border border-black/10 px-4 py-3 transition hover:bg-[#f4f7fb]">Kelola Layanan</a>
                                <a href="/admin/portfolio" class="rounded border border-black/10 px-4 py-3 transition hover:bg-[#f4f7fb]">Kelola Portfolio</a>
                                <a href="/admin/berita" class="rounded border border-black/10 px-4 py-3 transition hover:bg-[#f4f7fb]">Kelola Berita</a>
                                <a href="/admin/karyawan" class="rounded border border-black/10 px-4 py-3 transition hover:bg-[#f4f7fb]">Kelola Karyawan</a>
                                <a href="/admin/pesan-masuk" class="rounded border border-black/10 px-4 py-3 transition hover:bg-[#f4f7fb]">Buka Pesan Masuk</a>
                            </div>
                        </article>
                    </aside>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
