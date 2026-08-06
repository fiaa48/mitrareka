@extends('admin.layouts.app')

@section('title', 'Admin Edit Portofolio - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Edit Portofolio')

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

        .checkbox-inline { display: flex; flex-wrap: wrap; gap: 1.5rem; padding: 4px 0; }
        .checkbox-inline label { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 600; color: var(--text-primary); cursor: pointer; }
        .checkbox-inline input[type="checkbox"] { width: 18px; height: 18px; accent-color: #1599d3; cursor: pointer; }

        /* ─── FILE INPUT (custom, tanpa "No file chosen") ─── */
        .file-input-wrapper { position: relative; display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
        .file-input-wrapper input[type="file"] { position: absolute; opacity: 0; width: 0.1px; height: 0.1px; overflow: hidden; z-index: -1; }
        .file-input-wrapper .file-label { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.2rem; border-radius: 100px; background: rgba(21,153,211,0.08); color: #1599d3; font-weight: 700; font-size: 0.8rem; cursor: pointer; transition: all 0.3s ease; border: 1px solid transparent; }
        .file-input-wrapper .file-label:hover { background: rgba(21,153,211,0.16); transform: scale(1.02); }
        .file-input-wrapper .file-label i { font-size: 0.9rem; }
        .file-input-wrapper .file-name { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        /* ─── Image Preview ─── */
        .image-preview {
            max-height: 200px;
            width: 100%;
            object-fit: cover;
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            margin-bottom: 0.75rem;
            background: var(--bg-body);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .image-preview:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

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

        /* ─── Animasi ─── */
        .card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .btn-back { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp { 0% { opacity: 0; transform: translateY(12px); } 100% { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { .card, .btn-back { animation: none; opacity: 1; } }

        /* ─── 3D hover effect pada card ─── */
        .card {
            transition: transform 0.08s ease-out, box-shadow 0.3s ease;
            transform-style: preserve-3d;
            perspective: 800px;
            will-change: transform;
        }
        @media (min-width: 1025px) and (pointer: fine) {
            .card:hover {
                box-shadow: 0 16px 40px var(--shadow-color);
            }
        }
</style>
@endpush

@section('content')
@php
        $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
        $adminProfile = \App\Models\AdminProfile::current();
        $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $project = $portfolioProject;
    @endphp



                {{-- <!-- Back Button (diaktifkan) -->
                <a href="/admin/portfolio" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Portofolio
                </a> --}}

                <!-- Alert Errors -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Data belum tersimpan. Cek lagi field yang wajib diisi dan format gambar.
                    </div>
                @endif

                <!-- Form Card -->
                <div class="card" id="formCard">
                    <div class="card-header">
                        <h2><i class="fas fa-edit"></i> Edit Portofolio</h2>
                        <span class="subtitle">Perubahan akan langsung memengaruhi halaman publik jika statusnya ditampilkan.</span>
                    </div>

                    <form action="/admin/portfolio/{{ $project->id }}" method="POST" enctype="multipart/form-data" class="form-grid">
                        @csrf
                        @method('PUT')

                        <!-- 2 kolom: Nama Project + Kategori -->
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Nama Project <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="title" value="{{ old('title', $project->title) }}" placeholder="Nama project" required>
                            </div>
                            @error('title') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Kategori Bidang <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="category" value="{{ old('category', $project->category) }}" placeholder="Misal: Konstruksi" required>
                            </div>
                            @error('category') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Klien, provinsi, dan lokasi detail -->
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Klien</label>
                            <div class="input-wrap">
                                <input name="client" value="{{ old('client', $project->client) }}" placeholder="Nama klien">
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-map"></i> Provinsi</label>
                            <div class="input-wrap">
                                <select name="province">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province }}" @selected(old('province', $project->provinceName()) === $province)>{{ $province }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('province') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Lokasi</label>
                            <div class="input-wrap">
                                <input name="location" value="{{ old('location', $project->location) }}" placeholder="Kota / kabupaten / wilayah">
                            </div>
                        </div>

                        <!-- 2 kolom: Tahun + Urutan (sort_order di-comment) -->
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Tahun</label>
                            <div class="input-wrap">
                                <input name="year" value="{{ old('year', $project->year) }}" placeholder="Tahun pengerjaan" type="number" min="1900" max="2099">
                            </div>
                        </div>

                        <!-- Deskripsi (full-width) -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Deskripsi Project <span class="required">*</span></label>
                            <div class="input-wrap">
                                <textarea name="description" rows="5" placeholder="Deskripsi lengkap project" required>{{ old('description', $project->description) }}</textarea>
                            </div>
                            @error('description') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- ════════════════════════════════════════════════════════════ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-image"></i> Foto Latar Detail</label>
                            @if ($project->coverImageUrl())
                                <div style="display:flex;align-items:center;gap:12px;margin:0 0 10px;"><img src="{{ $project->coverImageUrl() }}" alt="Foto latar saat ini" style="width:120px;height:76px;object-fit:cover;border-radius:8px"><label style="font-size:.8rem"><input type="checkbox" name="remove_cover_image" value="1"> Hapus foto latar</label></div>
                            @endif
                            <div class="input-wrap"><input type="file" name="cover_image" accept="image/*"></div>
                            <small style="display:block;margin-top:8px;color:var(--text-muted)">Unggah foto baru untuk mengganti foto utama detail di halaman website.</small>
                            @error('cover_image') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- BAGIAN GAMBAR - DESAIN BARU                              -->
                        <!-- ════════════════════════════════════════════════════════════ -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-images"></i> Galeri Project <span id="galleryCount" style="margin-left:auto">{{ count($project->imagePaths()) }}/5</span></label>

                            <!-- Preview gambar yang sudah ada -->
                            <div id="galleryPreview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin-bottom:12px;">
                                @foreach ($project->imageUrls() as $index => $url)
                                    <div class="gallery-photo" style="position:relative;border:1px solid var(--border-color);border-radius:10px;overflow:hidden;background:#fff"><img src="{{ $url }}" alt="{{ $project->title }} {{ $index + 1 }}" style="width:100%;height:100px;object-fit:cover;display:block"><input class="delete-photo" type="checkbox" name="deleted_images[]" value="{{ $project->imagePaths()[$index] }}" hidden><button class="remove-gallery-image" type="button" aria-label="Hapus gambar {{ $index + 1 }}" style="position:absolute;top:6px;right:6px;width:28px;height:28px;border:0;border-radius:50%;background:#dc2626;color:#fff;box-shadow:0 2px 7px #0005;cursor:pointer"><i class="fas fa-times"></i></button></div>
                                @endforeach
                            </div>

                            <!-- Upload gambar (custom, tanpa "No file chosen") -->
                            <div class="file-input-wrapper">
                                <label for="imageUpload" class="file-label">
                                    <i class="fas fa-upload"></i> Tambah Gambar
                                </label>
                                <input type="file" name="images[]" id="imageUpload" accept="image/*" multiple>
                                <span class="file-name" id="fileNames">Maksimal 5 gambar</span>
                            </div>
                            <span style="font-size:0.7rem;color:var(--text-muted);">Hapus gambar lama untuk menambah gambar saat batas maksimal tercapai.</span>
                            @error('images') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <!-- Checkbox: Tampilkan + Unggulan (full-width) -->
                        <div class="checkbox-inline" style="grid-column:1/-1;">
                            <label>
                                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))>
                                Tampilkan di website
                            </label>
                            <label>
                                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                                Jadikan unggulan
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="btn-group" style="grid-column:1/-1;padding-top:0.25rem;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="/admin/portfolio" class="btn btn-outline">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>

                    </form>
                </div>

            

</main>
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
            if (imageUpload && fileNamesSpan) {
                imageUpload.addEventListener('change', function() {
                    const existing={{ count($project->imagePaths()) }}-[...document.querySelectorAll('.delete-photo:checked')].length;
                    const files=[...this.files].slice(0, Math.max(0, 5-existing));
                    if(files.length < this.files.length) alert('Batas maksimal upload adalah 5 gambar.');
                    const transfer=new DataTransfer(); files.forEach(file=>transfer.items.add(file)); this.files=transfer.files;
                    fileNamesSpan.textContent = files.length ? files.length+' gambar dipilih' : 'Maksimal 5 gambar';
                    document.querySelectorAll('.new-photo').forEach(el=>el.remove());
                    files.forEach(file=>{const img=document.createElement('img');img.className='new-photo';img.src=URL.createObjectURL(file);img.alt='Preview gambar baru';img.style.cssText='width:120px;height:100px;object-fit:cover;border-radius:10px;border:1px solid var(--border-color)';document.getElementById('galleryPreview').appendChild(img);});
                });
            }

            document.querySelectorAll('.remove-gallery-image').forEach(function(button) {
                button.addEventListener('click', function() {
                    const photo = this.closest('.gallery-photo');
                    photo.querySelector('.delete-photo').checked = true;
                    photo.style.display = 'none';
                    const remaining = document.querySelectorAll('.gallery-photo:not([style*="display: none"])').length;
                    document.getElementById('galleryCount').textContent = remaining + '/5';
                });
            });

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