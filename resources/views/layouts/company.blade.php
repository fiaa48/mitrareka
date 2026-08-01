<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $meta ?? config('mireka.company.description') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('mireka.company.name') }}</title>
    @php
        $siteAdminProfile = \App\Models\AdminProfile::companyContact();
        $siteWhatsappUrl = $siteAdminProfile->whatsappUrl('Halo Mitra Reka, saya ingin berkonsultasi.');
        $siteWhatsappPhone = $siteAdminProfile->whatsappPhone();
        $siteInstagramUrl = $siteAdminProfile->instagramUrl();
        $siteTiktokUrl = $siteAdminProfile->tiktokUrl();
        $siteAddresses = $siteAdminProfile->contactAddresses();
    @endphp
@php
$contactData = [
    'whatsapp_phone' => $siteWhatsappPhone,
    'whatsapp_url'   => $siteWhatsappUrl,
    'email'          => $siteAdminProfile->contactEmail(),
    'address'        => $siteAdminProfile->primaryAddress(),
    'addresses'      => $siteAddresses,
];
@endphp

<script>
    window.mirekaContact = @json($contactData);
</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk ikon sosial media -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        details:not([open]) > .login-menu { display: none; }
        summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="min-h-screen bg-[#f6f8fb] text-[#111827] antialiased" style="font-family: Montserrat, ui-sans-serif, system-ui, sans-serif;">
    @php
        $navigation = [
            ['label' => 'Beranda', 'route' => 'home'],
            ['label' => 'Tentang', 'route' => 'about'],
            ['label' => 'Layanan', 'route' => 'services'],
            ['label' => 'Legalitas', 'route' => 'legalities'],
            ['label' => 'Portofolio', 'route' => 'portfolio'],
            ['label' => 'Inventaris', 'route' => 'inventory.index'],
            ['label' => 'Kontak', 'route' => 'contact'],
        ];
    @endphp

    <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#07113d]/78 text-white backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 lg:px-6">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white ring-1 ring-white/20">
                    <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="{{ config('mireka.company.name') }}" class="h-9 w-9 object-contain">
                </span>
                <span class="hidden leading-[0.95] sm:block">
                    <span class="block text-sm font-black uppercase tracking-wide lg:text-base">PT MITRA REKA</span>
                    <span class="block text-sm font-black uppercase tracking-wide lg:text-base">INFRASTRUKTUR</span>
                </span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-black text-white/76 lg:flex">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) ? 'text-white' : 'hover:text-white' }} transition">{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2">
                <button type="button" data-mobile-nav-toggle class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white hover:text-[#07113d] lg:hidden" aria-label="Buka menu navigasi" aria-expanded="false">
                    <span class="grid gap-1.5">
                        <span class="block h-0.5 w-5 rounded-full bg-current"></span>
                        <span class="block h-0.5 w-5 rounded-full bg-current"></span>
                        <span class="block h-0.5 w-5 rounded-full bg-current"></span>
                    </span>
                </button>
                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full bg-[#1599d3] px-4 py-2 text-xs font-black text-white shadow-lg shadow-black/10 transition hover:bg-white hover:text-[#07113d] sm:px-5 sm:py-2.5">
                        <i class="fas fa-user"></i>
                        Login
                        <i class="fas fa-chevron-down text-[9px]"></i>
                    </summary>
                    <div class="login-menu absolute right-0 z-50 mt-2 w-52 overflow-hidden rounded-lg border border-black/10 bg-white py-1 text-[#07113d] shadow-xl">
                        <a href="{{ route('admin.login') }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-[#f1f7fb]">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#07113d] text-xs text-white"><i class="fas fa-user-shield"></i></span>
                            <span>
                                <span class="block text-xs font-black">Admin</span>
                                <span class="block text-[9px] font-semibold text-[#6b7280]">Login sebagai admin</span>
                            </span>
                        </a>
                        <a href="{{ route('attendance.login') }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-[#f1f7fb]">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#1599d3] text-xs text-white"><i class="fas fa-user"></i></span>
                            <span>
                                <span class="block text-xs font-black">Karyawan</span>
                                <span class="block text-[9px] font-semibold text-[#6b7280]">Login sebagai karyawan</span>
                            </span>
                        </a>
                    </div>
                </details>
            </div>
        </div>
        <div data-mobile-nav class="hidden border-t border-white/10 bg-[#07113d]/96 px-4 pb-5 pt-2 shadow-2xl lg:hidden">
            <nav class="mx-auto grid max-w-7xl gap-1 text-sm font-black text-white/78">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="rounded px-3 py-3 {{ request()->routeIs($item['route']) ? 'bg-white/10 text-white' : 'hover:bg-white/10 hover:text-white' }} transition">{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ route('login') }}" class="rounded px-3 py-3 hover:bg-white/10 hover:text-white">Login</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

<!-- ========== FOOTER ========== -->
<footer class="border-t border-[#1599d3]/45 bg-white px-4 py-9 text-sm text-[#111827]/70 lg:px-6">
    <div class="mx-auto max-w-7xl">
        <!-- BARIS ATAS: ISO + Logo + Nama PT -->
        <div class="flex flex-wrap items-center gap-4 pb-6 border-b border-[#1599d3]/25">
            <!-- ISO Logos -->
            <div class="flex items-center gap-3 overflow-x-auto">
                @php
                    $isoLogos = [
                        ['src' => 'ISO 9001 2015.png', 'alt' => 'ISO 9001:2015'],
                        ['src' => 'ISO 14001 2015.png', 'alt' => 'ISO 14001:2015'],
                        ['src' => 'ISO 37001 2016.png', 'alt' => 'ISO 37001:2016'],
                        ['src' => 'ISO 45001 2018.png', 'alt' => 'ISO 45001:2018'],
                    ];
                @endphp
                @foreach ($isoLogos as $iso)
                    <div class="iso-logo h-14 w-14 shrink-0 cursor-default rounded-lg bg-white p-1 shadow-sm ring-1 ring-black/5 transition-all duration-300 hover:scale-110 hover:rotate-3 hover:shadow-xl hover:ring-[#1599d3]/50" style="transform-style: preserve-3d; perspective: 600px;">
                        <img src="{{ asset('images/mireka/' . $iso['src']) }}" alt="{{ $iso['alt'] }}" class="h-full w-full rounded object-contain">
                    </div>
                @endforeach
            </div>

            <!-- Logo PT -->
            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white ring-1 ring-black/10 shadow-md">
                <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="{{ config('mireka.company.name') }}" class="h-12 w-12 object-contain">
            </div>

            <!-- Nama PT -->
            <div class="leading-[0.95]">
                <span class="block text-sm font-black uppercase tracking-wide lg:text-base">PT MITRA REKA</span>
                <span class="block text-sm font-black uppercase tracking-wide lg:text-base">INFRASTRUKTUR</span>
            </div>
        </div>

        <!-- BARIS TENGAH: 3 KOLOM (Deskripsi | Lokasi | Kontak) -->
        <div class="grid gap-8 py-8 md:grid-cols-3">
            <!-- Kolom 1: Deskripsi + Sosmed -->
            <div>
                <p class="text-sm leading-7 text-[#4b5565]">{{ config('mireka.company.description') }}</p>
                <div class="mt-4 flex items-center gap-4">
                    <a href="{{ $siteWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="text-2xl text-[#25D366] transition hover:scale-110 hover:text-[#128C7E]" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="{{ $siteInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="text-2xl text-[#E4405F] transition hover:scale-110 hover:text-[#C13584]" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="{{ $siteTiktokUrl }}" target="_blank" rel="noopener noreferrer" class="text-2xl text-[#010101] transition hover:scale-110 hover:text-[#69C9D0]" aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Lokasi Kantor (hanya tautan rute) -->
            <div>
                <p class="font-black uppercase tracking-[0.18em] text-[#07113d] text-sm">Lokasi Kantor</p>
                <div class="mt-3 space-y-3">
                    @foreach ($siteAddresses as $address)
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($address['address']) }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-sm font-semibold text-[#1599d3] transition hover:text-[#07113d]">
                            <i class="fas fa-map-pin text-base w-5 text-center"></i>
                            <span>{{ $address['label'] }}</span>
                            <i class="fas fa-external-link-alt text-xs opacity-60"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Kolom 3: Kontak + Jam Operasional -->
            <div>
                <p class="font-black uppercase tracking-[0.18em] text-[#07113d] text-sm">Kontak</p>
                <div class="mt-3 space-y-2 text-sm">
                    <p><i class="fas fa-envelope w-5 text-[#1599d3]"></i> {{ $siteAdminProfile->contactEmail() }}</p>
                    <p><i class="fas fa-phone w-5 text-[#1599d3]"></i> {{ $siteWhatsappPhone }}</p>
                    {{-- <p><i class="fas fa-map-marker-alt w-5 text-[#1599d3]"></i> {{ $siteAdminProfile->primaryAddress() }}</p> --}}
                    <!-- TAMBAHAN: Jam Operasional -->
                    <p><i class="fas fa-clock w-5 text-[#1599d3]"></i> Senin – Jumat: 08.00 – 16.00 WIB</p>
                    <p><i class="fas fa-calendar-alt w-5 text-[#1599d3]"></i> Sabtu & Minggu: Libur</p>
                </div>
            </div>
        </div>

        <!-- BARIS BAWAH: Copyright -->
        <div class="pt-6 border-t border-[#1599d3]/35">
            <p class="text-center text-xs">&copy; {{ date('Y') }} {{ config('mireka.company.name') }}. Hak cipta dilindungi.</p>
        </div>
    </div>
</footer>

<!-- ========== CHATBOT (TETAP) ========== -->
    <div class="fixed bottom-5 right-4 z-[60] flex flex-col items-end gap-3 sm:right-6">
        <section data-chatbot-intro class="w-[calc(100vw-2rem)] max-w-sm rounded-lg bg-[#1d5795] p-5 text-white shadow-2xl">
            <div class="flex items-center gap-4">
                <button type="button" data-chatbot-intro-open class="flex min-w-0 flex-1 items-center gap-4 text-left" aria-label="Buka formulir chat MIRA">
                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=180&h=180&fit=crop" alt="MIRA Assistant" class="h-16 w-16 rounded-full border-4 border-white/30 object-cover">
                    <span class="min-w-0 flex-1">
                        <span class="block text-lg font-black leading-tight">hai, saya MIRA</span>
                        <span class="mt-1 block text-lg font-black leading-tight">Asisten Pribadi Anda</span>
                    </span>
                </button>
                <button type="button" data-chatbot-intro-close class="text-2xl font-black leading-none text-white" aria-label="Tutup salam assistant">x</button>
            </div>
        </section>
        <section data-chatbot-panel class="hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-lg border border-black/10 bg-[#e9edf2] shadow-2xl">
            <div data-chatbot-lead>
                <div class="px-6 pb-7 pt-3 text-center text-[#374151]">
                    <p class="text-base font-semibold leading-7">Halo! Isi formulir, MIRA akan dengan senang hati membantu</p>
                </div>
                <form data-chatbot-lead-form class="mx-4 mb-5 rounded-lg bg-white p-4 shadow-sm sm:p-5">
                    <div class="grid gap-4">
                        <label class="grid gap-2 text-sm font-semibold text-[#1f2937]">
                            <span>Nama</span>
                            <input data-chatbot-name type="text" class="h-11 rounded-md border border-[#cfd6df] px-3 text-base font-medium text-[#111827] outline-none transition placeholder:text-[#7a8494] focus:border-[#1f5795] focus:ring-2 focus:ring-[#1f5795]/15" placeholder="Masukkan nama lengkap Anda" autocomplete="name" required>
                        </label>
                        <label class="grid gap-2 text-sm font-semibold text-[#1f2937]">
                            <span>Email</span>
                            <input data-chatbot-email type="email" class="h-11 rounded-md border border-[#cfd6df] px-3 text-base font-medium text-[#111827] outline-none transition placeholder:text-[#7a8494] focus:border-[#1f5795] focus:ring-2 focus:ring-[#1f5795]/15" placeholder="Masukkan email Anda" autocomplete="email" required>
                        </label>
                        <label class="grid gap-2 text-sm font-semibold text-[#1f2937]">
                            <span>Perusahaan</span>
                            <input data-chatbot-company type="text" class="h-11 rounded-md border border-[#cfd6df] px-3 text-base font-medium text-[#111827] outline-none transition placeholder:text-[#7a8494] focus:border-[#1f5795] focus:ring-2 focus:ring-[#1f5795]/15" placeholder="Masukkan perusahaan Anda" autocomplete="organization">
                        </label>
                        <label class="grid gap-2 text-sm font-semibold text-[#1f2937]">
                            <span>No Telepon</span>
                            <input data-chatbot-phone type="tel" class="h-11 rounded-md border border-[#cfd6df] px-3 text-base font-medium text-[#111827] outline-none transition placeholder:text-[#7a8494] focus:border-[#1f5795] focus:ring-2 focus:ring-[#1f5795]/15" placeholder="Masukkan no telepon Anda" autocomplete="tel" required>
                        </label>
                        <button type="submit" class="mt-3 h-14 rounded-md bg-[#1f5795] px-5 text-base font-black text-white transition hover:bg-[#07113d] focus:outline-none focus:ring-2 focus:ring-[#1f5795]/30">Mulai Chat</button>
                    </div>
                </form>
            </div>
            <div data-chatbot-chat class="hidden bg-[#e9edf2]">
                <div class="flex h-16 items-center justify-between border-y border-white/70 bg-[#123f82] px-4 text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.35)]">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-white text-[10px] font-black leading-none">WA</span>
                        <p class="truncate text-sm font-black leading-none">Talk with Customer Support</p>
                    </div>
                    <a href="{{ $siteWhatsappUrl }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-2xl font-black leading-none transition hover:bg-white hover:text-[#123f82]" aria-label="Buka WhatsApp admin">&#8599;</a>
                </div>
                <div data-chatbot-messages class="max-h-[390px] min-h-[300px] overflow-y-auto px-4 pb-5 pt-8 text-sm">
                    <div class="flex items-end gap-3">
                        <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=120&h=120&fit=crop" alt="MIRA Assistant" class="h-12 w-12 shrink-0 rounded-full border-2 border-white object-cover shadow-sm">
                        <div>
                            <div class="rounded-t-lg rounded-br-lg bg-[#1f5795] px-6 py-6 text-white shadow-sm">
                                <p class="font-semibold leading-6">Halo aku MIRA.</p>
                                <p class="mt-5 font-semibold leading-6">Ada yang bisa kami bantu hari ini?<br>Silakan sampaikan pertanyaan atau kebutuhan Anda.</p>
                            </div>
                            <span class="mt-2 block text-xs font-medium text-[#111827]">23:24</span>
                        </div>
                    </div>
                </div>
                <div class="bg-[#e9edf2] px-4 pb-3">
                    <p class="mb-2 text-sm font-medium text-[#9aa2ad]">Tanyakan saja</p>
                    <div class="flex gap-3 overflow-x-auto pb-3">
                        <button type="button" data-chatbot-prompt="layanan" class="shrink-0 rounded-md bg-white px-3 py-2 text-sm font-semibold text-[#111827] shadow-sm transition hover:bg-[#1f5795] hover:text-white">Layanan apa saja ?</button>
                        <button type="button" data-chatbot-prompt="sektor" class="shrink-0 rounded-md bg-white px-3 py-2 text-sm font-semibold text-[#111827] shadow-sm transition hover:bg-[#1f5795] hover:text-white">Bidang yang ditangani</button>
                        <button type="button" data-chatbot-prompt="kontak" class="shrink-0 rounded-md bg-white px-3 py-2 text-sm font-semibold text-[#111827] shadow-sm transition hover:bg-[#1f5795] hover:text-white">Hubungi tim</button>
                    </div>
                </div>
                <div class="bg-white px-3 pb-3 pt-3">
                    <form data-chatbot-form class="flex items-center gap-2 rounded-md bg-[#e9edf2] px-4 py-3">
                        <input data-chatbot-input type="text" class="min-w-0 flex-1 bg-transparent text-sm font-medium text-[#111827] outline-none placeholder:text-[#7a8494] disabled:cursor-not-allowed" placeholder="Tulis pesan Anda di sini..." autocomplete="off">
                        <button type="submit" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xl font-black text-[#1f5795] transition hover:bg-white" aria-label="Kirim pesan">&#10148;</button>
                    </form>
                    <p class="mt-3 text-xs font-semibold text-[#9aa2ad]">Didukung oleh <span class="font-black text-[#1f5795]">MIRA</span></p>
                </div>
            </div>
        </section>
        <button type="button" data-chatbot-toggle class="inline-flex items-center gap-3 rounded bg-[#1599d3] px-6 py-4 text-sm font-black text-white shadow-2xl transition hover:-translate-y-1 hover:bg-[#1d5795]" aria-expanded="false">
            <span class="text-lg leading-none">&#9742;</span>
            Ngobrol dengan MIRA
        </button>
    </div>

</body>
</html>
