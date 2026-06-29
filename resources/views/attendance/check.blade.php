<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Karyawan - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fb] text-[#111827] antialiased">
    <main class="grid min-h-screen place-items-center px-5 py-10">
        <section class="w-full max-w-5xl overflow-hidden rounded border border-black/10 bg-white shadow-xl shadow-black/5 md:grid md:grid-cols-[0.9fr_1.1fr]">
            <div class="bg-[#07113d] p-8 text-white md:p-10">
                <a href="/" class="inline-flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded bg-white text-sm font-black text-[#0c62a2]">MR</span>
                    <span>
                        <span class="block text-sm font-bold uppercase tracking-wide">Mitra Reka</span>
                        <span class="block text-xs text-white/70">Absensi Karyawan</span>
                    </span>
                </a>
                <div class="mt-12">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#37b7ff]">Hari ini</p>
                    <h1 class="mt-3 text-4xl font-black leading-tight">{{ now()->format('d M Y') }}</h1>
                    <p class="mt-4 leading-7 text-white/75">Halo, {{ $employee->name }}. Buka halaman ini dari HP karyawan, scan QR yang tampil di layar admin, izinkan akses lokasi, lalu pilih check-in atau check-out.</p>
                </div>
                <div class="mt-10 grid gap-3 text-sm text-white/80">
                    <div class="flex justify-between border-t border-white/20 pt-3"><span>Validasi</span><strong class="text-white">QR + GPS</strong></div>
                    <div class="flex justify-between border-t border-white/20 pt-3"><span>Jam masuk</span><strong class="text-white">08:00</strong></div>
                    <div class="flex justify-between border-t border-white/20 pt-3"><span>Jam pulang</span><strong class="text-white">17:00</strong></div>
                </div>
            </div>

            <div class="p-8 md:p-10">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0c62a2]">Form Absensi</p>
                        <h2 class="mt-2 text-3xl font-black">Masuk / Pulang</h2>
                    </div>
                    <form action="/absensi/logout" method="POST">
                        @csrf
                        <button class="rounded border border-black/15 px-3 py-2 text-xs font-bold">Logout</button>
                    </form>
                </div>

                <div id="attendance-message" class="mt-6 hidden rounded px-4 py-3 text-sm font-semibold"></div>

                <form id="attendance-form" class="mt-8 grid gap-5">
                    <div class="rounded border border-[#0c62a2]/20 bg-[#f6f8fb] p-4">
                        <h3 class="font-black text-[#0c62a2]">Cara absen</h3>
                        <div class="mt-3 grid gap-2 text-sm font-semibold leading-6 text-[#4b5565]">
                            <p>1. Admin membuka halaman Admin Absensi dan menampilkan QR lokasi kerja.</p>
                            <p>2. Karyawan membuka halaman ini dari HP, login, lalu klik Scan QR.</p>
                            <p>3. Arahkan kamera HP ke QR di layar admin. Kalau kamera tidak terbuka, ketik Token aktif dari halaman admin.</p>
                            <p>4. Klik Check In saat datang, atau Check Out saat pulang.</p>
                        </div>
                    </div>
                    <div class="rounded bg-[#f4f7fb] p-4">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#4b5565]">Karyawan Login</p>
                        <p class="mt-2 text-lg font-black">{{ $employee->employee_code }} - {{ $employee->name }}</p>
                        <p class="mt-1 text-sm text-[#4b5565]">{{ $employee->position ?? 'Karyawan' }}</p>
                    </div>
                    <label class="grid gap-2 text-sm font-semibold">
                        Token QR
                        <input name="qr_token" class="rounded border border-black/15 px-4 py-3 font-normal uppercase" placeholder="Scan QR atau ketik token" required>
                        <span class="text-xs font-semibold leading-5 text-[#4b5565]">Isinya otomatis terisi setelah scan. Bisa juga diketik manual dari tulisan Token aktif di halaman admin.</span>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <button type="button" id="scan-button" class="rounded border border-[#0c62a2] px-5 py-3 text-sm font-black text-[#0c62a2]">Scan QR</button>
                        <button type="button" id="location-button" class="rounded border border-black/15 px-5 py-3 text-sm font-black">Cek Lokasi</button>
                    </div>
                    <video id="qr-video" class="hidden aspect-video w-full rounded bg-black object-cover" playsinline></video>
                    <label class="grid gap-2 text-sm font-semibold">
                        Catatan
                        <textarea name="note" class="min-h-24 rounded border border-black/15 px-4 py-3 font-normal" placeholder="Opsional"></textarea>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <button type="button" data-action="check_in" class="attendance-action rounded bg-[#0c62a2] px-5 py-3 text-sm font-black text-white">Check In</button>
                        <button type="button" data-action="check_out" class="attendance-action rounded border border-[#0c62a2] px-5 py-3 text-sm font-black text-[#0c62a2]">Check Out</button>
                    </div>
                </form>

                <div class="mt-8 rounded bg-[#f4f7fb] p-5">
                    <h3 class="font-black">Status perangkat</h3>
                    <div class="mt-4 grid gap-3 text-sm text-[#4b5565]">
                        <p id="gps-status">GPS: belum dicek</p>
                        <p>Scanner: buka dari HP karyawan. Jika browser tidak mendukung kamera QR, ketik Token aktif dari halaman admin.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const form = document.querySelector('#attendance-form');
        const message = document.querySelector('#attendance-message');
        const gpsStatus = document.querySelector('#gps-status');
        const video = document.querySelector('#qr-video');
        let currentPosition = null;
        let stream = null;

        function showMessage(text, type = 'success') {
            message.textContent = text;
            message.className = 'mt-6 rounded px-4 py-3 text-sm font-semibold ' + (type === 'success' ? 'bg-[#e6f3fb] text-[#0c62a2]' : 'bg-red-50 text-red-700');
        }

        function getLocation() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject(new Error('Browser tidak mendukung GPS.'));
                    return;
                }

                navigator.geolocation.getCurrentPosition((position) => {
                    currentPosition = position;
                    gpsStatus.textContent = `GPS: aktif, akurasi sekitar ${Math.round(position.coords.accuracy)} meter`;
                    resolve(position);
                }, () => {
                    reject(new Error('Akses lokasi ditolak atau gagal dibaca. Kalau dibuka dari IP local seperti 192.168.x.x, beberapa HP hanya mengizinkan GPS lewat HTTPS.'));
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0,
                });
            });
        }

        document.querySelector('#location-button').addEventListener('click', async () => {
            try {
                await getLocation();
                showMessage('Lokasi berhasil dibaca.');
            } catch (error) {
                showMessage(error.message, 'error');
            }
        });

        document.querySelectorAll('.attendance-action').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    const position = currentPosition ?? await getLocation();
                    const payload = new FormData(form);
                    payload.append('action', button.dataset.action);
                    payload.append('latitude', position.coords.latitude);
                    payload.append('longitude', position.coords.longitude);
                    payload.append('accuracy', Math.round(position.coords.accuracy));

                    button.disabled = true;
                    const response = await fetch('/absensi', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: payload,
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message ?? 'Absensi gagal disimpan.');
                    }

                    showMessage(`${data.message} Jam ${data.time}, jarak ${data.distance} meter dari lokasi kerja.`);
                } catch (error) {
                    showMessage(error.message, 'error');
                } finally {
                    button.disabled = false;
                }
            });
        });

        document.querySelector('#scan-button').addEventListener('click', async () => {
            if (!window.isSecureContext) {
                showMessage('Kamera tidak bisa dibuka karena halaman local ini belum HTTPS. Untuk tes local, ketik Token aktif dari halaman admin, atau pakai HTTPS/tunnel saat mau scan kamera.', 'error');
                return;
            }

            if (!('BarcodeDetector' in window)) {
                showMessage('Scanner QR belum didukung browser ini. Untuk sementara ketik Token aktif dari halaman admin.', 'error');
                return;
            }

            try {
                const detector = new BarcodeDetector({ formats: ['qr_code'] });
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                video.srcObject = stream;
                video.classList.remove('hidden');
                await video.play();

                const scan = async () => {
                    const codes = await detector.detect(video);
                    if (codes.length > 0) {
                        form.elements.qr_token.value = codes[0].rawValue;
                        stream.getTracks().forEach((track) => track.stop());
                        video.classList.add('hidden');
                        showMessage('QR berhasil dipindai.');
                        return;
                    }
                    requestAnimationFrame(scan);
                };

                scan();
            } catch (error) {
                showMessage('Kamera gagal dibuka. Pastikan halaman dibuka dari HP, izinkan akses kamera, atau ketik Token aktif dari halaman admin.', 'error');
            }
        });
    </script>
</body>
</html>
