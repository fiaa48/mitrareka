<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Karyawan - Mitra Reka</title>
    {{-- Font & Ikon --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Reset & Base */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif;
            background: #f6f8fb;
            color: #111827;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-image: radial-gradient(circle at 10% 20%, rgba(7,17,61,0.03) 0%, transparent 50%),
                              radial-gradient(circle at 90% 80%, rgba(12,98,162,0.04) 0%, transparent 50%);
        }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; border: none; background: none; font: inherit; }

        /* Utility */
        .rounded-soft { border-radius: 12px; }
        .border-soft { border: 1px solid rgba(0,0,0,0.06); }
        .shadow-soft { box-shadow: 0 8px 30px rgba(0,0,0,0.05); }

        /* Card utama */
        .attendance-card {
            width: 100%;
            max-width: 1024px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 20px 60px rgba(7,17,61,0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
        }
        @media (max-width: 768px) {
            .attendance-card {
                grid-template-columns: 1fr;
                border-radius: 16px;
            }
        }

        /* Kolom kiri */
        .attendance-left {
            background: #07113d;
            padding: 2rem;
            color: #fff;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 768px) {
            .attendance-left { padding: 1.5rem; }
        }
        .attendance-left .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .attendance-left .brand .logo-img {
            height: 44px;
            width: 44px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 6px;
        }
        .attendance-left .brand .name {
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: 0.02em;
            line-height: 1.2;
        }
        .attendance-left .brand .sub {
            font-size: 0.65rem;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .attendance-left .today-info { margin-top: 2rem; }
        .attendance-left .today-info .label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: #37b7ff;
        }
        .attendance-left .today-info h1 {
            margin-top: 0.5rem;
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 1.1;
        }
        .attendance-left .today-info p {
            margin-top: 0.75rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: rgba(255,255,255,0.75);
            line-height: 1.6;
        }
        .attendance-left .schedule {
            margin-top: 1.5rem;
            display: grid;
            gap: 0.5rem;
            font-size: 0.85rem;
        }
        .attendance-left .schedule .row {
            display: flex;
            justify-content: space-between;
            padding-top: 0.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .attendance-left .schedule .row strong {
            color: #fff;
            font-weight: 800;
        }
        .attendance-left .device-status {
            margin-top: auto;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .attendance-left .device-status p {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.6);
            margin-top: 0.25rem;
        }
        .attendance-left .device-status p i {
            color: #f39a1e;
            margin-right: 0.4rem;
        }

        /* Kolom kanan */
        .attendance-right {
            padding: 2rem;
        }
        @media (max-width: 768px) {
            .attendance-right { padding: 1.5rem; }
        }
        .attendance-right .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .attendance-right .header .label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: #0c62a2;
        }
        .attendance-right .header h2 {
            margin-top: 0.25rem;
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1.2;
        }
        .btn-logout {
            padding: 0.4rem 1rem;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.12);
            font-weight: 700;
            font-size: 0.75rem;
            color: #4b5565;
            transition: background 0.2s, color 0.2s;
            background: transparent;
        }
        .btn-logout:hover {
            background: #fee9e7;
            color: #b91c1c;
            border-color: #fee9e7;
        }

        /* Alert */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            margin-top: 1.25rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-success {
            background: #e6f3fb;
            color: #0c62a2;
            border-color: rgba(12,98,162,0.15);
        }
        .alert-error {
            background: #fee9e7;
            color: #b91c1c;
            border-color: rgba(185,28,28,0.12);
        }
        .alert-hidden { display: none; }

        /* Info Box */
        .info-box {
            background: #f4f7fb;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.04);
            font-size: 0.85rem;
            line-height: 1.7;
            color: #4b5565;
            margin-top: 1.25rem;
        }
        .info-box .title {
            font-weight: 800;
            color: #0c62a2;
            font-size: 0.9rem;
        }
        .info-box ul {
            margin-top: 0.5rem;
            list-style: none;
            padding: 0;
        }
        .info-box ul li {
            padding-left: 1.2rem;
            position: relative;
        }
        .info-box ul li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #f39a1e;
            font-weight: 900;
        }

        /* Employee card */
        .employee-card {
            background: #f4f7fb;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.04);
            margin-top: 1.25rem;
        }
        .employee-card .label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #4b5565;
        }
        .employee-card .name {
            font-size: 1.1rem;
            font-weight: 900;
            margin-top: 0.2rem;
        }
        .employee-card .position {
            font-size: 0.85rem;
            color: #4b5565;
        }

        /* Form */
        .form-group {
            margin-top: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .form-group label {
            font-weight: 700;
            font-size: 0.85rem;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-group label i { color: #0c62a2; }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrapper input,
        .input-wrapper textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(0,0,0,0.12);
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            color: #111827;
            background: #fafbfc;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            outline: none;
            font-family: inherit;
        }
        .input-wrapper input:focus,
        .input-wrapper textarea:focus {
            border-color: #0c62a2;
            box-shadow: 0 0 0 3px rgba(12,98,162,0.12);
            background: #fff;
        }
        .input-wrapper input::placeholder,
        .input-wrapper textarea::placeholder {
            color: #9aa2ad;
            font-weight: 500;
        }
        .input-wrapper .toggle-token {
            position: absolute;
            right: 0.75rem;
            color: #9aa2ad;
            font-size: 1rem;
            padding: 0.25rem 0.4rem;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }
        .input-wrapper .toggle-token:hover {
            color: #0c62a2;
            background: rgba(12,98,162,0.08);
        }
        .input-wrapper textarea { min-height: 80px; resize: vertical; }

        .form-hint {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6b7a8f;
            margin-top: 0.25rem;
        }

        /* Button group */
        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-top: 1.25rem;
        }
        @media (max-width: 480px) {
            .btn-group { grid-template-columns: 1fr; }
        }
        .btn {
            padding: 0.75rem 1.25rem;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.85rem;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.3s, background 0.2s, border-color 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: 1px solid transparent;
        }
        .btn-primary {
            background: #0c62a2;
            color: #fff;
            box-shadow: 0 4px 12px rgba(12,98,162,0.2);
        }
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 24px rgba(12,98,162,0.3);
            background: #0a4f82;
        }
        .btn-secondary {
            background: transparent;
            color: #0c62a2;
            border-color: #0c62a2;
        }
        .btn-secondary:hover {
            background: #0c62a2;
            color: #fff;
            transform: scale(1.02);
            box-shadow: 0 8px 24px rgba(12,98,162,0.2);
        }
        .btn-outline {
            background: transparent;
            color: #4b5565;
            border-color: rgba(0,0,0,0.15);
        }
        .btn-outline:hover {
            background: #f4f7fb;
            border-color: #0c62a2;
            color: #0c62a2;
        }
        .btn-success {
            background: #0c62a2;
            color: #fff;
        }
        .btn-success:hover {
            background: #0a4f82;
            transform: scale(1.02);
        }
        .btn-danger {
            background: transparent;
            color: #b91c1c;
            border-color: #b91c1c;
        }
        .btn-danger:hover {
            background: #b91c1c;
            color: #fff;
            transform: scale(1.02);
        }
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Video */
        #qr-video {
            width: 100%;
            aspect-ratio: 16/9;
            background: #000;
            border-radius: 10px;
            object-fit: cover;
            margin-top: 0.75rem;
            display: none;
        }
        #qr-video.visible { display: block; }

        /* Responsive */
        @media (max-width: 480px) {
            .attendance-left .today-info h1 { font-size: 1.6rem; }
            .attendance-right .header h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

    <div class="attendance-card">
        {{-- KOLOM KIRI --}}
        <div class="attendance-left">
            <div class="brand">
                <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Logo Mitra Reka" class="logo-img">
                <div>
                    <div class="name">Mitra Reka</div>
                    <div class="sub">Absensi Karyawan</div>
                </div>
            </div>

            <div class="today-info">
                <p class="label">Hari ini</p>
                <h1>{{ now()->format('d M Y') }}</h1>
                <p>Halo, {{ $employee->name }}. Buka halaman ini dari HP karyawan, scan QR yang tampil di layar admin, izinkan akses lokasi, lalu pilih Periksa Saat Datang atau Periksa Saat Pulang.</p>
            </div>

            <div class="schedule">
                <div class="row"><span>Validasi</span><strong>QR + GPS</strong></div>
                <div class="row"><span>Jam masuk</span><strong>08:00</strong></div>
                <div class="row"><span>Jam pulang</span><strong>17:00</strong></div>
            </div>

            <div class="device-status">
                <p id="gps-status"><i class="fas fa-satellite-dish"></i> GPS: belum dicek</p>
                <p><i class="fas fa-qrcode"></i> Scanner: buka dari HP karyawan. Jika browser tidak mendukung kamera QR, ketik Token aktif dari halaman admin.</p>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="attendance-right">
            <div class="header">
                <div>
                    <p class="label">Halaman Absensi</p>
                    <h2>Masuk / Pulang</h2>
                </div>
                <form action="/absensi/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                </form>
            </div>

            {{-- Alert Message --}}
            <div id="attendance-message" class="alert alert-hidden"></div>

            {{-- Info Cara Absen --}}
            <div class="info-box">
                <p class="title"><i class="fas fa-info-circle"></i> Cara absen</p>
                <ul>
                    <li>Admin membuka halaman Admin Absensi dan menampilkan QR lokasi kerja.</li>
                    <li>Karyawan membuka halaman ini dari HP, login, lalu klik Scan QR.</li>
                    <li>Arahkan kamera HP ke QR di layar admin. Kalau kamera tidak terbuka, ketik Token aktif dari halaman admin.</li>
                    <li>Klik Periksa saat datang, atau Periksa saat pulang.</li>
                </ul>
            </div>

            {{-- Info Karyawan --}}
            <div class="employee-card">
                <p class="label">Karyawan Login</p>
                <p class="name">{{ $employee->employee_code }} - {{ $employee->name }}</p>
                <p class="position">{{ $employee->position ?? 'Karyawan' }}</p>
                @if ($todayAttendance ?? null)
                    <p class="position" id="server-attendance-status">
                        Status hari ini:
                        <strong>
                            {{ $todayAttendance->check_out_at ? 'Sudah pulang' : ($todayAttendance->status === 'late' ? 'Terlambat' : 'Hadir') }}
                        </strong>
                        @if ($todayAttendance->check_in_at)
                            - masuk {{ $todayAttendance->check_in_at->format('H:i') }}
                        @endif
                        @if ($todayAttendance->check_out_at)
                            - pulang {{ $todayAttendance->check_out_at->format('H:i') }}
                        @endif
                    </p>
                @else
                    <p class="position" id="server-attendance-status">Status hari ini: <strong>Belum absen</strong></p>
                @endif
            </div>

            {{-- Form --}}
            <form id="attendance-form" class="grid gap-0">
                <div class="form-group">
                    <label for="qr_token"><i class="fas fa-qrcode"></i> Token QR</label>
                    <div class="input-wrapper">
                        <input type="password" id="qr_token" name="qr_token" class="uppercase" placeholder="Scan QR atau ketik token" required>
                        <button type="button" class="toggle-token" id="toggleToken" aria-label="Tampilkan/sembunyikan token">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <span class="form-hint">Isinya otomatis terisi setelah scan. Bisa juga diketik manual dari tulisan Token aktif di halaman admin.</span>
                </div>

                <div class="btn-group" style="margin-top:0.75rem;">
                    <button type="button" id="scan-button" class="btn btn-secondary"><i class="fas fa-camera"></i> Scan QR</button>
                    <button type="button" id="location-button" class="btn btn-outline"><i class="fas fa-location-dot"></i> Cek Lokasi</button>
                </div>

                <video id="qr-video" playsinline></video>

                <div class="form-group">
                    <label for="note"><i class="fas fa-pencil"></i> Catatan</label>
                    <div class="input-wrapper">
                        <textarea id="note" name="note" placeholder="Opsional"></textarea>
                    </div>
                </div>

                <div class="btn-group" style="grid-template-columns: 1fr 1fr;">
                    <button type="button" data-action="check_in" class="attendance-action btn btn-success"><i class="fas fa-arrow-right-to-bracket"></i> Periksa Saat Datang</button>
                    <button type="button" data-action="check_out" class="attendance-action btn btn-danger"><i class="fas fa-arrow-right-from-bracket"></i> Periksa Saat Pulang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ---- Toggle Token Visibility ----
            const toggleToken = document.getElementById('toggleToken');
            const tokenInput = document.getElementById('qr_token');
            if (toggleToken && tokenInput) {
                toggleToken.addEventListener('click', function() {
                    const isPassword = tokenInput.type === 'password';
                    tokenInput.type = isPassword ? 'text' : 'password';
                    this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                });
            }

            // ---- Attendance Logic (sama seperti sebelumnya) ----
            const form = document.querySelector('#attendance-form');
            const message = document.querySelector('#attendance-message');
            const gpsStatus = document.querySelector('#gps-status');
            const video = document.querySelector('#qr-video');
            let currentPosition = null;
            let stream = null;

            function showMessage(text, type = 'success') {
                message.textContent = text;
                message.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
                // Tambahkan ikon
                const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
                message.innerHTML = `<i class="fas ${icon}"></i> ${text}`;
            }

            function getLocation() {
                return new Promise((resolve, reject) => {
                    if (!navigator.geolocation) {
                        reject(new Error('Browser tidak mendukung GPS.'));
                        return;
                    }
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            currentPosition = position;
                            gpsStatus.innerHTML =
                                `<i class="fas fa-satellite-dish"></i> GPS: aktif, akurasi sekitar ${Math.round(position.coords.accuracy)} meter`;
                            resolve(position);
                        },
                        () => {
                            reject(new Error('Akses lokasi ditolak atau gagal dibaca. Kalau dibuka dari IP local seperti 192.168.x.x, beberapa HP hanya mengizinkan GPS lewat HTTPS.'));
                        }, {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 0,
                        }
                    );
                });
            }

            document.querySelector('#location-button').addEventListener('click', async () => {
                try {
                    await getLocation();
                    showMessage('Lokasi berhasil dibaca.', 'success');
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
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Accept': 'application/json',
                            },
                            body: payload,
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message ?? 'Absensi gagal disimpan.');
                        }

                        showMessage(
                            `${data.message} Jam ${data.time}, jarak ${data.distance} meter dari lokasi kerja.`,
                            'success');
                        const serverStatus = document.getElementById('server-attendance-status');
                        if (serverStatus) {
                            const label = data.checked_out ? 'Sudah pulang' : (data.status === 'late' ? 'Terlambat' : 'Hadir');
                            serverStatus.innerHTML = `Status hari ini: <strong>${label}</strong>`;
                        }
                    } catch (error) {
                        showMessage(error.message, 'error');
                    } finally {
                        button.disabled = false;
                    }
                });
            });

            document.querySelector('#scan-button').addEventListener('click', async () => {
                if (!window.isSecureContext) {
                    showMessage(
                        'Kamera tidak bisa dibuka karena halaman local ini belum HTTPS. Untuk tes local, ketik Token aktif dari halaman admin, atau pakai HTTPS/tunnel saat mau scan kamera.',
                        'error');
                    return;
                }

                if (!('BarcodeDetector' in window)) {
                    showMessage('Scanner QR belum didukung browser ini. Untuk sementara ketik Token aktif dari halaman admin.',
                        'error');
                    return;
                }

                try {
                    const detector = new BarcodeDetector({ formats: ['qr_code'] });
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    video.srcObject = stream;
                    video.classList.add('visible');
                    await video.play();

                    const scan = async () => {
                        const codes = await detector.detect(video);
                        if (codes.length > 0) {
                            form.elements.qr_token.value = codes[0].rawValue;
                            stream.getTracks().forEach((track) => track.stop());
                            video.classList.remove('visible');
                            showMessage('QR berhasil dipindai.', 'success');
                            return;
                        }
                        requestAnimationFrame(scan);
                    };
                    scan();
                } catch (error) {
                    showMessage('Kamera gagal dibuka. Pastikan halaman dibuka dari HP, izinkan akses kamera, atau ketik Token aktif dari halaman admin.',
                        'error');
                }
            });
        });
    </script>
</body>
</html>
