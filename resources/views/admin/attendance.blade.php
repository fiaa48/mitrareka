<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Absensi - Mitra Reka</title>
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
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Portfolio</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">Absensi Karyawan</a>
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
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0f3d3e]">Absensi</p>
                        <h1 class="mt-1 text-3xl font-black">Monitoring Absensi Karyawan</h1>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/absensi" class="rounded border border-black/15 px-4 py-2 text-sm font-bold">Halaman Karyawan</a>
                        <button class="rounded bg-[#0f3d3e] px-4 py-2 text-sm font-bold text-white">Export Rekap</button>
                        @include('admin.partials.top-actions')
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0f3d3e]/20 bg-[#d6eadf] px-5 py-3 text-sm font-semibold text-[#0f3d3e]">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="grid gap-4 md:grid-cols-4">
                    @foreach ([
                        ['label' => 'Hadir', 'value' => $stats['present']],
                        ['label' => 'Terlambat', 'value' => $stats['late']],
                        ['label' => 'Sudah Pulang', 'value' => $stats['checked_out']],
                        ['label' => 'Belum Absen', 'value' => $stats['missing']],
                    ] as $stat)
                        <article class="rounded border border-black/10 bg-white p-5">
                            <p class="text-sm font-semibold text-[#59615c]">{{ $stat['label'] }}</p>
                            <p class="mt-3 text-4xl font-black">{{ $stat['value'] }}</p>
                        </article>
                    @endforeach
                </section>

                <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
                    <div class="overflow-hidden rounded border border-black/10 bg-white">
                        <div class="flex flex-col justify-between gap-4 border-b border-black/10 p-5 md:flex-row md:items-center">
                            <div>
                                <h2 class="text-xl font-black">Absensi Hari Ini</h2>
                                <p class="mt-1 text-sm text-[#59615c]">{{ now()->format('d M Y') }} - {{ $attendances->count() }} dari {{ $employeesCount }} karyawan sudah absen.</p>
                            </div>
                            <input type="date" class="w-fit rounded border border-black/15 px-3 py-2 text-sm" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-sm">
                                <thead class="bg-[#f7f4ee] text-xs uppercase tracking-[0.14em] text-[#59615c]">
                                    <tr>
                                        <th class="px-5 py-4">Karyawan</th>
                                        <th class="px-5 py-4">Lokasi</th>
                                        <th class="px-5 py-4">Masuk</th>
                                        <th class="px-5 py-4">Pulang</th>
                                        <th class="px-5 py-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-black/10">
                                    @forelse ($attendances as $row)
                                        <tr>
                                            <td class="px-5 py-4">
                                                <strong class="block">{{ $row->employee->name }}</strong>
                                                <span class="text-xs text-[#59615c]">{{ $row->employee->employee_code }} - {{ $row->employee->position }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-[#59615c]">{{ $row->workLocation->name }}</td>
                                            <td class="px-5 py-4">{{ optional($row->check_in_at)->format('H:i') ?? '-' }}</td>
                                            <td class="px-5 py-4">{{ optional($row->check_out_at)->format('H:i') ?? '-' }}</td>
                                            <td class="px-5 py-4">
                                                <span class="rounded bg-[#d6eadf] px-3 py-1 text-xs font-bold text-[#0f3d3e]">
                                                    {{ $row->status === 'late' ? 'Terlambat' : 'Hadir' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="px-5 py-8 text-center text-[#59615c]" colspan="5">Belum ada absensi hari ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid gap-6">
                        @foreach ($locations as $location)
                            @php($activeToken = $location->qrTokens->first())
                            <article class="rounded border border-black/10 bg-white p-5">
                                <h2 class="text-xl font-black">{{ $location->name }}</h2>
                                <p class="mt-1 text-sm text-[#59615c]">{{ $location->address }}</p>
                                @if ($activeToken)
                                    <img class="mt-5 aspect-square w-full rounded border border-black/10 bg-white p-3" src="https://api.qrserver.com/v1/create-qr-code/?size=360x360&data={{ urlencode($activeToken->token) }}" alt="QR {{ $location->name }}">
                                    <div class="mt-4 rounded bg-[#f7f4ee] p-4">
                                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#59615c]">Token aktif</p>
                                        <p class="mt-2 break-all text-2xl font-black">{{ $activeToken->token }}</p>
                                        <p class="mt-2 text-xs text-[#59615c]">Berlaku sampai {{ $activeToken->expires_at->format('d M Y H:i') }}</p>
                                    </div>
                                @endif
                                <form class="mt-4" action="/admin/absensi/token" method="POST">
                                    @csrf
                                    <input type="hidden" name="work_location_id" value="{{ $location->id }}">
                                    <button class="w-full rounded bg-[#0f3d3e] px-4 py-2 text-sm font-bold text-white">Generate Token Baru</button>
                                </form>
                            </article>
                        @endforeach

                        <article class="rounded border border-black/10 bg-white p-5">
                            <h2 class="text-xl font-black">Aturan GPS</h2>
                            <p class="mt-3 text-sm leading-7 text-[#59615c]">Check-in dan check-out hanya diterima kalau token QR valid dan posisi karyawan masih dalam radius lokasi kerja.</p>
                        </article>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
