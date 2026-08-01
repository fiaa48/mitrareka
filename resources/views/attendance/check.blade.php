@extends('attendance.layout')

@section('title', 'Absen Kantor')

@section('styles')
<style>
    .office-shell{max-width:620px;margin:0 auto}.office-head{display:flex;align-items:flex-start;gap:13px;margin-bottom:22px}.back-link{flex:0 0 40px;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none;transition:.2s}.back-link:hover{border-color:#b8d1fb;color:var(--blue);background:#f5f8ff}.office-head h1{margin:1px 0 5px;font-size:24px;letter-spacing:0}.office-head p{margin:0;color:var(--muted);font-size:13px;line-height:1.55}.office-card{padding:26px}.permission-card{text-align:center;padding:42px 28px}.permission-card .permission-icon{width:78px;height:78px;border-radius:24px;background:#eaf3ff;color:var(--blue);display:grid;place-items:center;margin:0 auto 17px;font-size:31px}.permission-card h2{font-size:19px;margin:0 0 8px}.permission-card p{max-width:390px;margin:0 auto;color:var(--muted);font-size:13px;line-height:1.65}.permission-list{display:flex;justify-content:center;gap:10px;margin:19px 0}.permission-list span{padding:8px 10px;border:1px solid var(--line);border-radius:8px;font-size:12px;font-weight:700}.permission-list i{color:var(--blue);margin-right:5px}.office-hero{text-align:center;padding:3px 12px 23px}.office-hero .icon{width:86px;height:86px;border-radius:25px;background:#eaf3ff;color:var(--blue);display:grid;place-items:center;margin:0 auto 15px;font-size:36px;box-shadow:inset 0 0 0 8px #f6f9ff}.office-hero h2{font-size:19px;margin:0 0 8px}.office-hero p{margin:0;color:var(--muted);font-size:13px;line-height:1.65}.office-info{border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#fff}.office-info .item{display:flex;align-items:flex-start;gap:12px;padding:14px 15px;border-bottom:1px solid var(--line)}.office-info .item:last-child{border-bottom:0}.office-info .item>i{color:var(--blue);width:19px;padding-top:3px;text-align:center;font-size:16px}.office-info .copy{min-width:0;flex:1}.office-info span{display:block;color:var(--muted);font-size:11px;font-weight:600}.office-info strong{display:block;margin-top:4px;font-size:12px;line-height:1.45}.status-dot{margin:7px 2px 0 0;width:8px;height:8px;border-radius:50%;background:#21b86b;box-shadow:0 0 0 4px #dcfce7}.status-dot.wait{background:#f59e0b;box-shadow:0 0 0 4px #fef3c7}.scan-start{width:100%;margin-top:18px;padding:14px 16px;border:0;border-radius:10px;background:var(--blue);color:#fff;font:800 14px Inter;box-shadow:0 10px 22px #1769e03d;cursor:pointer;transition:transform .2s,background .2s}.scan-start:hover:not(:disabled){background:#1159bf;transform:translateY(-1px)}.scan-start:disabled{opacity:.55;cursor:not-allowed}.sub-action{width:100%;margin-top:10px}.confirm-panel,.result-panel{display:none}.confirm-panel.active,.result-panel.active{display:block}.confirm-ok{text-align:center;padding:0 0 22px}.confirm-ok .success-mark,.result-graphic{width:78px;height:78px;border-radius:50%;display:grid;place-items:center;margin:0 auto 14px;font-size:35px}.success-mark{background:#dcfce7;color:#16a34a;box-shadow:0 0 0 11px #f3fdf6}.confirm-ok h2{font-size:19px;margin:0}.confirm-ok p{font-size:12px;color:var(--muted);line-height:1.6;margin:7px 0 0}.valid-badge{flex:0 0 auto;margin-top:4px;padding:3px 7px;border-radius:5px;background:#dcfce7;color:#15803d;font-size:10px;font-weight:800}.valid-badge.pending{background:#fef3c7;color:#b45309}.validation{display:flex;gap:10px;border:1px solid #bbf7d0;background:#f0fdf4;border-radius:11px;padding:12px 13px;color:#166534;font-size:12px;line-height:1.55;margin-top:13px}.validation i{padding-top:2px}.result-panel .office-card{min-height:455px;display:flex;flex-direction:column}.result-content{text-align:center;flex:1;display:flex;flex-direction:column;justify-content:center;padding:8px 4px 23px}.result-graphic{background:#dcfce7;color:#16a34a;box-shadow:0 0 0 12px #f2fbf5}.result-graphic.error{background:#fee2e2;color:#dc2626;box-shadow:0 0 0 12px #fff4f4}.result-content h2{font-size:19px;margin:0 0 8px}.result-content>p{color:var(--muted);font-size:12px;line-height:1.65;margin:0 auto;max-width:310px}.result-detail{margin-top:20px;text-align:left;border:1px solid var(--line);border-radius:12px;overflow:hidden}.result-detail div{display:flex;gap:10px;padding:11px 13px;border-bottom:1px solid var(--line);font-size:12px;line-height:1.45}.result-detail div:last-child{border-bottom:0}.result-detail i{color:var(--blue);width:16px;padding-top:1px}.result-detail strong{margin-left:auto;text-align:right;font-size:11px}.result-detail strong.danger{color:#dc2626}.result-note{margin-top:14px;padding:12px 13px;text-align:left;border-radius:10px;background:#fff1f2;color:#9f1239;font-size:11px;line-height:1.55}.result-note strong{display:block;margin-bottom:4px}.scanner{position:fixed;inset:0;z-index:30;background:#03070b;display:none;align-items:center;justify-content:center}.scanner.active{display:flex}.scanner-inner{width:min(460px,100%);height:100%;position:relative;overflow:hidden;background:#000;box-shadow:0 20px 70px #000}.scanner video{width:100%;height:100%;object-fit:cover}.scanner-top{position:absolute;z-index:3;top:0;left:0;right:0;padding:25px 60px 70px;color:#fff;text-align:center;background:linear-gradient(180deg,#000b,transparent)}.scanner-top h2{font-size:16px;margin:0 0 9px}.scanner-top p{font-size:12px;margin:0;line-height:1.55}.scanner-back{position:absolute;z-index:4;top:18px;left:16px;width:40px;height:40px;border:0;border-radius:50%;background:#ffffff2b;color:#fff;font-size:18px;cursor:pointer}.scanner-mask{position:absolute;z-index:2;top:50%;left:50%;width:min(72vw,286px);aspect-ratio:1;transform:translate(-50%,-50%);box-shadow:0 0 0 100vmax #0009;pointer-events:none}.scan-corner{position:absolute;width:32px;height:32px;border-color:#39dc7a;border-style:solid;filter:drop-shadow(0 0 5px #20b862)}.scan-corner.tl{top:0;left:0;border-width:4px 0 0 4px;border-radius:8px 0 0}.scan-corner.tr{top:0;right:0;border-width:4px 4px 0 0;border-radius:0 8px 0 0}.scan-corner.bl{bottom:0;left:0;border-width:0 0 4px 4px;border-radius:0 0 0 8px}.scan-corner.br{bottom:0;right:0;border-width:0 4px 4px 0;border-radius:0 0 8px}.scan-line{position:absolute;left:11px;right:11px;top:16px;height:2px;background:#5cf39a;box-shadow:0 0 12px 2px #5cf39a;animation:scan-line 2.2s ease-in-out infinite}@keyframes scan-line{50%{transform:translateY(min(63vw,242px))}}.scanner-foot{position:absolute;z-index:3;bottom:32px;left:24px;right:24px;display:flex;align-items:center;gap:9px;color:#fff;font-size:12px;line-height:1.5}.scanner-foot i{width:28px;height:28px;display:grid;place-items:center;border-radius:50%;background:#ffffff21;color:#65f3a0}.scanner-status{position:absolute;z-index:3;bottom:87px;left:50%;transform:translateX(-50%);white-space:nowrap;color:#fff;font-size:11px;font-weight:700}.scanner-status:before{content:'';display:inline-block;width:7px;height:7px;margin-right:6px;border-radius:50%;background:#4ade80;box-shadow:0 0 0 4px #4ade8030}@media(min-width:801px){.scanner-inner{height:min(800px,100%);border-radius:25px}}@media(max-width:800px){.office-shell{max-width:470px}.office-card{padding:21px 17px}.office-head h1{font-size:21px}.page{padding-top:20px}.scanner-inner{width:100%}.scanner-mask{width:min(76vw,286px)}.scanner-foot{bottom:25px}}@media(max-width:380px){.office-card{padding:18px 14px}.office-info .item{padding:12px}.office-hero{padding-left:0;padding-right:0}}
</style>
@endsection

@section('content')
@php
    $action = ! $todayAttendance?->check_in_at ? 'check_in' : (! $todayAttendance?->check_out_at ? 'check_out' : null);
    $actionLabel = $action === 'check_out' ? 'Absen Pulang' : 'Absen Masuk';
@endphp
<div class="office-shell">
    <header class="office-head"><a class="back-link" href="{{ route('attendance.method') }}" aria-label="Kembali"><i class="fa-solid fa-arrow-left"></i></a><div><h1>Absen Kantor</h1><p>Pindai QR Code yang tersedia di area kantor untuk mencatat kehadiran.</p></div></header>

    <section class="card office-card permission-card" id="permissionGate"><div class="permission-icon"><i class="fa-solid fa-shield-halved"></i></div><h2>Menyiapkan Absensi</h2><p id="permissionText">Izinkan kamera dan lokasi agar absensi kantor dapat dilakukan dengan aman.</p><div class="permission-list"><span><i class="fa-solid fa-camera"></i>Kamera</span><span><i class="fa-solid fa-location-dot"></i>Lokasi GPS</span></div><button class="scan-start" id="retryPermission"><i class="fa-solid fa-rotate-right"></i> Coba Lagi</button></section>

    <section class="card office-card" id="officeStart" hidden>
        <div class="office-hero"><div class="icon"><i class="fa-solid fa-qrcode"></i></div><h2>Scan QR Code Kantor</h2><p>Kamera akan digunakan untuk memindai QR Code yang telah dicetak oleh admin.</p></div>
        <div class="office-info">
            <div class="item"><i class="fa-solid fa-location-dot"></i><div class="copy"><span>Lokasi GPS</span><strong id="gpsInfo">Mendeteksi lokasi...</strong></div><span class="status-dot wait" id="gpsDot"></span></div>
            <div class="item"><i class="fa-regular fa-clock"></i><div class="copy"><span>Waktu Server</span><strong id="serverTime">-</strong></div></div>
            <div class="item"><i class="fa-solid fa-shield-halved"></i><div class="copy"><span>Status Absensi</span><strong>{{ $action ? 'Siap untuk '.$actionLabel : 'Absensi hari ini sudah lengkap' }}</strong></div></div>
        </div>
        <button id="startScan" class="scan-start" {{ $action ? '' : 'disabled' }}><i class="fa-solid fa-camera"></i> Mulai Scan QR Code</button>
    </section>

    <section class="confirm-panel" id="confirmPanel">
        <div class="card office-card"><div class="confirm-ok"><div class="success-mark"><i class="fa-solid fa-check"></i></div><h2>QR Code Berhasil Dipindai</h2><p>Periksa kembali detail absensi sebelum melanjutkan.</p></div>
            <div class="office-info">
                <div class="item"><i class="fa-solid fa-building"></i><div class="copy"><span>Lokasi Kantor</span><strong>Menunggu validasi QR Code</strong></div><span class="valid-badge pending">DIPERIKSA</span></div>
                <div class="item"><i class="fa-solid fa-location-dot"></i><div class="copy"><span>Lokasi Anda</span><strong id="confirmGps">GPS terdeteksi</strong></div><span class="valid-badge pending">DIPERIKSA</span></div>
                <div class="item"><i class="fa-regular fa-clock"></i><div class="copy"><span>Waktu Server</span><strong id="confirmTime">-</strong></div></div>
                <div class="item"><i class="fa-regular fa-calendar"></i><div class="copy"><span>Jenis Absensi</span><strong>{{ $actionLabel }}</strong></div></div>
            </div>
            <div class="validation"><i class="fa-solid fa-shield-heart"></i><div>QR Code dipindai langsung melalui kamera. Sistem akan memvalidasi QR, lokasi GPS, dan jadwal saat dikonfirmasi.</div></div>
            <button id="confirmAttendance" class="scan-start"><i class="fa-solid fa-shield-check"></i> Konfirmasi {{ $actionLabel }}</button>
            <button id="scanAgain" class="btn outline sub-action"><i class="fa-solid fa-rotate-left"></i> Scan Ulang</button>
        </div>
    </section>

    <section class="result-panel" id="resultPanel"></section>
</div>

<div class="scanner" id="scanner" aria-hidden="true"><div class="scanner-inner"><video id="qrVideo" playsinline></video><div class="scanner-top"><h2>Scan QR Code</h2><p>Arahkan kamera ke QR Code di area kantor</p></div><button id="closeScanner" class="scanner-back" aria-label="Tutup scanner"><i class="fa-solid fa-arrow-left"></i></button><div class="scanner-mask"><span class="scan-corner tl"></span><span class="scan-corner tr"></span><span class="scan-corner bl"></span><span class="scan-corner br"></span><span class="scan-line"></span></div><div class="scanner-status">Scanner siap digunakan</div><div class="scanner-foot"><i class="fa-solid fa-shield-halved"></i><span>Pastikan QR Code berada di dalam kotak dan terlihat jelas.</span></div></div></div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const action = @json($action), scanner = document.getElementById('scanner'), video = document.getElementById('qrVideo');
    const officeStart = document.getElementById('officeStart'), confirmPanel = document.getElementById('confirmPanel'), resultPanel = document.getElementById('resultPanel');
    let stream, position, scannedToken;
    const serverStartedAt = @json(now('Asia/Jakarta')->timestamp * 1000), clientStartedAt = Date.now();
    const serverClock = () => { const now = new Date(serverStartedAt + (Date.now() - clientStartedAt)); const value = now.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'})+' WIB'; document.getElementById('serverTime').textContent = value; document.getElementById('confirmTime').textContent = value; };
    serverClock(); setInterval(serverClock, 1000);
    const getLocation = () => new Promise((resolve, reject) => {
        if (!navigator.geolocation) return reject(new Error('Browser tidak mendukung GPS untuk absensi kantor.'));
        navigator.geolocation.getCurrentPosition(p => { position = p; const label = 'GPS aktif, akurasi +/- '+Math.round(p.coords.accuracy)+' meter'; document.getElementById('gpsInfo').textContent = label; document.getElementById('confirmGps').textContent = label; document.getElementById('gpsDot').classList.remove('wait'); resolve(p); }, () => reject(new Error('Akses lokasi diperlukan. Aktifkan GPS lalu coba lagi.')), {enableHighAccuracy:true, timeout:15000, maximumAge:0});
    });
    const requestCameraPermission = async () => {
        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) throw new Error('Kamera memerlukan koneksi HTTPS. Buka aplikasi melalui HTTPS untuk melakukan absensi.');
        const permissionStream = await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false});
        permissionStream.getTracks().forEach(track => track.stop());
    };
    const permissionGate = document.getElementById('permissionGate'), permissionText = document.getElementById('permissionText');
    const requestPermissions = async () => {
        permissionText.textContent = 'Mohon izinkan akses kamera dan lokasi pada dialog browser yang muncul.';
        try { await Promise.all([getLocation(), requestCameraPermission()]); permissionGate.hidden = true; officeStart.hidden = false; }
        catch (error) { stopCamera(); officeStart.hidden = true; permissionGate.hidden = false; permissionText.textContent = 'Kamera dan lokasi GPS wajib diaktifkan untuk melakukan absensi. Periksa izin situs di browser, lalu tekan Coba Lagi.'; }
    };
    document.getElementById('retryPermission').addEventListener('click', requestPermissions);
    const hidePanels = () => { officeStart.style.display = 'none'; confirmPanel.classList.remove('active'); resultPanel.classList.remove('active'); };
    const stopCamera = () => { if (stream) stream.getTracks().forEach(track => track.stop()); stream = null; scanner.classList.remove('active'); scanner.setAttribute('aria-hidden', 'true'); };
    const errorType = message => message.includes('QR absensi tidak valid') ? ['QR Code Tidak Valid', 'fa-qrcode', 'Pastikan QR Code yang dipindai adalah QR Code kantor yang aktif.'] : message.includes('di luar radius') ? ['Anda di Luar Area Kantor', 'fa-location-dot', 'Absensi kantor hanya dapat dilakukan dari area kantor yang ditentukan.'] : message.includes('Jam') || message.includes('jam') ? ['Waktu Absensi Tidak Tersedia', 'fa-clock', 'Periksa kembali jadwal absensi, lalu coba pada waktu yang diperbolehkan.'] : ['Absensi Belum Dapat Diproses', 'fa-circle-exclamation', 'Silakan periksa kembali data absensi Anda lalu coba lagi.'];
    const showResult = (kind, message, detail = '') => {
        const isSuccess = kind === 'success', [title, icon, advice] = isSuccess ? [action === 'check_in' ? 'Absen Masuk Berhasil' : 'Absen Pulang Berhasil', 'fa-clipboard-check', 'Absensi Anda telah berhasil dicatat oleh sistem.'] : errorType(message);
        hidePanels(); resultPanel.innerHTML = `<div class="card office-card"><div class="result-content"><div class="result-graphic ${isSuccess ? '' : 'error'}"><i class="fa-solid ${icon}"></i></div><h2>${title}</h2><p>${isSuccess ? message : advice}</p><div class="result-detail"><div><i class="fa-regular fa-clock"></i><span>Waktu Server</span><strong>${document.getElementById('serverTime').textContent}</strong></div><div><i class="fa-regular fa-calendar"></i><span>Jenis Absensi</span><strong>${action === 'check_in' ? 'Absen Masuk' : 'Absen Pulang'}</strong></div>${detail ? `<div><i class="fa-solid fa-location-dot"></i><span>Informasi Lokasi</span><strong class="danger">${detail}</strong></div>` : ''}</div>${isSuccess ? '' : `<div class="result-note"><strong><i class="fa-solid fa-circle-exclamation"></i> Perhatian</strong>${message}</div>`}</div><a class="scan-start" style="display:block;text-align:center;text-decoration:none" href="${isSuccess ? '{{ route('attendance.dashboard') }}' : '{{ route('attendance.office') }}'}"><i class="fa-solid ${isSuccess ? 'fa-check' : 'fa-rotate-left'}"></i> ${isSuccess ? 'Selesai' : 'Coba Lagi'}</a></div>`; resultPanel.classList.add('active'); window.scrollTo({top:0, behavior:'smooth'});
    };
    document.getElementById('startScan').addEventListener('click', async () => {
        try {
            if (!window.isSecureContext) throw new Error('Kamera memerlukan koneksi HTTPS. Buka aplikasi melalui HTTPS untuk melakukan scan.');
            if (!('BarcodeDetector' in window)) throw new Error('Scanner QR belum didukung browser ini. Gunakan Chrome versi terbaru pada ponsel.');
            await getLocation();
            const detector = new BarcodeDetector({formats:['qr_code']});
            stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}}}); video.srcObject = stream; scanner.classList.add('active'); scanner.setAttribute('aria-hidden', 'false'); await video.play();
            const scan = async () => { if (!stream) return; try { const codes = await detector.detect(video); if (codes.length) { scannedToken = codes[0].rawValue; stopCamera(); officeStart.style.display = 'none'; confirmPanel.classList.add('active'); return; } } catch (_) {} requestAnimationFrame(scan); };
            scan();
        } catch (error) { stopCamera(); showResult('error', error.message); }
    });
    document.getElementById('closeScanner').addEventListener('click', stopCamera);
    document.getElementById('scanAgain').addEventListener('click', () => { confirmPanel.classList.remove('active'); officeStart.style.display = 'block'; document.getElementById('startScan').click(); });
    document.getElementById('confirmAttendance').addEventListener('click', async function () {
        const button = this;
        try {
            const p = position ?? await getLocation(); button.disabled = true; button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memvalidasi...';
            const body = new FormData(); body.append('qr_token', scannedToken); body.append('action', action); body.append('latitude', p.coords.latitude); body.append('longitude', p.coords.longitude); body.append('accuracy', Math.round(p.coords.accuracy));
            const response = await fetch('/absensi', {method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content, 'Accept':'application/json'}, body}); const data = await response.json();
            if (!response.ok) throw Object.assign(new Error(data.message ?? 'Absensi gagal divalidasi.'), {distance:data.distance});
            showResult('success', `${data.message} Tercatat pukul ${data.time} WIB.`);
        } catch (error) { showResult('error', error.message, error.distance ? 'Jarak '+error.distance+' meter' : ''); }
        finally { if (document.body.contains(button)) { button.disabled = false; button.innerHTML = '<i class="fa-solid fa-shield-check"></i> Konfirmasi {{ $actionLabel }}'; } }
    });
    requestPermissions();
});
</script>
@endsection
