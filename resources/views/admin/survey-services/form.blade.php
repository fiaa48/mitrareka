@extends('admin.layouts.app')

@section('title', $service->exists ? 'Edit Jasa Survei - Mitra Reka' : 'Tambah Jasa Survei - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', $service->exists ? 'Edit Jasa Survei' : 'Tambah Jasa Survei')

@push('styles')
<style>
    /* ─── Card ─── */
    .card {
        background: var(--bg-card);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.08s ease-out;
        transform-style: preserve-3d;
        perspective: 800px;
        will-change: transform;
    }
    @media (min-width: 1025px) and (pointer: fine) {
        .card:hover {
            box-shadow: 0 16px 40px var(--shadow-color);
        }
    }
    .card-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .card-header h2 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .card-header h2 i { color: #1599d3; }
    .card-header .subtitle {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.5rem 1.2rem;
        border-radius: 100px;
        border: 1px solid var(--border-color);
        background: transparent;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 1.25rem;
    }
    .btn-back:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
        transform: translateX(-3px);
    }

    /* ─── Form ─── */
    .form-grid {
        display: grid;
        gap: 1.25rem;
        padding: 24px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }
    .form-group label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .form-group label i { color: #1599d3; font-size: 0.7rem; width: 1.2rem; }
    .form-group .required { color: #ef4444; margin-left: 2px; }

    .input-wrap {
        position: relative;
        border-radius: var(--radius);
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .input-wrap:focus-within {
        border-color: #1599d3;
        background: var(--bg-card);
        box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
    }
    .input-wrap input,
    .input-wrap select,
    .input-wrap textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        background: transparent;
        border: none;
        outline: none;
        font-size: 0.92rem;
        font-weight: 500;
        color: var(--text-primary);
        font-family: inherit;
        resize: vertical;
    }
    .input-wrap textarea {
        min-height: 80px;
    }
    .input-wrap select {
        appearance: none;
        cursor: pointer;
    }
    .input-wrap select option {
        background: var(--bg-card);
        color: var(--text-primary);
    }
    .input-wrap input::placeholder,
    .input-wrap textarea::placeholder {
        color: var(--text-muted);
        font-weight: 400;
        font-size: 0.85rem;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 0;
    }
    .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #1599d3;
        cursor: pointer;
    }
    .checkbox-group label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
    }

    /* ─── FILE INPUT ─── */
    .file-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .file-input-wrapper input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 0.1px;
        height: 0.1px;
        overflow: hidden;
        z-index: -1;
    }
    .file-input-wrapper .file-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.2rem;
        border-radius: 100px;
        background: rgba(21,153,211,0.08);
        color: #1599d3;
        font-weight: 700;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .file-input-wrapper .file-label:hover {
        background: rgba(21,153,211,0.16);
        transform: scale(1.02);
    }
    .file-input-wrapper .file-label i { font-size: 0.9rem; }
    .file-input-wrapper .file-name {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ─── IMAGE GALLERY ─── */
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .image-item {
        position: relative;
        aspect-ratio: 4 / 3;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        overflow: hidden;
        background: var(--bg-body);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .image-item:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .image-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .image-item .remove-btn {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(239, 68, 68, 0.9);
        color: #fff;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.2s ease;
        z-index: 2;
        opacity: 0.8;
    }
    .image-item .remove-btn:hover {
        background: #dc2626;
        transform: scale(1.15);
        opacity: 1;
    }
    .image-item .remove-btn i { font-size: 12px; }
    .image-item .existing-label {
        position: absolute;
        bottom: 4px;
        left: 4px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        font-size: 0.55rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        backdrop-filter: blur(4px);
    }
    .image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1.5rem;
        border: 2px dashed var(--border-color);
        border-radius: var(--radius);
        background: var(--input-bg);
        color: var(--text-muted);
        font-size: 0.85rem;
        text-align: center;
        min-height: 120px;
        transition: border-color 0.3s, background 0.3s;
    }
    .image-placeholder i { font-size: 2rem; opacity: 0.4; }

    .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        padding: 0.7rem 1.6rem;
        border-radius: var(--radius);
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: inherit;
        text-decoration: none;
    }
    .btn:active { transform: scale(0.97); }
    .btn-primary {
        background: #07113d;
        color: #fff;
    }
    .btn-primary:hover {
        background: #1599d3;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(21,153,211,0.25);
    }
    .btn-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .btn-outline:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }
    .btn-danger-outline {
        background: transparent;
        color: #dc2626;
        border: 1px solid #fca5a5;
    }
    .btn-danger-outline:hover {
        background: #fef2f2;
        border-color: #dc2626;
    }

    .alert-error {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        border-radius: var(--radius);
        font-size: 0.85rem;
        font-weight: 600;
        background: rgba(239,68,68,0.05);
        border: 1px solid rgba(239,68,68,0.12);
        color: #b91c1c;
        margin-bottom: 1.25rem;
    }
    .alert-error i { color: #ef4444; }
    .error-text {
        font-size: 0.75rem;
        font-weight: 700;
        color: #ef4444;
        margin-top: 0.2rem;
    }

    .badge-count {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.75rem;
        border-radius: 100px;
        background: rgba(21,153,211,0.10);
        color: #0c62a2;
    }
    .badge-count.full {
        background: rgba(239,68,68,0.10);
        color: #b91c1c;
    }

    /* ─── Responsive ─── */
    @media (max-width: 1024px) {
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            transform: translateX(-100%);
            width: 280px;
            height: 100vh;
        }
        .sidebar.open { transform: translateX(0); }
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.3);
            z-index: 40;
            backdrop-filter: blur(4px);
        }
        .sidebar-overlay.active { display: block; }
        .menu-trigger { display: flex; }
        .topbar { padding: 12px 16px; }
        .topbar-title h1 { font-size: 1.2rem; }
        .content-body { padding: 16px; }
    }

    @media (max-width: 640px) {
        .content-body { padding: 12px; }
        .topbar-title .badge-dash { display: none; }
        .topbar-title h1 { font-size: 1rem; }
        .card-header { flex-direction: column; align-items: stretch; }
        .card-header h2 { font-size: 0.95rem; }
        .form-grid { padding: 16px; gap: 1rem; }
        .btn-group { flex-direction: column; }
        .btn-group .btn { width: 100%; justify-content: center; }
        .image-gallery { grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); }
        .file-input-wrapper { flex-direction: column; align-items: stretch; }
    }

    @media (min-width: 1025px) {
        .sidebar { transform: translateX(0) !important; }
        .sidebar-overlay { display: none !important; }
        .menu-trigger { display: none !important; }
    }

    .card {
        opacity: 0;
        animation: fadeUp 0.4s ease forwards;
        animation-delay: 0.1s;
    }
    .btn-back {
        opacity: 0;
        animation: fadeUp 0.4s ease forwards;
        animation-delay: 0.05s;
    }
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(12px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .card, .btn-back { animation: none; opacity: 1; }
    }
