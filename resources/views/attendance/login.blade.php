<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Absensi - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    <main class="grid min-h-screen place-items-center px-5 py-10">
        <section class="w-full max-w-md overflow-hidden rounded border border-black/10 bg-white shadow-xl shadow-black/5">
            <div class="bg-[#07113d] p-7 text-white">
                <a href="/" class="inline-flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-white text-sm font-black text-[#0c62a2]">MR</span>
                    <span>
                        <span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span>
                        <span class="block text-xs text-white/70">Absensi Karyawan</span>
                    </span>
                </a>
                <h1 class="mt-8 text-3xl font-black">Login Karyawan</h1>
                <p class="mt-3 leading-7 text-white/75">Buka halaman ini dari HP karyawan. Setelah login, scan QR absensi yang ditampilkan admin.</p>
            </div>

            <div class="p-7">
                @if (session('status'))
                    <div class="rounded bg-[#e6f3fb] px-4 py-3 text-sm font-semibold text-[#0c62a2]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="rounded bg-[#f4f7fb] px-4 py-3 text-sm font-semibold leading-6 text-[#4b5565]">
                    Kode karyawan dan PIN diberikan oleh admin. Hubungi admin kalau lupa PIN atau akun belum aktif.
                </div>

                <form action="{{ route('attendance.login.store') }}" method="POST" class="mt-6 grid gap-5">
                    @csrf
                    <label class="grid gap-2 text-sm font-semibold">
                        Kode Karyawan
                        <input name="employee_code" value="{{ old('employee_code') }}" placeholder="Contoh: MR-001" class="rounded border border-black/15 px-4 py-3 font-normal uppercase" required autofocus>
                    </label>
                    <label class="grid gap-2 text-sm font-semibold">
                        PIN
                        <input type="password" name="pin" inputmode="numeric" placeholder="Masukkan PIN" class="rounded border border-black/15 px-4 py-3 font-normal" required>
                    </label>
                    <button class="rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white">Masuk Absensi</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
