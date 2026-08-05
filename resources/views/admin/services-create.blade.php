@extends('admin.layouts.app')

@section('title', 'Admin Tambah Layanan - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Tambah Layanan')

@push('styles')
<style>
/* ─── Card ─── */
        .card { background: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); box-shadow: var(--card-shadow); overflow: hidden; transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.08s ease-out; transform-style: preserve-3d; perspective: 800px; will-change: transform; }
        @media (min-width: 1025px) and (pointer: fine) { .card:hover { box-shadow: 0 16px 40px var(--shadow-color); } }
        .card-header { padding: 16px 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .card-header h2 { font-size: 1.05rem; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 8px; }
        .card-header h2 i { color: #1599d3; }
        .card-header .subtitle { font-size: 0.8rem; color: var(--text-muted); }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 0.5rem 1.2rem; border-radius: 100px; border: 1px solid var(--border-color); background: transparent; font-size: 0.8rem; font-weight: 700; color: var(--text-secondary); text-decoration: none; transition: all 0.3s ease; margin-bottom: 1.25rem; }
        .btn-back:hover { background: var(--hover-bg); color: var(--text-primary); transform: translateX(-3px); }

        /* ─── Form ─── */
        .form-grid { display: grid; gap: 1.25rem; padding: 24px; }
        .form-group { display: flex; flex-direction: column; gap: 0.3rem; }
        .form-group label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-secondary); display: flex; align-items: center; gap: 0.4rem; }
        .form-group label i { color: #1599d3; font-size: 0.7rem; width: 1.2rem; }
        .form-group .required { color: #ef4444; margin-left: 2px; }

        .input-wrap { position: relative; border-radius: var(--radius); background: var(--input-bg); border: 1px solid var(--border-color); transition: all 0.3s ease; overflow: hidden; }
        .input-wrap:focus-within { border-color: #1599d3; background: var(--bg-card); box-shadow: 0 0 0 4px rgba(21,153,211,0.06); }
        .input-wrap input, .input-wrap select, .input-wrap textarea { width: 100%; padding: 0.75rem 1rem; background: transparent; border: none; outline: none; font-size: 0.92rem; font-weight: 500; color: var(--text-primary); font-family: inherit; resize: vertical; }
        .input-wrap textarea { min-height: 80px; }
        .input-wrap select { appearance: none; cursor: pointer; }
        .input-wrap select option { background: var(--bg-card); color: var(--text-primary); }
        .input-wrap input::placeholder, .input-wrap textarea::placeholder { color: var(--text-muted); font-weight: 400; font-size: 0.85rem; }

        .checkbox-group { display: flex; align-items: center; gap: 10px; padding: 4px 0; }
        .checkbox-group input[type="checkbox"] { width: 18px; height: 18px; accent-color: #1599d3; cursor: pointer; }
        .checkbox-group label { font-size: 0.85rem; font-weight: 600; color: var(--text-primary); cursor: pointer; }

        /* ─── FILE INPUT (Custom, tanpa "No file chosen") ─── */
        .file-input-wrapper { position: relative; display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
        .file-input-wrapper input[type="file"] { position: absolute; opacity: 0; width: 0.1px; height: 0.1px; overflow: hidden; z-index: -1; }
        .file-input-wrapper .file-label { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.2rem; border-radius: 100px; background: rgba(21,153,211,0.08); color: #1599d3; font-weight: 700; font-size: 0.8rem; cursor: pointer; transition: all 0.3s ease; border: 1px solid transparent; }
        .file-input-wrapper .file-label:hover { background: rgba(21,153,211,0.16); transform: scale(1.02); }
        .file-input-wrapper .file-label i { font-size: 0.9rem; }
        .file-input-wrapper .file-name { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        /* ─── IMAGE GALLERY (Preview setelah upload) ─── */
        .image-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 0.75rem; margin-bottom: 0.75rem; }
        .image-item { position: relative; aspect-ratio: 4 / 3; border-radius: var(--radius); border: 1px solid var(--border-color); overflow: hidden; background: var(--bg-body); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .image-item:hover { transform: scale(1.02); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .image-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .image-item .remove-btn { position: absolute; top: 6px; right: 6px; width: 28px; height: 28px; border-radius: 50%; background: rgba(239, 68, 68, 0.9); color: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; transition: all 0.2s ease; z-index: 2; opacity: 0.8; }
        .image-item .remove-btn:hover { background: #dc2626; transform: scale(1.15); opacity: 1; }
        .image-item .remove-btn i { font-size: 12px; }
        .image-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; padding: 1.5rem; border: 2px dashed var(--border-color); border-radius: var(--radius); background: var(--input-bg); color: var(--text-muted); font-size: 0.85rem; text-align: center; min-height: 120px; transition: border-color 0.3s, background 0.3s; }
        .image-placeholder i { font-size: 2rem; opacity: 0.4; }

        /* ─── PDF Preview ─── */
        .pdf-preview { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1rem; border-radius: var(--radius); border: 1px solid var(--border-color); background: var(--input-bg); transition: all 0.3s ease; }
        .pdf-preview:hover { border-color: #1599d3; background: var(--bg-card); }
        .pdf-preview i { font-size: 1.8rem; color: #dc2626; }
        .pdf-preview .pdf-info { flex: 1; }
        .pdf-preview .pdf-info .pdf-name { font-weight: 600; color: var(--text-primary); }
        .pdf-preview .pdf-info .pdf-size { font-size: 0.75rem; color: var(--text-muted); }

        .btn-group { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.6rem; padding: 0.7rem 1.6rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 700; border: none; cursor: pointer; transition: all 0.3s ease; font-family: inherit; text-decoration: none; }
        .btn:active { transform: scale(0.97); }
        .btn-primary { background: #07113d; color: #fff; }
        .btn-primary:hover { background: #1599d3; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(21,153,211,0.25); }
        .btn-outline { background: transparent; color: var(--text-secondary); border: 1px solid var(--border-color); }
        .btn-outline:hover { background: var(--hover-bg); color: var(--text-primary); }

        .alert-error { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.25rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 600; background: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.12); color: #b91c1c; margin-bottom: 1.25rem; }
        .alert-error i { color: #ef4444; }
        .error-text { font-size: 0.75rem; font-weight: 700; color: #ef4444; margin-top: 0.2rem; }

        .theme-toggle { background: none; border: none; font-size: 1.15rem; cursor: pointer; color: var(--text-secondary); transition: color 0.2s, transform 0.2s; padding: 6px 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .theme-toggle:hover { color: var(--text-primary); background: var(--hover-bg); }
        .theme-toggle:active { transform: scale(0.9); }

        /* ─── Responsive ─── */
         .sidebar.open { transform: translateX(0); } .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: 40; backdrop-filter: blur(4px); } .sidebar-overlay.active { display: block; } .menu-trigger { display: flex; } .topbar { padding: 12px 16px; } .topbar-title h1 { font-size: 1.2rem; } .content-body { padding: 16px; } }
        @media (max-width: 640px) { .content-body { padding: 12px; } .topbar-title .badge-dash { display: none; } .topbar-title h1 { font-size: 1rem; } .card-header { flex-direction: column; align-items: stretch; } .card-header h2 { font-size: 0.95rem; } .form-grid { padding: 16px; gap: 1rem; } .btn-group { flex-direction: column; } .btn-group .btn { width: 100%; justify-content: center; } .image-gallery { grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); } .file-input-wrapper { flex-direction: column; align-items: stretch; } }
         .sidebar-overlay { display: none !important; } .menu-trigger { display: none !important; } }

        .card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .btn-back { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp { 0% { opacity: 0; transform: translateY(12px); } 100% { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { .card, .btn-back { animation: none; opacity: 1; } }
</style>
@endpush

@section('content')
@php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
    @endphp


                @if ($errors->any())
                    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> Data belum tersimpan. Cek lagi field wajib dan format gambar.</div>
                @endif

                <div class="card" id="formCard">
                    <div class="card-header">
                        <h2><i class="fas fa-plus-circle"></i> Tambah Layanan</h2>
                        <span class="subtitle">Layanan yang dipublish otomatis tampil di halaman publik.</span>
                    </div>

                    <form action="/admin/layanan" method="POST" enctype="multipart/form-data" class="form-grid">
                        @csrf

                        <!-- Jenis Layanan + Kode -->
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Jenis Layanan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <select name="type" required>
                                    <option value="construction" @selected(old('type') === 'construction')>Konstruksi</option>
                                    <option value="non_construction" @selected(old('type') === 'non_construction')>Non-Konstruksi</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-barcode"></i> Kode</label>
                            <div class="input-wrap">
                                <input name="code" value="{{ old('code') }}" placeholder="Contoh: RK001">
                            </div>
                        </div>

                        <!-- Masa Berlaku & Penerbit -->
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Masa Berlaku</label>
                            <div class="input-wrap">
                                <input type="text" name="masa_berlaku" value="{{ old('masa_berlaku') }}" placeholder="Contoh: 5 tahun">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-building"></i> Penerbit</label>
                            <div class="input-wrap">
                                <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Contoh: LPJK">
                            </div>
                        </div>

                        <!-- Nama Layanan -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-heading"></i> Nama Layanan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="title" value="{{ old('title') }}" placeholder="Contoh: Jasa Rekayasa Transportasi" required>
                            </div>
                            @error('title') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Ringkasan -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Ringkasan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <textarea name="summary" rows="3" placeholder="Deskripsi singkat layanan." required>{{ old('summary') }}</textarea>
                            </div>
                            @error('summary') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Detail Poin -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-list-ul"></i> Detail Poin Layanan</label>
                            <div class="input-wrap">
                                <textarea name="items" rows="5" placeholder="Tulis satu poin per baris.">{{ old('items') }}</textarea>
                            </div>
                        </div>

                        <!-- ════════════════════════════════════════════════════════════ -->
                        <!-- BAGIAN GAMBAR - Desain Baru                                -->
                        <!-- ════════════════════════════════════════════════════════════ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-image"></i> Galeri Gambar</label>

                            <!-- Preview gambar yang baru diupload (akan muncul via JS) -->
                            <div class="image-gallery" id="imageGallery"></div>
                            <div class="image-placeholder" id="imagePlaceholder">
                                <i class="fas fa-image"></i>
                                <span>Belum ada gambar dipilih</span>
                            </div>

                            <div class="file-input-wrapper" style="margin-top:0.5rem;">
                                <label for="imageUpload" class="file-label">
                                    <i class="fas fa-upload"></i> Pilih Gambar
                                </label>
                                <input type="file" name="image[]" id="imageUpload" accept="image/*" multiple>
                                <span class="file-name" id="fileNames">Tidak ada file dipilih</span>
                            </div>
                            <span style="font-size:0.7rem;color:var(--text-muted);">Untuk Jasa Survei, pilih semua foto dokumentasi yang ingin ditampilkan di galeri. Tidak ada batas jumlah dari form.</span>
                            @error('image') <span class="error-text">{{ $message }}</span> @enderror
                            @error('image.*') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- ════════════════════════════════════════════════════════════ -->
                        <!-- BAGIAN PDF - Desain Baru                                  -->
                        <!-- ════════════════════════════════════════════════════════════ -->
                        {{-- <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-file-pdf"></i> Dokumen PDF</label>

                            <!-- Preview PDF (akan muncul setelah upload) -->
                            <div id="pdfPreviewContainer"></div>

                            <div class="file-input-wrapper" style="margin-top:0.5rem;">
                                <label for="pdfUpload" class="file-label">
                                    <i class="fas fa-upload"></i> Pilih PDF
                                </label>
                                <input type="file" name="pdf" id="pdfUpload" accept="application/pdf,.pdf">
                                <span class="file-name" id="pdfFileName">Tidak ada file dipilih</span>
                            </div>
                            <span style="font-size:0.7rem;color:var(--text-muted);">PDF ini akan tampil di halaman Legalitas melalui tombol Lihat PDF.</span>
                            @error('pdf') <span class="error-text">{{ $message }}</span> @enderror
                        </div> --}}

                        <!-- Checkbox Publish -->
                        <div class="checkbox-group" style="grid-column:1/-1;">
                            <input type="checkbox" name="is_published" value="1" checked id="publishCheck">
                            <label for="publishCheck">Tampilkan di website</label>
                        </div>

                        <!-- Tombol -->
                        <div class="btn-group" style="grid-column:1/-1;padding-top:0.25rem;">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Layanan</button>
                            <a href="/admin/layanan" class="btn btn-outline"><i class="fas fa-times"></i> Batal</a>
                        </div>
                    </form>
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
            function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.style.overflow = ''; }
            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar(); });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { if (e.matches && sidebar.classList.contains('open')) closeSidebar(); });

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
            document.addEventListener('click', () => { document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show')); });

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

            // ── File input: tampilkan nama file ──
            const imageUpload = document.getElementById('imageUpload');
            const fileNamesSpan = document.getElementById('fileNames');
            const imageGallery = document.getElementById('imageGallery');
            const imagePlaceholder = document.getElementById('imagePlaceholder');
            let selectedFiles = [];

            function syncImageInput() {
                const dataTransfer = new DataTransfer();
                selectedFiles.forEach(file => dataTransfer.items.add(file));
                imageUpload.files = dataTransfer.files;
                fileNamesSpan.textContent = selectedFiles.length
                    ? selectedFiles.map(file => file.name).join(', ')
                    : 'Tidak ada file dipilih';
            }

            function renderImageGallery() {
                if (!imageGallery || !imagePlaceholder) return;

                imageGallery.innerHTML = '';
                imagePlaceholder.style.display = selectedFiles.length ? 'none' : 'flex';

                selectedFiles.forEach((file, index) => {
                    const item = document.createElement('div');
                    item.className = 'image-item';
                    item.innerHTML = `
                        <img src="${URL.createObjectURL(file)}" alt="Gambar ${index + 1}">
                        <button type="button" class="remove-btn" onclick="removePreviewImage(${index})" aria-label="Hapus gambar">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    imageGallery.appendChild(item);
                });
            }

            window.removePreviewImage = function(index) {
                selectedFiles.splice(index, 1);
                syncImageInput();
                renderImageGallery();
            };

            if (imageUpload && fileNamesSpan) {
                imageUpload.addEventListener('change', function() {
                    selectedFiles = selectedFiles.concat(Array.from(this.files));
                    syncImageInput();
                    renderImageGallery();
                });
            }

            const pdfUpload = document.getElementById('pdfUpload');
            const pdfFileNameSpan = document.getElementById('pdfFileName');
            const pdfPreviewContainer = document.getElementById('pdfPreviewContainer');

            if (pdfUpload && pdfFileNameSpan) {
                pdfUpload.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        const file = this.files[0];
                        pdfFileNameSpan.textContent = file.name;

                        // Preview PDF
                        if (pdfPreviewContainer) {
                            const size = (file.size / 1024).toFixed(1);
                            pdfPreviewContainer.innerHTML = `
                                <div class="pdf-preview">
                                    <i class="fas fa-file-pdf"></i>
                                    <div class="pdf-info">
                                        <div class="pdf-name">${file.name}</div>
                                        <div class="pdf-size">${size} KB</div>
                                    </div>
                                    <button type="button" class="btn btn-outline" style="padding:0.2rem 0.8rem;font-size:0.75rem;" onclick="this.closest('.pdf-preview').remove(); document.getElementById('pdfUpload').value = ''; document.getElementById('pdfFileName').textContent = 'Tidak ada file dipilih';">
                                        <i class="fas fa-times"></i> Hapus
                                    </button>
                                </div>
                            `;
                        }
                    } else {
                        pdfFileNameSpan.textContent = 'Tidak ada file dipilih';
                        if (pdfPreviewContainer) pdfPreviewContainer.innerHTML = '';
                    }
                });
            }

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
        })();
    </script>
@endpush