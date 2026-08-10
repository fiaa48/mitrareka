@extends('attendance.layout')

@section('title', 'Absen Lapangan - Mitra Reka')

@section('styles')
<style>
    /* ─── Root Variables ─── */
    :root {
        --bg-body: #f4f7fb;
        --bg-card: #ffffff;
        --text-primary: #111827;
        --text-secondary: #4b5565;
        --text-muted: #8a99b0;
        --border-color: rgba(0,0,0,0.06);
        --shadow-color: rgba(7,17,61,0.06);
        --shadow-hover: rgba(7,17,61,0.12);
        --radius: 16px;
        --navy: #07113d;
        --blue: #1599d3;
        --orange: #f39a1e;
        --green: #22c55e;
        --red: #ef4444;
    }

    /* ─── Permission Gate ─── */
    .permission-gate {
        max-width: 560px;
        margin: 32px auto;
        padding: 40px 32px;
        text-align: center;
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .permission-gate:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .permission-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 16px;
        border-radius: 20px;
        display: grid;
        place-items: center;
        background: rgba(21,153,211,0.08);
        color: var(--blue);
        font-size: 2rem;
        transition: transform 0.3s ease, background 0.3s ease;
    }
    .permission-gate:hover .permission-icon {
        transform: scale(1.04) rotate(-3deg);
        background: rgba(21,153,211,0.14);
    }
    .permission-gate h2 {
        margin: 0 0 8px;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .permission-gate p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
    }
    .permission-points {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin: 20px 0 24px;
        flex-wrap: wrap;
    }
    .permission-points span {
        padding: 8px 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-secondary);
        background: var(--bg-body);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: border-color 0.3s, background 0.3s;
    }
    .permission-points span:hover {
        border-color: var(--blue);
        background: var(--bg-card);
    }
    .permission-points i {
        color: var(--blue);
    }
    .retry-permission {
        width: 100%;
        max-width: 260px;
        margin: 0 auto;
    }

    /* ─── Header ─── */
    .page-title {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 1.5rem;
        font-weight: 900;
        letter-spacing: -0.02em;
        color: var(--text-primary);
        margin: 0 0 8px;
    }
    .page-title .back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.25s ease;
        font-size: 1rem;
    }
    .page-title .back-link:hover {
        border-color: var(--blue);
        color: var(--blue);
        transform: translateX(-3px);
        box-shadow: 0 4px 12px var(--shadow-color);
    }
    .page-sub {
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        margin: 0 0 20px 54px;
    }

    /* ─── Steps ─── */
    .steps {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        align-items: center;
        flex-wrap: wrap;
        padding: 6px 0;
    }
    .step {
        display: flex;
        gap: 8px;
        align-items: center;
        color: var(--text-muted);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 6px 12px 6px 6px;
        border-radius: 100px;
        background: var(--bg-body);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    .step i {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #e8eef8;
        color: var(--text-secondary);
        font-style: normal;
        font-weight: 800;
        font-size: 0.7rem;
        transition: all 0.3s ease;
    }
    .step.active {
        color: var(--blue);
        font-weight: 700;
        border-color: var(--blue);
        background: rgba(21,153,211,0.06);
    }
    .step.active i {
        background: var(--blue);
        color: #fff;
    }
    .step.done {
        color: var(--green);
        border-color: var(--green);
        background: rgba(34,197,94,0.06);
    }
    .step.done i {
        background: var(--green);
        color: #fff;
    }

    /* ─── Field Grid ─── */
    .field-grid {
        display: grid;
        grid-template-columns: minmax(280px, 0.9fr) 1.1fr;
        gap: 20px;
    }

    /* ─── Panel ─── */
    .panel {
        padding: 24px 22px;
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .panel:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .panel-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    .panel-title i {
        color: var(--blue);
    }

    /* ─── Camera ─── */
    .camera-wrapper {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #0f1a2e;
        width: 100%;
        aspect-ratio: 4/3;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border-color);
        transition: border-color 0.3s;
    }
    .camera-wrapper:hover {
        border-color: var(--blue);
    }
    .camera-wrapper video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .camera-wrapper .camera-placeholder {
        color: rgba(255,255,255,0.4);
        font-size: 3rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        pointer-events: none;
        z-index: 2;
        text-align: center;
    }
    .camera-wrapper .camera-placeholder span {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgba(255,255,255,0.5);
    }

    /* ─── Preview Selfie (di bawah kamera) ─── */
    .preview-container {
        margin-top: 12px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px dashed var(--border-color);
        background: var(--bg-body);
        transition: border-color 0.3s, background 0.3s;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .preview-container.has-image {
        border-color: var(--green);
        border-style: solid;
        background: var(--bg-card);
    }
    .preview-container .preview-label {
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 12px;
    }
    .preview-container .preview-label i {
        color: var(--blue);
    }
    .preview-container img {
        width: 100%;
        max-height: 180px;
        object-fit: cover;
        display: block;
        border-radius: 8px;
    }
    .preview-container .remove-preview {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(239,68,68,0.9);
        color: #fff;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        transition: all 0.2s ease;
        z-index: 2;
    }
    .preview-container .remove-preview:hover {
        background: #dc2626;
        transform: scale(1.1);
    }

    .controls {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }
    .controls .btn {
        flex: 1;
        min-width: 120px;
        justify-content: center;
    }

    /* ─── Form Elements ─── */
    .form-group {
        margin-bottom: 18px;
    }
    .form-group:last-child {
        margin-bottom: 0;
    }
    .form-group label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .form-group label .required {
        color: var(--red);
        margin-left: 2px;
    }
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.9rem;
        font-family: inherit;
        background: var(--bg-body);
        color: var(--text-primary);
        transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        outline: none;
    }
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
        background: var(--bg-card);
    }
    .form-group textarea {
        min-height: 80px;
        resize: vertical;
    }

    .location-box {
        background: var(--bg-body);
        border: 1px solid var(--border-color);
        padding: 14px 16px;
        border-radius: 10px;
        min-height: 75px;
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.6;
        transition: border-color 0.3s, background 0.3s;
    }
    .location-box:hover {
        border-color: var(--blue);
    }
    .location-box b {
        color: var(--text-primary);
    }
    .location-box small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 0.7rem;
    }

    /* ─── Message ─── */
    .message {
        padding: 12px 16px;
        border-radius: 10px;
        margin-top: 14px;
        display: none;
        font-size: 0.85rem;
        font-weight: 600;
        line-height: 1.5;
        animation: fadeIn 0.3s ease;
    }
    .message.error {
        display: block;
        background: rgba(239,68,68,0.06);
        border: 1px solid rgba(239,68,68,0.12);
        color: var(--red);
    }
    .message.success {
        display: block;
        background: rgba(34,197,94,0.06);
        border: 1px solid rgba(34,197,94,0.12);
        color: var(--green);
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(-6px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* ─── Buttons ─── */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 700;
        font-family: inherit;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .btn:active { transform: scale(0.96); }
    .btn-primary {
        background: var(--navy);
        color: #fff;
        box-shadow: 0 4px 14px rgba(7,17,61,0.15);
    }
    .btn-primary:hover {
        background: var(--blue);
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(21,153,211,0.25);
    }
    .btn-secondary {
        background: rgba(21,153,211,0.08);
        color: var(--blue);
        border: 1px solid transparent;
    }
    .btn-secondary:hover {
        background: rgba(21,153,211,0.16);
        transform: translateY(-2px);
        border-color: var(--blue);
    }
    .btn-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .btn-outline:hover {
        background: var(--bg-body);
        color: var(--text-primary);
        border-color: var(--blue);
        transform: translateY(-2px);
    }
    .btn-success {
        background: var(--green);
        color: #fff;
        box-shadow: 0 4px 14px rgba(34,197,94,0.20);
    }
    .btn-success:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(34,197,94,0.30);
    }
    .btn-block {
        width: 100%;
        justify-content: center;
    }

    /* ─── Responsive ─── */
    @media (max-width: 900px) {
        .field-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .permission-gate {
            padding: 28px 20px;
            margin: 20px auto;
        }
        .page-title {
            font-size: 1.25rem;
        }
        .page-sub {
            margin-left: 0;
        }
        .steps {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 8px;
            gap: 8px;
        }
        .step {
            flex-shrink: 0;
            font-size: 0.7rem;
            padding: 4px 10px 4px 4px;
        }
        .step i {
            width: 22px;
            height: 22px;
            font-size: 0.6rem;
        }
        .controls .btn {
            min-width: 80px;
        }
    }

    @media (max-width: 480px) {
        .permission-gate {
            padding: 20px 16px;
        }
        .permission-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
        .permission-gate h2 {
            font-size: 1.05rem;
        }
        .panel {
            padding: 16px 14px;
        }
        .controls {
            flex-direction: column;
        }
        .controls .btn {
            width: 100%;
            min-width: unset;
        }
        .page-title {
            font-size: 1.1rem;
        }
        .page-title .back-link {
            width: 36px;
            height: 36px;
            font-size: 0.85rem;
        }
        .permission-points span {
            font-size: 0.7rem;
            padding: 6px 12px;
        }
        .location-box {
            font-size: 0.8rem;
            padding: 12px;
        }
        .preview-container img {
            max-height: 120px;
        }
    }

    /* ─── Animasi ─── */
    .permission-gate,
    .panel,
    .steps {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .permission-gate { animation-delay: 0.04s; }
    .steps { animation-delay: 0.08s; }
    .panel:nth-child(1) { animation-delay: 0.12s; }
    .panel:nth-child(2) { animation-delay: 0.16s; }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .permission-gate,
        .panel,
        .steps { animation: none; opacity: 1; }
    }

    .dark .camera-wrapper {
        background: #0a121f;
    }
    .dark .permission-points span {
        background: var(--input-bg);
    }
    .dark .preview-container {
        background: var(--input-bg);
    }
    .dark .preview-container.has-image {
        background: var(--bg-card);
    }
</style>
@endsection

@section('content')
@php
    $employee = auth()->user();
    $todayAttendance = $employee ? $employee->attendances()->whereDate('attendance_date', now('Asia/Jakarta')->toDateString())->first() : null;
    $action = !$todayAttendance?->check_in_at ? 'check_in' : (!$todayAttendance?->check_out_at ? 'check_out' : null);
    $actionLabel = $action === 'check_out' ? 'Absen Pulang' : 'Absen Masuk';
@endphp

<!-- ─── Permission Gate ─── -->
<section class="permission-gate" id="permissionGate">
    <div class="permission-icon"><i class="fa-solid fa-shield-halved"></i></div>
    <h2>Menyiapkan Absensi Lapangan</h2>
    <p id="permissionText">Izinkan kamera dan lokasi untuk melanjutkan absensi lapangan.</p>
    <div class="permission-points">
        <span><i class="fa-solid fa-camera"></i> Kamera</span>
        <span><i class="fa-solid fa-location-dot"></i> Lokasi GPS</span>
        <span><i class="fa-solid fa-wifi"></i> Koneksi Internet</span>
    </div>
    <button id="retryPermission" class="btn btn-primary retry-permission" type="button">
        <i class="fa-solid fa-rotate-right"></i> Coba Lagi
    </button>
</section>

<!-- ─── Main Content ─── -->
<div id="fieldContent" hidden>

    <!-- Header -->
    <div class="page-title">
        <a href="{{ route('attendance.method') }}" class="back-link" aria-label="Kembali">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <span>Absen Lapangan</span>
    </div>
    <p class="page-sub">Catat kehadiran dengan selfie, lokasi GPS, dan keterangan aktivitas di luar kantor.</p>

    <!-- Steps -->
    <div class="steps">
        <span class="step active" id="step1"><i>1</i> Foto Selfie</span>
        <span class="step" id="step2"><i>2</i> Lokasi</span>
        <span class="step" id="step3"><i>3</i> Keterangan</span>
        <span class="step" id="step4"><i>4</i> Konfirmasi</span>
    </div>

    <!-- Grid -->
    <section class="field-grid">

        <!-- Left Panel: Camera -->
        <article class="panel">
            <div class="panel-title">
                <i class="fa-solid fa-camera"></i> Selfie menggunakan kamera
                <span style="margin-left:auto;font-size:0.65rem;color:var(--text-muted);font-weight:500;">
                    <i class="fa-regular fa-circle-check" style="color:var(--green);"></i> Wajib
                </span>
            </div>

            <div class="camera-wrapper" id="cameraWrapper">
                <video id="camera" autoplay playsinline></video>
                <div class="camera-placeholder" id="cameraPlaceholder">
                    <i class="fa-solid fa-camera"></i>
                    <span>Kamera belum aktif</span>
                </div>
            </div>

            <!-- ─── PREVIEW SELFIE DI BAWAH KAMERA ─── -->
            <div class="preview-container" id="previewContainer">
                <div class="preview-label" id="previewLabel">
                    <i class="fa-regular fa-image"></i> Belum ada selfie diambil
                </div>
                <img id="preview" hidden alt="Preview selfie">
                <button type="button" class="remove-preview" id="removePreview" hidden aria-label="Hapus selfie">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>

            <div class="controls">
                <button id="open-camera" class="btn btn-secondary" type="button">
                    <i class="fa-solid fa-camera"></i> Aktifkan Kamera
                </button>
                <button id="take-photo" class="btn btn-outline" type="button">
                    <i class="fa-solid fa-camera-retro"></i> Ambil Selfie
                </button>
            </div>
        </article>

        <!-- Right Panel: Form -->
        <article class="panel">

            <!-- Jenis Absensi -->
            <div class="form-group">
                <label><i class="fa-regular fa-calendar-check"></i> Jenis Absensi <span class="required">*</span></label>
                <select id="action">
                    <option value="check_in" {{ $action === 'check_in' ? 'selected' : '' }}>Absen Masuk</option>
                    <option value="check_out" {{ $action === 'check_out' ? 'selected' : '' }}>Absen Pulang</option>
                </select>
            </div>

            <!-- Lokasi -->
            <div class="form-group">
                <label><i class="fa-solid fa-location-dot"></i> Informasi Lokasi <span class="required">*</span></label>
                <div id="location" class="location-box muted">
                    <i class="fa-regular fa-circle"></i> Lokasi belum diambil.
                </div>
                <button id="get-location" class="btn btn-secondary" type="button" style="margin-top:10px;width:100%;justify-content:center;">
                    <i class="fa-solid fa-location-dot"></i> Ambil Lokasi Otomatis
                </button>
            </div>

            <!-- Keterangan -->
            <div class="form-group">
                <label><i class="fa-regular fa-pen-to-square"></i> Keterangan Aktivitas <span class="required">*</span></label>
                <textarea id="activity" rows="4" placeholder="Contoh: Meeting dengan klien di PT Maju Jaya"></textarea>
            </div>

            <!-- Submit -->
            <button id="submit" class="btn btn-primary btn-block" type="button">
                <i class="fa-regular fa-floppy-disk"></i> Simpan Absensi
            </button>

            <!-- Message -->
            <div id="message" class="message"></div>

        </article>

    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let stream = null;
    let photoBlob = null;
    let position = null;
    let address = '';

    // ─── Elements ───
    const video = document.getElementById('camera');
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('previewContainer');
    const previewLabel = document.getElementById('previewLabel');
    const removePreviewBtn = document.getElementById('removePreview');
    const cameraPlaceholder = document.getElementById('cameraPlaceholder');
    const message = document.getElementById('message');
    const locationBox = document.getElementById('location');
    const gate = document.getElementById('permissionGate');
    const content = document.getElementById('fieldContent');
    const gateText = document.getElementById('permissionText');

    // Steps
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');

    // ─── Helpers ───
    function say(text, type) {
        message.textContent = text;
        message.className = 'message ' + type;
    }

    function updateStep(step) {
        [step1, step2, step3, step4].forEach(el => {
            el.classList.remove('active', 'done');
        });
        if (step >= 1) step1.classList.add('done');
        if (step >= 2) step2.classList.add('done');
        if (step >= 3) step3.classList.add('done');
        if (step >= 4) step4.classList.add('done');
        if (step < 4) {
            const current = [step1, step2, step3, step4][step - 1];
            if (current) current.classList.add('active');
        }
    }
    updateStep(1);

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        video.srcObject = null;
        cameraPlaceholder.style.display = 'flex';
    }

    function clearPreview() {
        photoBlob = null;
        preview.hidden = true;
        preview.src = '';
        previewLabel.hidden = false;
        removePreviewBtn.hidden = true;
        previewContainer.classList.remove('has-image');
    }

    function showPreview(blob) {
        photoBlob = blob;
        preview.src = URL.createObjectURL(blob);
        preview.hidden = false;
        previewLabel.hidden = true;
        removePreviewBtn.hidden = false;
        previewContainer.classList.add('has-image');
        updateStep(1);
        say('Selfie berhasil diambil!', 'success');
    }

    async function openCamera() {
        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
            throw new Error('Kamera memerlukan koneksi HTTPS.');
        }
        stopCamera();
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 } },
            audio: false
        });
        video.srcObject = stream;
        await video.play();
        cameraPlaceholder.style.display = 'none';
        updateStep(1);
    }

    async function reverseGeocode(lat, lng) {
        const fallback = `Koordinat GPS: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        try {
            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`
            );
            const result = await response.json();
            return result.display_name || fallback;
        } catch (_) {
            return fallback;
        }
    }

    function takeLocation() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                return reject(new Error('Browser tidak mendukung GPS.'));
            }
            navigator.geolocation.getCurrentPosition(
                async (current) => {
                    position = current;
                    locationBox.innerHTML =
                        `<i class="fa-regular fa-circle-check" style="color:var(--green);"></i> <b>Lokasi aktual berhasil diambil</b><br>` +
                        `${address}<br>` +
                        `<small>Lat: ${current.coords.latitude.toFixed(6)} | Long: ${current.coords.longitude.toFixed(6)} | Akurasi +/-${Math.round(current.coords.accuracy)} m</small>`;
                    resolve(current);
                },
                () => reject(new Error('Akses lokasi ditolak.')),
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        });
    }

    // ─── Request Permissions ───
    async function requestPermissions() {
        gateText.textContent = 'Mohon izinkan akses kamera dan lokasi pada dialog browser yang muncul.';
        try {
            await Promise.all([openCamera(), takeLocation()]);
            gate.hidden = true;
            content.hidden = false;
        } catch (_) {
            stopCamera();
            content.hidden = true;
            gate.hidden = false;
            gateText.textContent = 'Kamera dan lokasi GPS wajib diaktifkan untuk melakukan absensi. Periksa izin situs di browser, lalu tekan Coba Lagi.';
        }
    }

    document.getElementById('retryPermission').addEventListener('click', requestPermissions);

    // ─── Open Camera ───
    document.getElementById('open-camera').addEventListener('click', () => {
        openCamera().catch(() => {
            say('Kamera tidak dapat dibuka. Izinkan akses kamera lalu coba lagi.', 'error');
        });
    });

    // ─── Get Location ───
    document.getElementById('get-location').addEventListener('click', async () => {
        try {
            const pos = await takeLocation();
            address = await reverseGeocode(pos.coords.latitude, pos.coords.longitude);
            locationBox.innerHTML =
                `<i class="fa-regular fa-circle-check" style="color:var(--green);"></i> <b>Lokasi terdeteksi</b><br>` +
                `${address}<br>` +
                `<small>Lat: ${pos.coords.latitude.toFixed(6)} | Long: ${pos.coords.longitude.toFixed(6)} | Akurasi +/-${Math.round(pos.coords.accuracy)} m</small>`;
            updateStep(2);
        } catch (err) {
            say('Lokasi gagal dibaca. Izinkan GPS lalu coba lagi.', 'error');
        }
    });

    // ─── Take Photo ───
    document.getElementById('take-photo').addEventListener('click', () => {
        if (!video.videoWidth) {
            return say('Aktifkan kamera terlebih dahulu.', 'error');
        }
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob((blob) => {
            showPreview(blob);
        }, 'image/jpeg', 0.9);
    });

    // ─── Remove Preview ───
    removePreviewBtn.addEventListener('click', () => {
        clearPreview();
        say('Selfie dihapus. Ambil ulang.', '');
        updateStep(1);
    });

    // ─── Submit ───
    document.getElementById('submit').addEventListener('click', async () => {
        if (!photoBlob) return say('Selfie dari kamera wajib diambil.', 'error');
        if (!position) return say('Lokasi GPS wajib diambil.', 'error');
        const activity = document.getElementById('activity').value.trim();
        if (!activity) return say('Keterangan aktivitas wajib diisi.', 'error');

        const button = document.getElementById('submit');
        const original = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

        const data = new FormData();
        data.append('action', document.getElementById('action').value);
        data.append('latitude', position.coords.latitude);
        data.append('longitude', position.coords.longitude);
        data.append('accuracy', Math.round(position.coords.accuracy));
        data.append('activity', activity);
        data.append('selfie', photoBlob, 'selfie.jpg');
        data.append('address', address || `Koordinat GPS: ${position.coords.latitude}, ${position.coords.longitude}`);

        try {
            const response = await fetch('{{ route('attendance.field.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: data
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message);
            const success = result.message + ' Jam ' + result.time + ' WIB.';
            say(success, 'success');
            updateStep(4);
            if (window.showToast) {
                window.showToast(success, 'success');
            }
        } catch (error) {
            say(error.message, 'error');
            if (window.showToast) {
                window.showToast(error.message, 'error');
            }
        } finally {
            button.disabled = false;
            button.innerHTML = original;
        }
    });

    // ─── Auto-trigger on activity change ───
    document.getElementById('activity').addEventListener('input', function() {
        if (this.value.trim().length > 0) {
            updateStep(3);
        }
    });

    // ─── Cleanup ───
    window.addEventListener('beforeunload', stopCamera);

    // ─── Start ───
    requestPermissions();
});
</script>
@endsection
