<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Admin - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    @php($adminPhoto = $adminProfile->photoUrl())
    <main class="mx-auto grid min-h-screen max-w-4xl place-items-center px-5 py-10">
        <section class="w-full rounded border border-black/10 bg-white p-6 shadow-xl shadow-black/5 md:p-8">
            <div class="flex flex-col justify-between gap-4 border-b border-black/10 pb-6 md:flex-row md:items-center">
                <div class="flex items-center gap-4">
                    @if ($adminPhoto)
                        <img src="{{ $adminPhoto }}" alt="{{ $adminProfile->name }}" class="size-16 rounded-full object-cover">
                    @else
                        <span class="grid size-16 place-items-center rounded-full bg-[#0c62a2] text-xl font-black text-white">{{ strtoupper(substr($adminProfile->name, 0, 2)) }}</span>
                    @endif
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Profil Admin</p>
                        <h1 class="mt-1 text-3xl font-black">{{ $adminProfile->name }}</h1>
                    </div>
                </div>
                <a href="/admin" class="w-fit rounded border border-black/15 px-4 py-2 text-sm font-bold">Kembali</a>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded border border-[#0c62a2]/20 bg-[#e6f3fb] px-5 py-3 text-sm font-semibold text-[#0c62a2]">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="/admin/profil" method="POST" enctype="multipart/form-data" class="mt-6 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-semibold">Foto Profil<input name="photo" type="file" accept="image/*" class="rounded border border-black/15 px-4 py-3 font-normal"></label>
                <label class="grid gap-2 text-sm font-semibold">Nama Admin<input name="name" class="rounded border border-black/15 px-4 py-3 font-normal" value="{{ old('name', $adminProfile->name) }}" required></label>
                <label class="grid gap-2 text-sm font-semibold">Email<input name="email" type="email" class="rounded border border-black/15 px-4 py-3 font-normal" value="{{ old('email', $adminProfile->email) }}" required></label>
                <label class="grid gap-2 text-sm font-semibold">Role<input name="role" class="rounded border border-black/15 px-4 py-3 font-normal" value="{{ old('role', $adminProfile->role) }}" required></label>
                <div class="grid gap-3 sm:grid-cols-2">
                    <button class="rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white">Simpan Profil</button>
                    <button type="button" class="rounded border border-[#0c62a2] px-5 py-3 text-sm font-black text-[#0c62a2]">Ganti Password</button>
                </div>
            </form>

            <form class="mt-6" action="/admin/logout" method="POST">
                @csrf
                <button class="rounded border border-red-200 px-5 py-3 text-sm font-black text-red-700">Logout</button>
            </form>
        </section>
    </main>
</body>
</html>
