@extends('admin.layouts.app')

@section('title', 'Admin Tambah Inventaris - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Tambah Inventaris')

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

        /* ─── Card Form ─── */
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
        .form-card:hover {
            box-shadow: 0 12px 40px var(--shadow-color);
        }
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

        /* ─── Form ─── */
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
        .form-group input,
        .form-group textarea {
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
        .form-group input:focus,
        .form-group textarea:focus {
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

        /* ─── Alert ─── */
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

        /* ─── IMAGE GALLERY (sama seperti tambah layanan/portofolio) ─── */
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

        /* ─── FILE INPUT (Custom) ─── */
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

        /* ─── Back Link ─── */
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

        /* ─── Animasi ─── */
        .form-card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .back-link { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .form-card, .back-link { animation: none; opacity: 1; }
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-body); }
        ::-webkit-scrollbar-thumb { background: var(--text-muted); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-secondary); }
</style>
@endpush

@section('content')
@php
        // ———— FALLBACK UNTUK VARIABEL ————
        try {
            $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        } catch (\Exception $e) {
            $unreadMessagesCount = 0;
        }
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
    @endphp



                <!-- Alert Errors -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Data belum tersimpan. Cek lagi field wajib dan format gambar.
                    </div>
                @endif

                <!-- ─── FORM CARD ─── -->
                <div class="form-card" id="formCard">
                    <div class="card-header">
                        <div>
                            <h2><i class="fas fa-plus" style="color:#1599d3;margin-right:8px;"></i> Data Barang</h2>
                            <span class="sub">Isi detail barang inventaris.</span>
                        </div>
                    </div>

                    <form action="/admin/inventaris" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-grid">
                            <!-- Kode Inventaris (dengan ikon mata) -->
                            <div class="form-group">
                                <label for="inventory_code"><i class="fas fa-barcode"></i> Kode Inventaris</label>
                                <div class="input-wrapper">
                                    <input type="text" id="inventory_code" name="inventory_code" value="{{ old('inventory_code') }}" placeholder="INV-0001" required>
                                    <button type="button" class="toggle-visibility" data-toggle="inventory_code" aria-label="Tampilkan/sembunyikan kode">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('inventory_code') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label for="name"><i class="fas fa-tag"></i> Nama Barang</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama barang" required>
                                @error('name') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kategori + Tombol Tambah Kategori -->
                            <div class="form-group">
                                <label for="category"><i class="fas fa-folder"></i> Kategori</label>
                                <div class="input-wrapper">
                                    <select id="category" name="category" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn-add-category" id="openModalBtn">
                                        <i class="fas fa-plus"></i> Tambah
                                    </button>
                                </div>
                                @error('category') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Jumlah -->
                            <div class="form-group">
                                <label for="quantity"><i class="fas fa-hashtag"></i> Jumlah</label>
                                <input type="number" id="quantity" name="quantity" min="0" value="{{ old('quantity', 1) }}" required>
                                @error('quantity') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kondisi -->
                            <div class="form-group">
                                <label for="condition"><i class="fas fa-clipboard-list"></i> Kondisi</label>
                                <input type="text" id="condition" name="condition" value="{{ old('condition', 'Baik') }}" placeholder="Baik / Rusak Ringan / Rusak Berat" required>
                                @error('condition') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Lokasi -->
                            <div class="form-group">
                                <label for="location"><i class="fas fa-map-pin"></i> Lokasi</label>
                                <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Gudang / Kantor / Lapangan">
                                @error('location') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tanggal Pengadaan -->
                            <div class="form-group">
                                <label for="procurement_date"><i class="fas fa-calendar-alt"></i> Tanggal Pengadaan</label>
                                <input type="date" id="procurement_date" name="procurement_date" value="{{ old('procurement_date') }}">
                                @error('procurement_date') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- ─── STATUS (DIPERBAIKI dengan wrapper) ─── -->
                            <div class="form-group">
                                <label for="status"><i class="fas fa-circle"></i> Status</label>
                                <div class="input-wrapper">
                                    <select id="status" name="status">
                                        <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>Tersedia</option>
                                        <option value="digunakan" @selected(old('status') === 'digunakan')>Digunakan</option>
                                        <option value="perbaikan" @selected(old('status') === 'perbaikan')>Perbaikan</option>
                                        <option value="hilang" @selected(old('status') === 'hilang')>Hilang</option>
                                        <option value="tidak_aktif" @selected(old('status') === 'tidak_aktif')>Tidak Aktif</option>
                                    </select>
                                </div>
                                @error('status') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- ════════════════════════════════════════════════════════════ -->
                            <!-- FOTO BARANG - DESAIN BARU (SAMA DENGAN TAMBAH LAYANAN)   -->
                            <!-- ════════════════════════════════════════════════════════════ -->
                            <div class="form-group full-width">
                                <label for="image"><i class="fas fa-image"></i> Foto Barang</label>

                                <!-- Preview Grid (akan muncul setelah upload) -->
                                <div id="imageGalleryContainer"></div>

                                <!-- Custom File Input (tanpa "No file chosen") -->
                                <div class="file-input-wrapper" style="margin-top:0.75rem;">
                                    <label for="imageUpload" class="file-label" id="fileLabel">
                                        <i class="fas fa-upload"></i> Pilih Gambar
                                    </label>
                                    <input type="file" name="image[]" id="imageUpload" accept="image/*" multiple>
                                    <span class="file-name" id="fileNames">Tidak ada file dipilih</span>
                                </div>
                                <span class="helper-text">Bisa pilih lebih dari satu gambar sekaligus. Gambar pertama akan menjadi cover. Maksimal 5 gambar.</span>
                                <span class="error-text" id="imageLimitWarning" style="display:none;">Jumlah gambar sudah mencapai batas maksimal (5). Hapus gambar lain dulu untuk menambah yang baru.</span>
                                @error('image') <span class="error-text">{{ $message }}</span> @enderror
                                @error('image.*') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <!-- Keterangan Tambahan (full width) -->
                            <div class="form-group full-width">
                                <label for="additional_notes"><i class="fas fa-pencil-alt"></i> Keterangan Tambahan</label>
                                <textarea id="additional_notes" name="additional_notes" rows="4" placeholder="Catatan kondisi, penggunaan, nomor seri, atau informasi tambahan lain.">{{ old('additional_notes') }}</textarea>
                                @error('additional_notes') <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Simpan Inventaris
                            </button>
                            <a href="/admin/inventaris" class="btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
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

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar();
            });

            const mq = window.matchMedia('(min-width: 1024px)');
            mq.addEventListener('change', function(e) {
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

            // ── Theme Toggle ──
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;

            const savedTheme = localStorage.getItem('theme') || 'light';
            html.className = savedTheme;
            updateIcon(savedTheme);

            themeToggle.addEventListener('click', function() {
                const current = html.classList.contains('dark') ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                html.className = next;
                localStorage.setItem('theme', next);
                updateIcon(next);
            });

            function updateIcon(theme) {
                themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }

            // ── Ikon Mata (Show/Hide untuk Kode Inventaris) ──
            const toggleButtons = document.querySelectorAll('[data-toggle]');
            toggleButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-toggle');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                });
            });

            // ── File input: tampilkan nama file ──
            const imageUpload = document.getElementById('imageUpload');
            const fileNamesSpan = document.getElementById('fileNames');
            const galleryContainer = document.getElementById('imageGalleryContainer');

            function renderGallery(files) {
                if (!galleryContainer) return;
                if (!files || files.length === 0) {
                    galleryContainer.innerHTML = `
                        <div class="image-placeholder">
                            <i class="fas fa-image"></i>
                            <span>Belum ada gambar</span>
                        </div>
                    `;
                    return;
                }

                let html = '<div class="image-gallery">';
                Array.from(files).forEach((file, index) => {
                    const imageUrl = URL.createObjectURL(file);
                    html += `
                        <div class="image-item" data-file-index="${index}">
                            <img src="${imageUrl}" alt="Gambar ${index + 1}">
                            <button type="button" class="delete-btn" onclick="removePreviewImage(${index})" aria-label="Hapus gambar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                });
                html += '</div>';
                galleryContainer.innerHTML = html;
            }

        // Store file references for removal
        const MAX_IMAGES = 5;
        const fileLabel = document.getElementById('fileLabel');
        const imageLimitWarning = document.getElementById('imageLimitWarning');
        let selectedFiles = [];

        function updateLimitUI() {
            const reachedLimit = selectedFiles.length >= MAX_IMAGES;
            if (fileLabel) {
                fileLabel.style.pointerEvents = reachedLimit ? 'none' : '';
                fileLabel.style.opacity = reachedLimit ? '0.5' : '';
            }
            if (imageUpload) imageUpload.disabled = reachedLimit;
            if (imageLimitWarning) imageLimitWarning.style.display = reachedLimit ? 'block' : 'none';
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
                const availableSlots = MAX_IMAGES - selectedFiles.length;

                if (availableSlots <= 0) {
                    this.value = '';
                    updateLimitUI();
                    return;
                }

                const toAdd = incoming.slice(0, availableSlots);
                selectedFiles = selectedFiles.concat(toAdd);
                syncImageInput();
                renderGallery(selectedFiles);
                updateLimitUI();
            });
        }

        // ── Hapus gambar dari preview (tanpa mereset input) ──
        window.removePreviewImage = function(index) {
            selectedFiles.splice(index, 1);
            syncImageInput();
            renderGallery(selectedFiles);
            updateLimitUI();
        };

        updateLimitUI();

            // ── MODAL TAMBAH KATEGORI ──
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
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
            });

            // ── AJAX Submit Form Kategori ──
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
                        if (!response.ok) {
                            return response.json().then(data => {
                                throw new Error(data.message || 'Terjadi kesalahan server.');
                            });
                        }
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
