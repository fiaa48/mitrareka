@extends('admin.layouts.app')

@section('title', 'Admin Edit Inventaris - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Edit Inventaris')

@push('styles')
<style>
/* ─── Main Content ─── */
        .main-content {
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-body {
            padding: 24px;
            flex: 1;
        }

        /* ─── Form Card ─── */
        .form-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background 0.3s, border-color 0.3s;
            transform-style: preserve-3d;
            perspective: 800px;
        }
        .form-card:hover { box-shadow: 0 12px 40px var(--shadow-color); }
        .form-card .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .form-card .card-header h2 {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .form-card .card-header .sub {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 24px;
            padding: 24px;
        }
        .form-grid .full-width { grid-column: 1 / -1; }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group label i { color: #1599d3; font-size: 0.85rem; width: 16px; }
        .form-group .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group .input-wrapper select {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: inherit;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }
        /* ─── Tambahan agar option mengikuti tema ─── */
        select option {
            background: var(--bg-card);
            color: var(--text-primary);
        }
        .form-group .input-wrapper select:focus {
            border-color: #1599d3;
            box-shadow: 0 0 0 3px rgba(21,153,211,0.10);
            outline: none;
            background: var(--bg-card);
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: #1599d3;
            box-shadow: 0 0 0 3px rgba(21,153,211,0.10);
            outline: none;
            background: var(--bg-card);
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .form-group .input-wrapper .btn-add-category {
            padding: 10px 14px;
            border-radius: 12px;
            background: #07113d;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            height: 46px;
        }
        .form-group .input-wrapper .btn-add-category:hover {
            background: #1599d3;
            transform: scale(1.02);
        }
        .form-group .input-wrapper .toggle-visibility {
            position: absolute;
            right: 12px;
            color: var(--text-muted);
            font-size: 1rem;
            padding: 4px 6px;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }
        .form-group .input-wrapper .toggle-visibility:hover {
            color: #1599d3;
            background: rgba(21,153,211,0.08);
        }
        .form-group .error-text {
            font-size: 0.7rem;
            font-weight: 700;
            color: #dc2626;
        }
        .form-group .helper-text {
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .form-actions {
            padding: 16px 24px;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            background: var(--bg-body);
            border-radius: 0 0 16px 16px;
        }
        .btn-primary {
            background: #07113d;
            color: #fff;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }
        .btn-secondary {
            background: transparent;
            color: var(--text-secondary);
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-secondary:hover {
            background: var(--hover-bg);
            transform: translateY(-2px);
        }

        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #fca5a5;
            background: #fef2f2;
            font-weight: 600;
            font-size: 0.85rem;
            color: #b91c1c;
            margin-bottom: 24px;
        }
        .alert-success-category {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(21,153,211,0.20);
            background: rgba(21,153,211,0.06);
            font-weight: 600;
            font-size: 0.85rem;
            color: #0c62a2;
            margin-bottom: 24px;
        }

        /* ─── Image Gallery ─── */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }
        .image-item {
            position: relative;
            aspect-ratio: 4 / 3;
            border-radius: 12px;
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
        .image-item .delete-btn {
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
        .image-item .delete-btn:hover {
            background: #dc2626;
            transform: scale(1.15);
            opacity: 1;
        }
        .image-item .delete-btn i {
            font-size: 12px;
        }

        .image-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1.5rem;
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            background: var(--input-bg);
            color: var(--text-muted);
            font-size: 0.85rem;
            text-align: center;
            min-height: 120px;
            transition: border-color 0.3s, background 0.3s;
        }
        .image-placeholder i {
            font-size: 2rem;
            opacity: 0.4;
        }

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
        .file-input-wrapper .file-label i {
            font-size: 0.9rem;
        }
        .file-input-wrapper .file-name {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            transition: background 0.2s, transform 0.15s, border-color 0.2s;
            margin-bottom: 24px;
            width: fit-content;
        }
        .back-link:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
            transform: translateX(-4px);
        }

        /* ─── Modal ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 100;
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 28px 32px;
            max-width: 680px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 64px rgba(0,0,0,0.2);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn {
            0% { opacity: 0; transform: scale(0.92) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-box .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-box .modal-header h3 {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .modal-box .modal-header .modal-close {
            font-size: 1.5rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s, transform 0.2s;
        }
        .modal-box .modal-header .modal-close:hover {
            color: var(--text-primary);
            transform: rotate(90deg);
        }
        .modal-box .modal-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .modal-box .modal-body .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .modal-box .modal-body .form-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-secondary);
        }
        .modal-box .modal-body .form-group input {
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }
        .modal-box .modal-body .form-group input:focus {
            border-color: #1599d3;
            box-shadow: 0 0 0 3px rgba(21,153,211,0.10);
            outline: none;
        }
        .category-manager {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
        }
        .category-manager-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .category-manager-title h4 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .category-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 260px;
            overflow-y: auto;
        }
        .category-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background: var(--bg-body);
        }
        .category-row-name {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--text-primary);
        }
        .category-row-meta {
            margin-top: 2px;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--text-muted);
        }
        .btn-delete-category {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 82px;
            height: 34px;
            border: 0;
            border-radius: 10px;
            background: #fee2e2;
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 800;
            cursor: pointer;
        }
        .btn-delete-category:disabled {
            background: #eef2f7;
            color: var(--text-muted);
            cursor: not-allowed;
        }
        .category-empty {
            padding: 12px;
            border: 1px dashed var(--border-color);
            border-radius: 12px;
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }
        .modal-box .modal-footer {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            justify-content: flex-end;
        }

        /* ─── Responsive ─── */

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
        }

            .sidebar-overlay { display: none !important; }
            .menu-trigger { display: none !important; }
        }
        @media (max-width: 768px) {
            .content-body { padding: 16px; }
            .form-grid { grid-template-columns: 1fr; gap: 16px; padding: 16px; }
            .form-grid .full-width { grid-column: 1; }
            .topbar-title .badge-dash { display: none; }
            .topbar-title h1 { font-size: 1rem; }
            .form-actions { flex-direction: column; }
            .form-actions .btn-primary, .form-actions .btn-secondary { justify-content: center; width: 100%; }
            .card-header { flex-direction: column; align-items: stretch; }
            .form-group .input-wrapper { flex-wrap: wrap; }
            .form-group .input-wrapper .btn-add-category { width: 100%; justify-content: center; }
            .modal-box { padding: 20px; }
            .image-gallery { grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); }
        }
        @media (max-width: 480px) {
            .topbar { flex-wrap: wrap; gap: 8px; }
            .topbar-actions { gap: 2px; }
        }

        .form-card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .back-link { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .form-card, .back-link { animation: none; opacity: 1; }
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-body); }
        ::-webkit-scrollbar-thumb { background: var(--text-muted); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-secondary); }
