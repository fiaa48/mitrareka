<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#07113d] text-white antialiased">
    <main class="relative grid min-h-screen place-items-center overflow-hidden px-5 py-10">
        <img src="{{ asset('images/mireka/hero.jpg') }}" alt="Mitra Reka" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(7,17,61,0.98),rgba(7,17,61,0.82))]"></div>

        <section class="relative w-full max-w-md border border-white/15 bg-white p-7 text-[#07113d] shadow-2xl shadow-black/20">
            <a href="/" class="block">
                <img src="{{ asset('images/mireka/logo.png') }}" alt="PT Mitra Reka Infrastruktur" class="h-12 w-72 object-contain object-left">
            </a>

            <div class="mt-8">
                <p class="text-sm font-black uppercase tracking-[0.18em] text-[#f39a1e]">Admin Panel</p>
                <h1 class="mt-2 text-3xl font-black">Masuk Admin</h1>
                <p class="mt-3 leading-7 text-[#4b5565]">Gunakan username dan password admin untuk mengelola dashboard.</p>
            </div>

            @if (session('status'))
                <div class="mt-6 border border-[#f39a1e]/30 bg-[#fff7ed] px-4 py-3 text-sm font-semibold text-[#9a5b08]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="mt-6 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-bold">
                    Username
                    <input name="username" value="{{ old('username') }}" autocomplete="username" class="border border-black/15 px-4 py-3 font-normal outline-none transition focus:border-[#f39a1e]" required autofocus>
                </label>
                <label class="grid gap-2 text-sm font-bold">
                    Password
                    <input type="password" name="password" autocomplete="current-password" class="border border-black/15 px-4 py-3 font-normal outline-none transition focus:border-[#f39a1e]" required>
                </label>
                <button class="rounded bg-[#f39a1e] px-5 py-3 text-sm font-black text-[#07113d] transition hover:bg-[#07113d] hover:text-white">Login</button>
            </form>

            <a href="/" class="mt-5 inline-flex text-sm font-bold text-[#07113d] underline decoration-[#f39a1e] underline-offset-4">Kembali ke website</a>
        </section>
    </main>
</body>
</html>
