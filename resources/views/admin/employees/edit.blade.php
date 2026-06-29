<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Karyawan - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    <main class="mx-auto grid min-h-screen max-w-3xl place-items-center px-5 py-10">
        <section class="w-full rounded border border-black/10 bg-white p-6 shadow-xl shadow-black/5 md:p-8">
            <div class="flex flex-col justify-between gap-4 border-b border-black/10 pb-6 md:flex-row md:items-center">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Karyawan</p>
                    <h1 class="mt-1 text-3xl font-black">Edit Karyawan</h1>
                </div>
                <a href="/admin/karyawan" class="w-fit rounded border border-black/15 px-4 py-2 text-sm font-bold">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="mt-6 rounded bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="/admin/karyawan/{{ $employee->id }}" method="POST" class="mt-6 grid gap-5">
                @csrf
                @method('PUT')
                <label class="grid gap-2 text-sm font-semibold">Kode Karyawan<input name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" class="rounded border border-black/15 px-4 py-3 font-normal uppercase" required></label>
                <label class="grid gap-2 text-sm font-semibold">Nama<input name="name" value="{{ old('name', $employee->name) }}" class="rounded border border-black/15 px-4 py-3 font-normal" required></label>
                <label class="grid gap-2 text-sm font-semibold">Jabatan<input name="position" value="{{ old('position', $employee->position) }}" class="rounded border border-black/15 px-4 py-3 font-normal"></label>
                <label class="grid gap-2 text-sm font-semibold">
                    PIN Baru
                    <input name="pin" type="password" inputmode="numeric" class="rounded border border-black/15 px-4 py-3 font-normal" placeholder="Kosongkan kalau tidak diganti">
                    <span class="text-xs font-semibold leading-5 text-[#4b5565]">Isi hanya kalau karyawan lupa PIN atau PIN perlu diganti.</span>
                </label>
                <label class="flex items-center gap-3 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->is_active))> Aktif</label>
                <button class="rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white">Simpan Perubahan</button>
            </form>
        </section>
    </main>
</body>
</html>