</style>
@endpush

@section('content')
@php
        try {
            $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        } catch (\Exception $e) {
            $unreadMessagesCount = 0;
        }
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $oldImages = $article->imagePaths() ?? [];
        $imageUrlFor = function (string $path) {
            if (str_starts_with($path, 'http')) {
                return $path;
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        };
    @endphp



                <!-- Alert Errors -->
                @if ($errors->any())
                    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> Data belum tersimpan. Cek lagi field wajib dan format gambar.</div>
                @endif

                <!-- FORM CARD -->
                <div class="form-card" id="formCard">
                    <div class="card-header">
                        <div>
                            <h2><i class="fas fa-edit" style="color:#1599d3;margin-right:8px;"></i> {{ $article->name }}</h2>
                            <span class="sub">{{ $article->inventory_code }}</span>
                        </div>
                    </div>

                    <form action="/admin/inventaris/{{ $article->slug }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <div class="form-grid">
                            <!-- Kode Inventaris -->
                            <div class="form-group">
                                <label for="inventory_code"><i class="fas fa-barcode"></i> Kode Inventaris</label>
                                <div class="input-wrapper">
                                    <input type="text" id="inventory_code" name="inventory_code" value="{{ old('inventory_code', $article->inventory_code) }}" required>
                                    <button type="button" class="toggle-visibility" data-toggle="inventory_code"><i class="fas fa-eye"></i></button>
                                </div>
                                @error('inventory_code') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label for="name"><i class="fas fa-tag"></i> Nama Barang</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $article->name) }}" required>
                                @error('name') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kategori + Tambah Kategori -->
                            <div class="form-group">
                                <label for="category"><i class="fas fa-folder"></i> Kategori</label>
                                <div class="input-wrapper">
                                    <select id="category" name="category" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category }}" @selected(old('category', $article->category) === $category)>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn-add-category" id="openModalBtn"><i class="fas fa-plus"></i> Tambah</button>
                                </div>
                                @error('category') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Jumlah -->
                            <div class="form-group">
                                <label for="quantity"><i class="fas fa-hashtag"></i> Jumlah</label>
                                <input type="number" id="quantity" name="quantity" min="0" value="{{ old('quantity', $article->quantity) }}" required>
                                @error('quantity') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kondisi -->
                            <div class="form-group">
                                <label for="condition"><i class="fas fa-clipboard-list"></i> Kondisi</label>
                                <input type="text" id="condition" name="condition" value="{{ old('condition', $article->condition) }}" required>
                                @error('condition') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Lokasi -->
                            <div class="form-group">
                                <label for="location"><i class="fas fa-map-pin"></i> Lokasi</label>
                                <input type="text" id="location" name="location" value="{{ old('location', $article->location) }}">
                                @error('location') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tanggal Pengadaan -->
                            <div class="form-group">
                                <label for="procurement_date"><i class="fas fa-calendar-alt"></i> Tanggal Pengadaan</label>
                                <input type="date" id="procurement_date" name="procurement_date" value="{{ old('procurement_date', optional($article->procurement_date)->format('Y-m-d')) }}">
                                @error('procurement_date') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- ─── STATUS (DIPERBAIKI dengan wrapper) ─── -->
                            <div class="form-group">
                                <label for="status"><i class="fas fa-circle"></i> Status</label>
                                <div class="input-wrapper">
                                    <select id="status" name="status">
                                        <option value="tersedia" @selected(old('status', $article->status) === 'tersedia')>Tersedia</option>
                                        <option value="digunakan" @selected(old('status', $article->status) === 'digunakan')>Digunakan</option>
                                        <option value="perbaikan" @selected(old('status', $article->status) === 'perbaikan')>Perbaikan</option>
                                        <option value="hilang" @selected(old('status', $article->status) === 'hilang')>Hilang</option>
                                        <option value="tidak_aktif" @selected(old('status', $article->status) === 'tidak_aktif')>Tidak Aktif</option>
                                    </select>
                                </div>
                                @error('status') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- ════════════════════════════════════════════════════════════ -->
                            <!-- FOTO BARANG - DESAIN BARU (SAMA DENGAN EDIT LAYANAN)    -->
                            <!-- ════════════════════════════════════════════════════════════ -->
                            <div class="form-group full-width">
                                <label for="image"><i class="fas fa-image"></i> Foto Barang</label>

                                <!-- Preview Grid dengan tombol hapus -->
                                @if (count($oldImages) > 0)
                                    <div class="image-gallery" id="imageGallery">
                                        @foreach ($oldImages as $index => $path)
                                            @php
                                                $imageUrl = $imageUrlFor($path);
                                            @endphp
                                            <div class="image-item" data-path="{{ $path }}">
                                                <img src="{{ $imageUrl }}" alt="{{ $article->name }} gambar {{ $loop->iteration }}">
                                                <button type="button" class="delete-btn" data-image-path="{{ $path }}" onclick="removeImage(this)" aria-label="Hapus gambar">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="image-placeholder" id="imagePlaceholder">
                                        <i class="fas fa-image"></i>
                                        <span>Belum ada gambar</span>
                                    </div>
                                @endif

                                <!-- Container untuk hidden input gambar yang dihapus via JS -->
                                <div id="deletedImagesContainer"></div>
                                <div id="newImageGalleryContainer"></div>

                                <!-- Custom File Input (tanpa "No file chosen") -->
                                <div class="file-input-wrapper" style="margin-top:0.75rem;">
                                    <label for="imageUpload" class="file-label" id="fileLabel">
                                        <i class="fas fa-upload"></i> Pilih Gambar
                                    </label>
                                    <input type="file" name="image[]" id="imageUpload" accept="image/*" multiple>
                                    <span class="file-name" id="fileNames">Tidak ada file dipilih</span>
                                </div>
                                <span class="helper-text">Kosongkan jika tidak ingin menambah gambar. Jika diisi, gambar baru akan ditambahkan ke galeri yang sudah ada. Maksimal 5 gambar total.</span>
                                <span class="error-text" id="imageLimitWarning" style="display:none;">Jumlah gambar sudah mencapai batas maksimal (5). Hapus gambar lain dulu untuk menambah yang baru.</span>
                                @error('image') <span class="error-text">{{ $message }}</span> @enderror
                                @error('image.*') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Keterangan Tambahan -->
                            <div class="form-group full-width">
                                <label for="additional_notes"><i class="fas fa-pencil-alt"></i> Keterangan Tambahan</label>
                                <textarea id="additional_notes" name="additional_notes" rows="4">{{ old('additional_notes', $article->additional_notes) }}</textarea>
                                @error('additional_notes') <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            <a href="/admin/inventaris" class="btn-secondary"><i class="fas fa-times"></i> Batal</a>
                        </div>
                    </form>
                </div>



