<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Absensi - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php($unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())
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
                <a href="/admin/portfolio" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Portfolio</a>
                <a href="/admin/karyawan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded bg-white/10 px-3 py-3 text-white transition hover:bg-white/10">Absensi Karyawan</a>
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
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Absensi</p>
                        <h1 class="mt-1 text-3xl font-black">Monitoring Absensi Karyawan</h1>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/absensi" target="_blank" class="rounded border border-black/15 px-4 py-2 text-sm font-bold">Buka Halaman Karyawan</a>
                        @include('admin.partials.top-actions')
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-5 py-3 text-sm font-semibold text-[#0c62a2]">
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
                            <p class="text-sm font-semibold text-[#4b5565]">{{ $stat['label'] }}</p>
                            <p class="mt-3 text-4xl font-black">{{ $stat['value'] }}</p>
                        </article>
                    @endforeach
                </section>

                <section class="rounded border border-[#0c62a2]/15 bg-white p-5">
                    <div class="grid gap-5 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                        <div>
                            <p class="text-sm font-black uppercase tracking-[0.18em] text-[#0c62a2]">Alur Absensi</p>
                            <h2 class="mt-2 text-2xl font-black">QR di halaman admin, scan dari HP karyawan.</h2>
                            <p class="mt-3 text-sm leading-7 text-[#4b5565]">Tampilkan QR lokasi kerja dari halaman ini. Karyawan membuka halaman /absensi di HP masing-masing, login pakai kode dan PIN, lalu scan QR yang tampil di layar admin.</p>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded bg-[#f4f7fb] p-4">
                                <span class="text-xs font-black uppercase tracking-[0.14em] text-[#4b5565]">1. Admin</span>
                                <p class="mt-2 text-sm font-bold leading-6">Buka QR lokasi kerja.</p>
                            </div>
                            <div class="rounded bg-[#f4f7fb] p-4">
                                <span class="text-xs font-black uppercase tracking-[0.14em] text-[#4b5565]">2. Karyawan</span>
                                <p class="mt-2 text-sm font-bold leading-6">Login di /absensi lewat HP.</p>
                            </div>
                            <div class="rounded bg-[#f4f7fb] p-4">
                                <span class="text-xs font-black uppercase tracking-[0.14em] text-[#4b5565]">3. Sistem</span>
                                <p class="mt-2 text-sm font-bold leading-6">Validasi QR dan GPS.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
                    <div class="overflow-hidden rounded border border-black/10 bg-white">
                        <div class="flex flex-col justify-between gap-4 border-b border-black/10 p-5 md:flex-row md:items-center">
                            <div>
                                <h2 class="text-xl font-black">Absensi Hari Ini</h2>
                                <p class="mt-1 text-sm text-[#4b5565]">{{ $selectedDate->format('d M Y') }} - {{ $attendances->count() }} dari {{ $employeesCount }} karyawan sudah absen.</p>
                            </div>
                            <form action="/admin/absensi" method="GET" class="flex flex-wrap gap-2">
                                <input type="date" name="date" class="w-fit rounded border border-black/15 px-3 py-2 text-sm" value="{{ $selectedDate->toDateString() }}">
                                <button class="rounded bg-[#07113d] px-4 py-2 text-sm font-bold text-white">Lihat</button>
                            </form>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-sm">
                                <thead class="bg-[#f4f7fb] text-xs uppercase tracking-[0.14em] text-[#4b5565]">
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
                                                <span class="text-xs text-[#4b5565]">{{ $row->employee->employee_code }} - {{ $row->employee->position }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-[#4b5565]">{{ $row->workLocation->name }}</td>
                                            <td class="px-5 py-4">{{ optional($row->check_in_at)->format('H:i') ?? '-' }}</td>
                                            <td class="px-5 py-4">{{ optional($row->check_out_at)->format('H:i') ?? '-' }}</td>
                                            <td class="px-5 py-4">
                                                <span class="rounded bg-[#e6f3fb] px-3 py-1 text-xs font-bold text-[#0c62a2]">
                                                    {{ $row->status === 'late' ? 'Terlambat' : 'Hadir' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="px-5 py-8 text-center text-[#4b5565]" colspan="5">Belum ada absensi hari ini.</td>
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
                                <p class="mt-1 text-sm text-[#4b5565]">{{ $location->address }}</p>
                                <div class="mt-4 rounded bg-[#f6f8fb] p-4 text-sm leading-7 text-[#4b5565]">
                                    <p><strong class="text-[#111827]">Cara pakai:</strong> tampilkan QR ini di layar admin/monitor kantor. Karyawan scan dari HP masing-masing setelah login ke halaman absensi.</p>
                                </div>
                                @if ($activeToken)
                                    @php($qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=720x720&data=' . urlencode($activeToken->token))
                                    <button
                                        type="button"
                                        class="mt-5 block w-full rounded border border-black/10 bg-white p-3 transition hover:border-[#0c62a2]"
                                        data-qr-open
                                        data-qr-src="{{ $qrUrl }}"
                                        data-qr-title="{{ $location->name }}"
                                        data-qr-token="{{ $activeToken->token }}"
                                        aria-label="Perbesar QR {{ $location->name }}"
                                    >
                                        <img class="aspect-square w-full" src="{{ $qrUrl }}" alt="QR {{ $location->name }}">
                                    </button>
                                    <button
                                        type="button"
                                        class="mt-3 w-full rounded border border-[#0c62a2] px-4 py-2 text-sm font-bold text-[#0c62a2] transition hover:bg-[#e6f3fb]"
                                        data-qr-open
                                        data-qr-src="{{ $qrUrl }}"
                                        data-qr-title="{{ $location->name }}"
                                        data-qr-token="{{ $activeToken->token }}"
                                    >
                                        Perbesar QR
                                    </button>
                                    <div class="mt-4 rounded bg-[#f4f7fb] p-4">
                                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#4b5565]">Token aktif</p>
                                        <p class="mt-2 break-all text-2xl font-black">{{ $activeToken->token }}</p>
                                        <p class="mt-2 text-xs text-[#4b5565]">Berlaku sampai {{ $activeToken->expires_at->format('d M Y H:i') }}</p>
                                        <p class="mt-2 text-xs font-semibold text-[#4b5565]">Token ini boleh diketik manual kalau kamera karyawan tidak bisa scan QR.</p>
                                    </div>
                                @endif
                                <form class="mt-4" action="/admin/absensi/token" method="POST">
                                    @csrf
                                    <input type="hidden" name="work_location_id" value="{{ $location->id }}">
                                    <button class="w-full rounded bg-[#0c62a2] px-4 py-2 text-sm font-bold text-white">Generate Token Baru</button>
                                </form>
                            </article>
                        @endforeach

                        <article class="rounded border border-black/10 bg-white p-5">
                            <h2 class="text-xl font-black">Aturan GPS</h2>
                            <p class="mt-3 text-sm leading-7 text-[#4b5565]">Check-in dan check-out hanya diterima kalau token QR valid dan posisi karyawan masih dalam radius lokasi kerja.</p>
                        </article>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="qr-modal" class="fixed inset-0 z-50 hidden bg-[#07113d]/90 p-5 backdrop-blur-sm">
        <div class="mx-auto grid min-h-full max-w-2xl place-items-center">
            <section class="w-full rounded bg-white p-5 shadow-2xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#0c62a2]">QR Absensi</p>
                        <h2 id="qr-modal-title" class="mt-1 text-2xl font-black">Lokasi Kerja</h2>
                    </div>
                    <button type="button" id="qr-modal-close" class="rounded border border-black/15 px-3 py-2 text-sm font-black">Tutup</button>
                </div>
                <img id="qr-modal-image" class="mx-auto mt-5 aspect-square w-full max-w-xl rounded border border-black/10 bg-white p-4" src="" alt="QR Absensi diperbesar">
                <div class="mt-4 rounded bg-[#f4f7fb] p-4 text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#4b5565]">Token aktif</p>
                    <p id="qr-modal-token" class="mt-2 break-all text-3xl font-black text-[#07113d]"></p>
                </div>
            </section>
        </div>
    </div>

    <script>
        const qrModal = document.querySelector('#qr-modal');
        const qrModalImage = document.querySelector('#qr-modal-image');
        const qrModalTitle = document.querySelector('#qr-modal-title');
        const qrModalToken = document.querySelector('#qr-modal-token');
        const qrModalClose = document.querySelector('#qr-modal-close');

        document.querySelectorAll('[data-qr-open]').forEach((button) => {
            button.addEventListener('click', () => {
                qrModalImage.src = button.dataset.qrSrc;
                qrModalTitle.textContent = button.dataset.qrTitle || 'Lokasi Kerja';
                qrModalToken.textContent = button.dataset.qrToken || '';
                qrModal.classList.remove('hidden');
            });
        });

        const closeQrModal = () => {
            qrModal.classList.add('hidden');
            qrModalImage.src = '';
        };

        qrModalClose?.addEventListener('click', closeQrModal);
        qrModal?.addEventListener('click', (event) => {
            if (event.target === qrModal) {
                closeQrModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !qrModal.classList.contains('hidden')) {
                closeQrModal();
            }
        });
    </script>
</body>
</html>
