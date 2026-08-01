<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Mitra Reka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f8fb] font-['Montserrat'] text-[#07113d]">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-12">
        <div class="absolute inset-x-0 top-0 h-64 bg-[#07113d]"></div>
        <div class="relative w-full max-w-3xl">
            <a href="{{ route('home') }}" class="mx-auto mb-8 flex w-fit items-center gap-3 text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white p-1"><img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Mitra Reka" class="h-full w-full object-contain"></span>
                <span class="text-sm font-black uppercase tracking-wide">PT Mitra Reka Infrastruktur</span>
            </a>

            <section class="rounded-3xl bg-white p-6 shadow-2xl shadow-[#07113d]/20 sm:p-10">
                <div class="text-center">
                    <span class="text-xs font-black uppercase tracking-[0.2em] text-[#1599d3]">Portal Masuk</span>
                    <h1 class="mt-3 text-3xl font-black sm:text-4xl">Login sebagai</h1>
                    <p class="mt-3 text-sm font-semibold leading-6 text-[#4b5565]">Pilih jenis akun Anda untuk melanjutkan.</p>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('admin.login') }}" class="group rounded-2xl border-2 border-[#07113d]/10 p-6 transition hover:-translate-y-1 hover:border-[#1599d3] hover:shadow-xl">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#07113d] text-xl text-white"><i class="fas fa-user-shield"></i></span>
                        <h2 class="mt-5 text-xl font-black">Admin</h2>
                        <p class="mt-2 text-sm font-semibold leading-6 text-[#4b5565]">Kelola konten, data karyawan, dan dashboard perusahaan.</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-black text-[#1599d3]">Masuk sebagai admin <i class="fas fa-arrow-right transition group-hover:translate-x-1"></i></span>
                    </a>

                    <a href="{{ route('attendance.login') }}" class="group rounded-2xl border-2 border-[#07113d]/10 p-6 transition hover:-translate-y-1 hover:border-[#1599d3] hover:shadow-xl">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#1599d3] text-xl text-white"><i class="fas fa-user"></i></span>
                        <h2 class="mt-5 text-xl font-black">Karyawan</h2>
                        <p class="mt-2 text-sm font-semibold leading-6 text-[#4b5565]">Masuk menggunakan kode karyawan dan PIN untuk absensi.</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-black text-[#1599d3]">Masuk sebagai karyawan <i class="fas fa-arrow-right transition group-hover:translate-x-1"></i></span>
                    </a>
                </div>

                <a href="{{ route('home') }}" class="mt-8 block text-center text-sm font-bold text-[#4b5565] transition hover:text-[#1599d3]"><i class="fas fa-arrow-left mr-2"></i>Kembali ke beranda</a>
            </section>
        </div>
    </main>
</body>
</html>