</main>
    </div>

    <!-- ─── MODAL TAMBAH KATEGORI ─── -->
    <div class="modal-overlay" id="categoryModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fas fa-folder-plus" style="color:#1599d3;margin-right:8px;"></i> Kelola Kategori</h3>
                <button type="button" class="modal-close" id="closeModalBtn"><i class="fas fa-times"></i></button>
            </div>
            <form id="addCategoryForm" action="{{ route('kategori-inventaris.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modal_category_name">Nama Kategori</label>
                        <input type="text" id="modal_category_name" name="name" placeholder="Masukkan nama kategori" required>
                    </div>
                    <div class="form-group">
                        <label for="modal_category_description">Deskripsi (Opsional)</label>
                        <input type="text" id="modal_category_description" name="description" placeholder="Deskripsi kategori">
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                        <input type="checkbox" name="is_active" value="1" checked id="modal_is_active">
                        <label for="modal_is_active" style="font-weight:600;font-size:0.85rem;color:var(--text-secondary);">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="closeModalBtn2">Batal</button>
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Kategori</button>
                </div>
            </form>

            <div class="category-manager">
                <div class="category-manager-title">
                    <h4><i class="fas fa-folder-open" style="color:#1599d3;margin-right:7px;"></i> Kategori Tersimpan</h4>
                    <span class="category-row-meta">Kategori yang dipakai item tidak bisa dihapus.</span>
                </div>
                <div class="category-list" id="categoryList"></div>
            </div>
        </div>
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
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar();
            });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', e => {
                if (e.matches && sidebar.classList.contains('open')) closeSidebar();
            });

            // ── Dropdowns ──
            const notifBtn = document.getElementById('notifBtn');
            const notifDropdown = document.getElementById('notifDropdown');
            const profileBtn = document.getElementById('profileBtn');
            const profileDropdown = document.getElementById('profileDropdown');

            function toggleDropdown(btn, dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('show');
                    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
                    if (!isOpen) dropdown.classList.add('show');
                });
            }
            if (notifBtn && notifDropdown) toggleDropdown(notifBtn, notifDropdown);
            if (profileBtn && profileDropdown) toggleDropdown(profileBtn, profileDropdown);
            document.addEventListener('click', () => {
                document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
            });

            // ── Theme Toggle ──
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;
            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            if (themeToggle && themeIcon) {
                themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                themeToggle.addEventListener('click', function() {
                    const current = html.classList.contains('dark') ? 'dark' : 'light';
                    const next = current === 'dark' ? 'light' : 'dark';
                    html.className = next;
                    localStorage.setItem('theme', next);
                    themeIcon.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                });
            }

            // ── Ikon Mata ──
            document.querySelectorAll('[data-toggle]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = document.getElementById(this.getAttribute('data-toggle'));
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                });
            });

            // ── File input: maks 5 gambar total ──
            const MAX_IMAGES = 5;
            const imageUpload = document.getElementById('imageUpload');
            const fileNamesSpan = document.getElementById('fileNames');
            const fileLabel = document.getElementById('fileLabel');
            const imageLimitWarning = document.getElementById('imageLimitWarning');
            const newGalleryContainer = document.getElementById('newImageGalleryContainer');
            let selectedFiles = [];
            let existingImageCount = document.querySelectorAll('#imageGallery .image-item').length;

            function currentTotal() {
                return existingImageCount + selectedFiles.length;
            }

            function updateLimitUI() {
                const reachedLimit = currentTotal() >= MAX_IMAGES;
                if (fileLabel) {
                    fileLabel.style.pointerEvents = reachedLimit ? 'none' : '';
                    fileLabel.style.opacity = reachedLimit ? '0.5' : '';
                }
                if (imageUpload) imageUpload.disabled = reachedLimit;
                if (imageLimitWarning) imageLimitWarning.style.display = reachedLimit ? 'block' : 'none';
            }

            function renderNewGallery(files) {
                if (!newGalleryContainer) return;

                if (!files || files.length === 0) {
                    newGalleryContainer.innerHTML = '';
                    return;
                }

                let html = '<div class="image-gallery" style="margin-top:0.75rem;">';
                Array.from(files).forEach((file, index) => {
                    const imageUrl = URL.createObjectURL(file);
                    html += `
                        <div class="image-item" data-file-index="${index}">
                            <img src="${imageUrl}" alt="Gambar baru ${index + 1}">
                            <button type="button" class="delete-btn" onclick="removePreviewImage(${index})" aria-label="Hapus gambar baru">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                });
                html += '</div>';
                newGalleryContainer.innerHTML = html;
            }

            function syncImageInput() {
                const dataTransfer = new DataTransfer();
                selectedFiles.forEach(file => dataTransfer.items.add(file));
                imageUpload.files = dataTransfer.files;
                fileNamesSpan.textContent = selectedFiles.length
                    ? selectedFiles.map(file => file.name).join(', ')
                    : 'Tidak ada file dipilih';
            }

            if (imageUpload && fileNamesSpan) {
                imageUpload.addEventListener('change', function() {
                    const incoming = Array.from(this.files);
                    const availableSlots = MAX_IMAGES - currentTotal();

                    if (availableSlots <= 0) {
                        this.value = '';
                        updateLimitUI();
                        return;
                    }

                    const toAdd = incoming.slice(0, availableSlots);
                    selectedFiles = selectedFiles.concat(toAdd);
                    syncImageInput();
                    renderNewGallery(selectedFiles);
                    updateLimitUI();
                });
            }

            window.removePreviewImage = function(index) {
                selectedFiles.splice(index, 1);
                syncImageInput();
                renderNewGallery(selectedFiles);
                updateLimitUI();
            };

            updateLimitUI();

            // ── Hapus gambar dengan tombol silang ──
            window.removeImage = function(button) {
                const container = button.closest('.image-item');
                if (container) {
                    const imagePath = button.dataset.imagePath || container.dataset.path;

                    // Hapus container dari DOM
                    container.remove();
                    existingImageCount = Math.max(0, existingImageCount - 1);

                    // Tambahkan hidden input untuk gambar yang dihapus (untuk dikirim via form)
                    const deletedContainer = document.getElementById('deletedImagesContainer');
                    if (deletedContainer && imagePath) {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'deleted_images[]';
                        hiddenInput.value = imagePath;
                        deletedContainer.appendChild(hiddenInput);
                    }

                    // Jika tidak ada gambar tersisa, tampilkan placeholder
                    const gallery = document.getElementById('imageGallery');
                    if (gallery && gallery.children.length === 0) {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'image-placeholder';
                        placeholder.id = 'imagePlaceholder';
                        placeholder.innerHTML = '<i class="fas fa-image"></i><span>Belum ada gambar</span>';
                        gallery.parentNode.insertBefore(placeholder, gallery.nextSibling);
                        gallery.remove();
                    }

                    updateLimitUI();
                }
            };
            // ── Modal Tambah Kategori ──
            const modal = document.getElementById('categoryModal');
            const openModalBtn = document.getElementById('openModalBtn');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const closeModalBtn2 = document.getElementById('closeModalBtn2');
            let categoryRecords = @json($categoryRecords);
            const categoryList = document.getElementById('categoryList');

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                }[char]));
            }

            function renderCategoryList() {
                if (!categoryList) return;

                if (!categoryRecords.length) {
                    categoryList.innerHTML = '<div class="category-empty">Belum ada kategori.</div>';
                    return;
                }

                categoryList.innerHTML = categoryRecords.map(category => {
                    const used = Number(category.items_count) > 0;
                    const meta = used ? `${category.items_count} item memakai kategori ini` : 'Belum dipakai item';
                    const safeName = escapeHtml(category.name);
                    const safeSlug = escapeHtml(category.slug);
                    const button = used
                        ? '<button type="button" class="btn-delete-category" disabled><i class="fas fa-lock"></i> Hapus</button>'
                        : `<button type="button" class="btn-delete-category" data-delete-category="${safeSlug}" data-category-name="${safeName}"><i class="fas fa-trash"></i> Hapus</button>`;

                    return `
                        <div class="category-row" data-category-row="${safeSlug}">
                            <div>
                                <div class="category-row-name">${safeName}</div>
                                <div class="category-row-meta">${meta}</div>
                            </div>
                            ${button}
                        </div>
                    `;
                }).join('');
            }

            function openModal() {
                renderCategoryList();
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = '';
                document.getElementById('addCategoryForm').reset();
                document.getElementById('modal_is_active').checked = true;
            }

            if (openModalBtn) openModalBtn.addEventListener('click', openModal);
            if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
            if (closeModalBtn2) closeModalBtn2.addEventListener('click', closeModal);
            modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('active')) closeModal(); });

            // ── AJAX Tambah Kategori ──
            const addCategoryForm = document.getElementById('addCategoryForm');
            if (addCategoryForm) {
                addCategoryForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const url = this.action;
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) return response.json().then(data => { throw new Error(data.message || 'Server error'); });
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const select = document.getElementById('category');
                            const option = document.createElement('option');
                            option.value = data.category;
                            option.textContent = data.category;
                            option.selected = true;
                            select.appendChild(option);
                            categoryRecords = categoryRecords.filter(category => category.name !== data.category);
                            categoryRecords.push({
                                name: data.category,
                                slug: data.category_slug,
                                description: formData.get('description') || null,
                                is_active: true,
                                items_count: Number(data.items_count || 0),
                            });
                            categoryRecords.sort((a, b) => a.name.localeCompare(b.name));

                            closeModal();

                            const alertBox = document.createElement('div');
                            alertBox.className = 'alert-success-category';
                            alertBox.innerHTML = `<i class="fas fa-check-circle"></i> Kategori "${data.category}" berhasil ditambahkan.`;
                            const contentBody = document.querySelector('.content-body');
                            const formCard = document.querySelector('.form-card');
                            if (contentBody && formCard) {
                                contentBody.insertBefore(alertBox, formCard);
                                setTimeout(() => alertBox.remove(), 4000);
                            }
                        } else {
                            alert('Gagal: ' + (data.message || 'Terjadi kesalahan.'));
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Terjadi kesalahan: ' + error.message);
                    });
                });
            }

            // ── Hapus Kategori dari modal ──
            if (categoryList) {
                categoryList.addEventListener('click', function(e) {
                    const button = e.target.closest('[data-delete-category]');
                    if (!button) return;

                    const slug = button.dataset.deleteCategory;
                    const name = button.dataset.categoryName;

                    if (!confirm(`Hapus kategori "${name}"?`)) return;

                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Hapus';

                    fetch(`/admin/kategori-inventaris/${slug}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: new URLSearchParams({ _method: 'DELETE' }),
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(data => {
                                throw new Error(data.message || 'Kategori gagal dihapus.');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'Kategori gagal dihapus.');

                        categoryRecords = categoryRecords.filter(category => category.slug !== slug);
                        const select = document.getElementById('category');
                        Array.from(select.options).forEach(option => {
                            if (option.value === (data.category || name)) option.remove();
                        });
                        renderCategoryList();

                        const alertBox = document.createElement('div');
                        alertBox.className = 'alert-success-category';
                        alertBox.innerHTML = `<i class="fas fa-check-circle"></i> Kategori "${data.category || name}" berhasil dihapus.`;
                        const contentBody = document.querySelector('.content-body');
                        const formCard = document.querySelector('.form-card');
                        if (contentBody && formCard) {
                            contentBody.insertBefore(alertBox, formCard);
                            setTimeout(() => alertBox.remove(), 4000);
                        }
                    })
                    .catch(error => {
                        button.disabled = false;
                        button.innerHTML = '<i class="fas fa-trash"></i> Hapus';
                        alert('Terjadi kesalahan: ' + error.message);
                    });
                });
            }

            // ── 3D Tilt effect on card ──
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
                    this.style.transform =
                        `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(3px)`;
                });
            }

        })();
    </script>
@endpush