</style>
@endpush

@section('content')
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
    $adminProfile = \App\Models\AdminProfile::current();
    $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
    $initials = strtoupper(substr($adminProfile->name, 0, 2));
    $currentCount = count($service->image_paths ?: []);
    $maxImages = 5;
    $isEdit = $service->exists;
    $action = $isEdit ? route('admin.survey-services.update', $service) : route('admin.survey-services.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

<!-- Header Section -->
<div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
        <i class="fas fa-map-marked-alt" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                <i class="fas fa-map-marked-alt text-2xl text-[#1599d3]"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    {{ $isEdit ? 'Edit Jasa Survei' : 'Tambah Jasa Survei' }}
                </h1>
                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">
                    {{ $isEdit ? 'Perbarui informasi jasa survei yang sudah ada.' : 'Lengkapi informasi jasa survei baru untuk ditampilkan di website.' }}
                </p>
            </div>
        </div>
        @if($isEdit)
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-4 py-2 rounded-full">
                ID: {{ $service->id }}
            </span>
        @endif
    </div>
</div>

<!-- Alert -->
@if(session('status'))
    <div class="alert-success" style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem 1.25rem;border-radius:12px;font-size:0.85rem;font-weight:600;background:rgba(21,153,211,0.06);border:1px solid rgba(21,153,211,0.15);color:#0f7fb3;margin-bottom:1.25rem;">
        <i class="fas fa-check-circle"></i> {{ session('status') }}
    </div>
@endif
@if($errors->any())
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
@endif

<!-- Form Card -->
<div class="card" id="formCard">
    <div class="card-header">
        <h2><i class="fas fa-{{ $isEdit ? 'edit' : 'plus-circle' }}"></i> {{ $isEdit ? 'Edit Jasa Survei' : 'Tambah Jasa Survei' }}</h2>
        <span class="subtitle">Jasa survei yang dipublish otomatis tampil di halaman publik.</span>
    </div>

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Nama Jasa Survei -->
        <div class="form-group" style="grid-column:1/-1;">
            <label><i class="fas fa-heading"></i> Nama Jasa Survei <span class="required">*</span></label>
            <div class="input-wrap">
                <input name="title" value="{{ old('title', $service->title) }}" placeholder="Contoh: Survei Topografi" required>
            </div>
            @error('title') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Deskripsi / Apa itu? -->
        <div class="form-group" style="grid-column:1/-1;">
            <label><i class="fas fa-align-left"></i> Deskripsi / Apa itu? <span class="required">*</span></label>
            <div class="input-wrap">
                <textarea name="description" rows="5" placeholder="Jelaskan apa itu jasa survei ini." required>{{ old('description', $service->description) }}</textarea>
            </div>
            @error('description') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Detail Layanan: Tujuan, Manfaat, Aplikasi, Hasil Kerja -->
        @php
            $detailFields = [
                'objectives' => ['label' => 'Tujuan', 'icon' => 'fa-bullseye', 'placeholder' => 'Satu tujuan per baris'],
                'benefits' => ['label' => 'Manfaat', 'icon' => 'fa-star', 'placeholder' => 'Satu manfaat per baris'],
                'applications' => ['label' => 'Aplikasi Umum', 'icon' => 'fa-table-cells', 'placeholder' => 'Satu aplikasi per baris'],
                'deliverables' => ['label' => 'Hasil Kerja', 'icon' => 'fa-clipboard-list', 'placeholder' => 'Satu hasil kerja per baris'],
            ];
        @endphp

        @foreach($detailFields as $field => $data)
            <div class="form-group" style="grid-column:1/-1;">
                <label><i class="fas {{ $data['icon'] }}"></i> {{ $data['label'] }}</label>
                <div class="input-wrap">
                    <textarea name="{{ $field }}" rows="4" placeholder="{{ $data['placeholder'] }}">{{ old($field, implode("\n", $service->{$field} ?: [])) }}</textarea>
                </div>
                <span style="font-size:0.7rem;color:var(--text-muted);">Tulis satu poin per baris.</span>
                @error($field) <span class="error-text">{{ $message }}</span> @enderror
            </div>
        @endforeach

        <!-- ════════════════════════════════════════════════════════════ -->
        <!-- BAGIAN GAMBAR - Multiple Upload (maks 5)                  -->
        <!-- ════════════════════════════════════════════════════════════ -->
        <div class="form-group" style="grid-column:1/-1;">
            <label><i class="fas fa-image"></i> Foto Dokumentasi</label>

            <!-- Counter -->
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:8px;">
                <span id="photoCount" class="badge-count {{ $currentCount >= $maxImages ? 'full' : '' }}">
                    {{ $currentCount }}/{{ $maxImages }} foto terupload
                </span>
                @if($currentCount >= $maxImages)
                    <span style="font-size:0.75rem;color:#b91c1c;font-weight:600;">
                        <i class="fas fa-exclamation-triangle"></i> Batas maksimal tercapai. Hapus foto lama untuk menambah baru.
                    </span>
                @endif
            </div>

            <!-- Gallery Existing + New -->
            <div class="image-gallery" id="imageGallery">
                @foreach($service->imageUrls() as $index => $url)
                    <div class="image-item existing-photo" data-index="{{ $index }}">
                        <img src="{{ $url }}" alt="Foto {{ $index + 1 }}">
                        <button type="button" class="remove-btn" onclick="markForDeletion(this)" aria-label="Tandai untuk dihapus">
                            <i class="fas fa-times"></i>
                        </button>
                        <span class="existing-label">Foto {{ $index + 1 }}</span>
                        <input type="hidden" name="deleted_images[]" value="" class="deleted-input" disabled>
                    </div>
                @endforeach
            </div>

            <!-- Placeholder -->
            <div class="image-placeholder" id="imagePlaceholder" style="{{ $currentCount > 0 ? 'display:none;' : '' }}">
                <i class="fas fa-image"></i>
                <span>Belum ada foto</span>
            </div>

            <!-- File Input -->
            <div class="file-input-wrapper" style="margin-top:0.5rem;">
                <label for="imageUpload" class="file-label">
                    <i class="fas fa-upload"></i> Pilih Foto
                </label>
                <input type="file" name="images[]" id="imageUpload" accept="image/*" multiple {{ $currentCount >= $maxImages ? 'disabled' : '' }}>
                <span class="file-name" id="fileNames">{{ $currentCount > 0 ? count($service->image_paths) . ' foto terupload' : 'Tidak ada file dipilih' }}</span>
            </div>
            <span style="font-size:0.7rem;color:var(--text-muted);">Maksimal {{ $maxImages }} foto per jasa survei.</span>
            @error('images.*') <span class="error-text">{{ $message }}</span> @enderror
            @error('images') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Checkbox Publish -->
        <div class="checkbox-group" style="grid-column:1/-1;">
            <input type="checkbox" name="is_published" value="1" id="publishCheck" @checked(old('is_published', $service->is_published))>
            <label for="publishCheck">Tampilkan di website</label>
        </div>

        <!-- Tombol -->
        <div class="btn-group" style="grid-column:1/-1;padding-top:0.25rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jasa Survei' }}
            </button>
            <a href="{{ route('admin.survey-services.index') }}" class="btn btn-outline">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        'use strict';

        // ── Sidebar ──
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('sidebarOpen');
        const closeBtn = document.getElementById('sidebarClose');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (openBtn) openBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar();
        });

        window.matchMedia('(min-width: 1024px)').addEventListener('change', function(e) {
            if (e.matches && sidebar.classList.contains('open')) closeSidebar();
        });

        // ── Dropdowns ──
        const notifBtn = document.getElementById('notifBtn');
        const notifDropdown = document.getElementById('notifDropdown');
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        function toggleDropdown(btn, dropdown) {
            if (!btn || !dropdown) return;
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = dropdown.classList.contains('show');
                document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
                if (!isOpen) dropdown.classList.add('show');
            });
        }
        toggleDropdown(notifBtn, notifDropdown);
        toggleDropdown(profileBtn, profileDropdown);

        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
        });

        // ── Theme ──
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const html = document.documentElement;
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.className = savedTheme;
        themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        themeToggle.addEventListener('click', function() {
            const current = html.classList.contains('dark') ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            html.className = next;
            localStorage.setItem('theme', next);
            themeIcon.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        });

        // ── 3D Tilt ──
        const card = document.getElementById('formCard');
        if (card && !('ontouchstart' in window) && window.innerWidth > 1024) {
            let isHovering = false;
            card.addEventListener('mouseenter', () => { isHovering = true; });
            card.addEventListener('mouseleave', () => {
                isHovering = false;
                card.style.transform = 'rotateX(0deg) rotateY(0deg) translateZ(0px)';
            });
            card.addEventListener('mousemove', function(e) {
                if (!isHovering) return;
                const rect = this.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                const rotateX = y * -2;
                const rotateY = x * 3;
                this.style.transition = 'transform 0.05s ease-out';
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(3px)`;
            });
        }

        // ─── IMAGE UPLOAD LOGIC ───
        const imageUpload = document.getElementById('imageUpload');
        const fileNamesSpan = document.getElementById('fileNames');
        const imageGallery = document.getElementById('imageGallery');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const photoCount = document.getElementById('photoCount');
        const maxImages = {{ $maxImages }};
        let currentCount = {{ $currentCount }};
        let newFilesCount = 0;
        let deletionQueue = [];

        function updateUI() {
            const total = currentCount + newFilesCount;
            const remaining = maxImages - total;
            photoCount.textContent = total + '/' + maxImages + ' foto terupload';
            photoCount.className = 'badge-count' + (total >= maxImages ? ' full' : '');

            // Enable/disable file input
            imageUpload.disabled = remaining <= 0;

            // Update placeholder
            if (total === 0) {
                imagePlaceholder.style.display = 'flex';
            } else {
                imagePlaceholder.style.display = 'none';
            }

            // Update file name display
            if (newFilesCount > 0) {
                fileNamesSpan.textContent = newFilesCount + ' file baru dipilih';
            } else if (currentCount > 0) {
                fileNamesSpan.textContent = currentCount + ' foto terupload';
            } else {
                fileNamesSpan.textContent = 'Tidak ada file dipilih';
            }
        }

        // ── Mark for deletion (existing photos) ──
        window.markForDeletion = function(btn) {
            const item = btn.closest('.image-item');
            const index = item.dataset.index;
            const input = item.querySelector('.deleted-input');
            if (input) {
                // Toggle deletion
                if (input.disabled) {
                    input.disabled = false;
                    input.value = '{{ $service->image_paths ? $service->image_paths[0] : '' }}'; // will be set correctly
                    // Actually we need to set the correct path. Let's use data attribute.
                    const path = item.dataset.path || '';
                    input.value = path;
                    item.style.opacity = '0.4';
                    item.style.borderColor = '#dc2626';
                    btn.innerHTML = '<i class="fas fa-undo"></i>';
                    btn.style.background = 'rgba(34,197,94,0.9)';
                    currentCount--;
                } else {
                    input.disabled = true;
                    input.value = '';
                    item.style.opacity = '1';
                    item.style.borderColor = '';
                    btn.innerHTML = '<i class="fas fa-times"></i>';
                    btn.style.background = 'rgba(239,68,68,0.9)';
                    currentCount++;
                }
                updateUI();
            }
        };

        // ── Set path data attribute on existing items ──
        document.querySelectorAll('.existing-photo').forEach(function(item, idx) {
            const paths = @json($service->image_paths ?: []);
            if (paths[idx]) {
                item.dataset.path = paths[idx];
            }
        });

        // ── Handle new file upload ──
        imageUpload.addEventListener('change', function() {
            const files = Array.from(this.files);
            const remaining = maxImages - (currentCount + newFilesCount);

            if (files.length > remaining) {
                alert('Maksimal hanya ' + remaining + ' foto lagi yang dapat ditambahkan.');
                const allowed = files.slice(0, remaining);
                const transfer = new DataTransfer();
                allowed.forEach(f => transfer.items.add(f));
                this.files = transfer.files;
                if (allowed.length === 0) return;
            }

            const selected = Array.from(this.files);
            newFilesCount += selected.length;

            // Preview new files
            selected.forEach(function(file) {
                const item = document.createElement('div');
                item.className = 'image-item preview-new';
                item.innerHTML = `
                    <img src="${URL.createObjectURL(file)}" alt="Preview foto">
                    <button type="button" class="remove-btn" onclick="removeNewFile(this)" style="background:rgba(34,197,94,0.9);">
                        <i class="fas fa-times"></i>
                    </button>
                    <span class="existing-label" style="background:rgba(21,153,211,0.8);">Baru</span>
                `;
                item.dataset.fileName = file.name;
                imageGallery.appendChild(item);
            });

            updateUI();
        });

        // ── Remove newly added file ──
        window.removeNewFile = function(btn) {
            const item = btn.closest('.image-item');
            if (item && item.classList.contains('preview-new')) {
                const fileName = item.dataset.fileName || '';
                // Remove from file input
                const dt = new DataTransfer();
                const currentFiles = Array.from(imageUpload.files);
                const filtered = currentFiles.filter(f => f.name !== fileName);
                filtered.forEach(f => dt.items.add(f));
                imageUpload.files = dt.files;
                newFilesCount--;
                item.remove();
                updateUI();
            }
        };

        // ── Initialize ──
        updateUI();

        // ── Override form submit to ensure deleted_images are sent ──
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Enable all deleted inputs with values
                document.querySelectorAll('.deleted-input').forEach(function(input) {
                    if (!input.disabled && input.value) {
                        input.disabled = false;
                    }
                });
            });
        }

    })();
</script>
@endpush
