@extends('layouts.company', ['title' => 'Tentang Kami | PT Mitra Reka Infrastruktur'])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Tentang Kami',
        'title' => 'Profil perusahaan, pengurus, dan struktur organisasi.',
        'subtitle' => 'Mitra Reka Infrastruktur dibangun sebagai konsultan mandiri yang memadukan tenaga ahli berpengalaman, sistem administrasi profesional, dan pendekatan teknis yang tepat guna.',
        'image' => 'hero.jpg',
    ])

    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-[0.78fr_1.22fr] lg:px-6">
            <div class="reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Latar Belakang</p>
                <h2 class="mt-4 text-3xl font-black leading-tight text-[#07113d] sm:text-5xl">Berpikir ke depan, bekerja cepat, dan menyelesaikan masalah secara terukur.</h2>
            </div>
            <div class="grid gap-6 text-[#4b5565] md:grid-cols-2">
                <p class="reveal leading-8">Menghadapi perubahan yang cepat dan kompleks, perusahaan dituntut berpandangan ke depan dengan visi dan misi yang akurat, kreativitas, kecepatan bertindak, serta dukungan teknologi.</p>
                <p class="reveal leading-8" style="--delay: 80ms">PT Mitra Reka Infrastruktur hadir untuk memberi bantuan dan pelayanan dalam perencanaan umum, studi kelayakan, perencanaan teknik, dokumen lingkungan, pengawasan teknik, penelitian, dan pengembangan berbagai bidang.</p>
                <div class="reveal border-l-4 border-[#f39a1e] bg-[#f6f8fb] p-6 md:col-span-2" style="--delay: 120ms">
                    <p class="text-xl font-black leading-8 text-[#07113d]">Setiap pekerjaan diselesaikan dengan sistem teknis dan administrasi profesional agar berdaya guna dan berhasil guna secara maksimal.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#edf2f7]">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-10 reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Pengurus Perusahaan</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Manajemen inti perusahaan.</h2>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach (config('mireka.management') as $index => $person)
                    <article class="reveal bg-white p-7 shadow-sm ring-1 ring-black/5" style="--delay: {{ $index * 90 }}ms">
                        <span class="text-sm font-black text-[#f39a1e]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span>
                        <h3 class="mt-4 text-2xl font-black text-[#07113d]">{{ $person['name'] }}</h3>
                        <p class="mt-3 font-bold text-[#4b5565]">{{ $person['role'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-20 lg:px-6">
            <div class="mb-12 max-w-3xl reveal">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-[#f39a1e]">Struktur Organisasi</p>
                <h2 class="mt-4 text-3xl font-black text-[#07113d] sm:text-5xl">Pembagian fungsi untuk pekerjaan teknis, administrasi, pemasaran, dan dukungan ahli.</h2>
            </div>
            <div class="org-scroll reveal">
                <div class="org-diagram">
                    <div class="org-title">Struktur Organisasi</div>

                    <div class="org-box org-shadow" style="--x: 50%; --y: 95px; --w: 190px; --h: 42px;">Dewan Komisaris</div>
                    <div class="org-box" style="--x: 50%; --y: 150px; --w: 190px; --h: 42px;">Direktur Utama</div>
                    <div class="org-box" style="--x: 50%; --y: 220px; --w: 220px; --h: 52px;">Direktur Operasional<br>dan Teknis</div>

                    <div class="org-box" style="--x: 15%; --y: 220px; --w: 155px; --h: 52px;">Divisi<br>Pengembangan</div>
                    <div class="org-box" style="--x: 85%; --y: 220px; --w: 165px; --h: 52px;">Divisi Umum</div>
                    <div class="org-box org-small" style="--x: 15%; --y: 315px; --w: 135px; --h: 70px;">Divisi<br>Pemasaran,<br>Pembina Relasi<br>dan Promosi</div>
                    <div class="org-box org-small" style="--x: 79%; --y: 330px; --w: 130px; --h: 56px;">Divisi<br>Administrasi dan<br>Personalia</div>
                    <div class="org-box org-small" style="--x: 91%; --y: 330px; --w: 130px; --h: 56px;">Divisi<br>Keuangan dan<br>Perlengkapan</div>

                    <div class="org-box org-small" style="--x: 28%; --y: 405px; --w: 125px; --h: 62px;">Divisi<br>Sipil</div>
                    <div class="org-box org-small" style="--x: 40%; --y: 405px; --w: 135px; --h: 62px;">Divisi<br>Tata Ruang</div>
                    <div class="org-box org-small" style="--x: 52%; --y: 405px; --w: 145px; --h: 62px;">Divisi<br>Arsitektur dan<br>Landscaping</div>
                    <div class="org-box org-small" style="--x: 64%; --y: 405px; --w: 125px; --h: 62px;">Divisi<br>Lingkungan</div>
                    <div class="org-box org-small" style="--x: 76%; --y: 405px; --w: 125px; --h: 62px;">Divisi<br>Manajemen</div>

                    <div class="org-box org-staff" style="--x: 15%; --y: 505px; --w: 125px; --h: 36px;">Staff</div>
                    <div class="org-box org-wide" style="--x: 50%; --y: 505px; --w: 550px; --h: 38px;">Tenaga Ahli</div>
                    <div class="org-box org-staff" style="--x: 85%; --y: 505px; --w: 125px; --h: 36px;">Staff</div>
                    <div class="org-box org-bottom" style="--x: 50%; --y: 570px; --w: 900px; --h: 42px;">Tenaga Pendukung</div>

                    <span class="org-line v" style="--x: 50%; --y: 137px; --h: 13px;"></span>
                    <span class="org-line v" style="--x: 50%; --y: 192px; --h: 28px;"></span>
                    <span class="org-line h" style="--x: 50%; --y: 205px; --w: 780px;"></span>
                    <span class="org-line v" style="--x: 15%; --y: 205px; --h: 15px;"></span>
                    <span class="org-line v" style="--x: 85%; --y: 205px; --h: 15px;"></span>
                    <span class="org-line dashed" style="--x: 50%; --y: 246px; --w: 700px;"></span>
                    <span class="org-line v" style="--x: 15%; --y: 272px; --h: 43px;"></span>
                    <span class="org-line v" style="--x: 85%; --y: 272px; --h: 58px;"></span>
                    <span class="org-line h" style="--x: 85%; --y: 300px; --w: 125px;"></span>
                    <span class="org-line v" style="--x: 79%; --y: 300px; --h: 30px;"></span>
                    <span class="org-line v" style="--x: 91%; --y: 300px; --h: 30px;"></span>

                    <span class="org-line v" style="--x: 50%; --y: 272px; --h: 108px;"></span>
                    <span class="org-line h" style="--x: 52%; --y: 380px; --w: 520px;"></span>
                    <span class="org-line v" style="--x: 28%; --y: 380px; --h: 25px;"></span>
                    <span class="org-line v" style="--x: 40%; --y: 380px; --h: 25px;"></span>
                    <span class="org-line v" style="--x: 52%; --y: 380px; --h: 25px;"></span>
                    <span class="org-line v" style="--x: 64%; --y: 380px; --h: 25px;"></span>
                    <span class="org-line v" style="--x: 76%; --y: 380px; --h: 25px;"></span>

                    <span class="org-line v" style="--x: 15%; --y: 385px; --h: 120px;"></span>
                    <span class="org-line v" style="--x: 85%; --y: 386px; --h: 119px;"></span>
                    <span class="org-line v" style="--x: 50%; --y: 467px; --h: 38px;"></span>
                    <span class="org-line v" style="--x: 50%; --y: 543px; --h: 27px;"></span>
                    <span class="org-line v" style="--x: 15%; --y: 541px; --h: 29px;"></span>
                    <span class="org-line v" style="--x: 85%; --y: 541px; --h: 29px;"></span>
                </div>
            </div>
        </div>
    </section>
@endsection
