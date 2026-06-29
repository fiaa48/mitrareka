<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Karyawan - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php($unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count())
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-black/10 bg-[#07113d] text-white lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-5 lg:block">
                <a href="/admin" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-[#e6f3fb] text-sm font-black text-[#0c62a2]">MR</span>
                    <span><span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span><span class="block text-xs text-white/60">Admin Panel</span></span>
                </a>
            </div>
            <nav class="grid gap-1 px-3 pb-4 text-sm font-medium text-white/70 lg:px-4">
                <a href="/admin" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Dashboard</a>
                <a href="/admin/karyawan" class="rounded bg-white/10 px-3 py-3 text-white">Karyawan</a>
                <a href="/admin/absensi" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Absensi Karyawan</a>
                <a href="/admin/pesan-masuk" class="flex items-center justify-between rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">
                    <span>Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="rounded-full bg-[#1599d3] px-2 py-0.5 text-xs font-black text-[#07113d]">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="/admin/pengaturan" class="rounded px-3 py-3 transition hover:bg-white/10 hover:text-white">Pengaturan</a>
                <form action="/admin/logout" method="POST">@csrf<button class="w-full rounded px-3 py-3 text-left transition hover:bg-white/10 hover:text-white">Logout</button></form>
            </nav>
        </aside>

        <main>
            <header class="border-b border-black/10 bg-white">
                <div class="flex flex-col justify-between gap-4 px-5 py-5 md:flex-row md:items-center lg:px-8">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Admin</p>
                        <h1 class="mt-1 text-3xl font-black">Kelola Karyawan</h1>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/admin/karyawan/create" class="w-fit rounded bg-[#0c62a2] px-4 py-2 text-sm font-bold text-white">Tambah Karyawan</a>
                        @include('admin.partials.top-actions')
                    </div>
                </div>
            </header>

            <div class="grid gap-6 px-5 py-6 lg:px-8">
                @if (session('status'))
                    <div class="rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-5 py-3 text-sm font-semibold text-[#0c62a2]">{{ session('status') }}</div>
                @endif

                <section class="overflow-hidden rounded border border-black/10 bg-white">
                    <div class="border-b border-black/10 p-5">
                        <h2 class="text-xl font-black">Daftar Karyawan</h2>
                        <p class="mt-1 text-sm text-[#4b5565]">Kode karyawan dan PIN dipakai karyawan untuk login ke halaman /absensi dari HP masing-masing.</p>
                    </div>
                    <div class="grid gap-3 border-b border-black/10 bg-[#f4f7fb] p-5 text-sm font-semibold leading-6 text-[#4b5565] md:grid-cols-3">
                        <p><strong class="text-[#111827]">1. Tambah karyawan</strong><br>Isi kode, nama, jabatan, dan PIN.</p>
                        <p><strong class="text-[#111827]">2. Berikan akses</strong><br>Kirim kode karyawan dan PIN ke orang tersebut.</p>
                        <p><strong class="text-[#111827]">3. Absensi</strong><br>Karyawan login di /absensi lalu scan QR dari admin.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-[#f4f7fb] text-xs uppercase tracking-[0.14em] text-[#4b5565]">
                                <tr>
                                    <th class="px-5 py-4">Kode</th>
                                    <th class="px-5 py-4">Nama</th>
                                    <th class="px-5 py-4">Jabatan</th>
                                    <th class="px-5 py-4">Status</th>
                                    <th class="px-5 py-4">Absensi</th>
                                    <th class="px-5 py-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10">
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="px-5 py-4 font-black">{{ $employee->employee_code }}</td>
                                        <td class="px-5 py-4">{{ $employee->name }}</td>
                                        <td class="px-5 py-4 text-[#4b5565]">{{ $employee->position ?? '-' }}</td>
                                        <td class="px-5 py-4">
                                            <span class="rounded px-3 py-1 text-xs font-bold {{ $employee->is_active ? 'bg-[#e6f3fb] text-[#0c62a2]' : 'bg-red-50 text-red-700' }}">{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                        </td>
                                        <td class="px-5 py-4 text-[#4b5565]">{{ $employee->attendances_count }} data</td>
                                        <td class="px-5 py-4">
                                            <div class="flex gap-2">
                                                <a href="/admin/karyawan/{{ $employee->id }}/edit" class="rounded border border-black/15 px-3 py-2 text-xs font-bold">Edit</a>
                                                <form action="/admin/karyawan/{{ $employee->id }}" method="POST" onsubmit="return confirm('Nonaktifkan karyawan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded border border-red-200 px-3 py-2 text-xs font-bold text-red-700">Nonaktifkan</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-5 py-8 text-center text-[#4b5565]">Belum ada karyawan.</td></tr>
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
