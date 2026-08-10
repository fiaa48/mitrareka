@extends('admin.layouts.app')

@section('title', 'Admin Profil Admin - Mitra Reka')
@section('page_badge', 'Profil')
@section('page_title', '{{ $adminProfile->name }}')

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
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }

        /* ─── Profile Card ─── */
        .profile-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 2rem 2.25rem;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        .profile-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        .profile-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .avatar-wrapper {
            position: relative;
            flex-shrink: 0;
        }
        .avatar-wrapper .avatar-img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 16px rgba(7,17,61,0.10);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .avatar-wrapper .avatar-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #1599d3, #0f7fb3);
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            box-shadow: 0 4px 16px rgba(21,153,211,0.20);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .avatar-wrapper:hover .avatar-img,
        .avatar-wrapper:hover .avatar-placeholder {
            transform: scale(1.04) rotate(-2deg);
            box-shadow: 0 8px 28px rgba(21,153,211,0.25);
        }
        .profile-title .label {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #1599d3;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .profile-title h1 {
            font-size: 1.6rem;
            font-weight: 900;
            margin: 0.1rem 0 0;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        /* ─── Alert ─── */
        .alert {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1.25rem;
            animation: alertSlide 0.4s ease;
        }
        @keyframes alertSlide {
            0% { opacity: 0; transform: translateY(-8px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .alert-success {
            background: rgba(21,153,211,0.06);
            border: 1px solid rgba(21,153,211,0.15);
            color: #0f7fb3;
        }
        .alert-success i { color: #1599d3; }
        .alert-error {
            background: rgba(239,68,68,0.05);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
        }
        .alert-error i { color: #ef4444; }

        /* ─── Form ─── */
        .profile-form {
            margin-top: 1.5rem;
            display: grid;
            gap: 1.25rem;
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

        .input-wrap {
            position: relative;
            border-radius: 0.75rem;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .input-wrap:focus-within {
            border-color: #1599d3;
            background: var(--bg-card);
            box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
        }
        .input-wrap .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            pointer-events: none;
            transition: color 0.3s;
        }
        .input-wrap:focus-within .input-icon { color: #1599d3; }
        .input-wrap input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            background: transparent;
            border: none;
            outline: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--text-primary);
            font-family: inherit;
        }
        .input-wrap input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
            font-size: 0.85rem;
        }

        /* ─── File Upload ─── */
        .file-upload {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .file-upload input[type="file"] {
            flex: 1;
            min-width: 180px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            padding: 0.5rem 0;
            cursor: pointer;
        }
        .file-upload input[type="file"]::file-selector-button {
            padding: 0.5rem 1.2rem;
            border-radius: 100px;
            border: none;
            background: rgba(21,153,211,0.08);
            color: #1599d3;
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 0.8rem;
        }
        .file-upload input[type="file"]::file-selector-button:hover {
            background: rgba(21,153,211,0.16);
            transform: scale(1.02);
        }

        /* ─── Buttons ─── */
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
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            text-decoration: none;
        }
        .btn:active { transform: scale(0.97); }

        .btn-primary {
            background: linear-gradient(145deg, #1599d3, #0f7fb3);
            color: #fff;
            box-shadow: 0 4px 16px rgba(21,153,211,0.20);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(21,153,211,0.30);
        }

        .btn-outline {
            background: transparent;
            color: #1599d3;
            border: 2px solid #1599d3;
        }
        .btn-outline:hover {
            background: #1599d3;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(21,153,211,0.15);
        }

        .btn-danger {
            background: transparent;
            color: #ef4444;
            border: 2px solid #ef4444;
        }
        .btn-danger:hover {
            background: #ef4444;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(239,68,68,0.15);
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border-color);
            margin: 1.25rem 0 0.75rem;
        }

        /* ─── Modal ─── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7,17,61,0.45);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .modal-overlay.active { display: flex; }

        .modal-box {
            background: var(--bg-card);
            border-radius: 1.25rem;
            max-width: 440px;
            width: 100%;
            padding: 2rem 2rem 1.75rem;
            box-shadow: 0 30px 80px rgba(7,17,61,0.20);
            animation: modalPop 0.3s ease;
        }
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.94) translateY(16px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
        .modal-header h2 {
            font-size: 1.3rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin: 0;
            color: var(--text-primary);
        }
        .modal-header h2 i { color: #1599d3; }
        .modal-close {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
        }
        .modal-close:hover { color: var(--text-primary); transform: rotate(90deg); }

        .toggle-pwd {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.95rem;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 4px;
            transition: color 0.3s, background 0.3s;
        }
        .toggle-pwd:hover { color: #1599d3; background: rgba(21,153,211,0.04); }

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

        @media (max-width: 640px) {
            .content-body { padding: 16px; }
            .profile-card { padding: 1.25rem; }
            .profile-user { flex: 1; }
            .avatar-wrapper .avatar-img,
            .avatar-wrapper .avatar-placeholder { width: 56px; height: 56px; font-size: 1.1rem; }
            .profile-title h1 { font-size: 1.2rem; }
            .btn-group { flex-direction: column; }
            .btn-group .btn { width: 100%; justify-content: center; }
            .file-upload { flex-direction: column; align-items: stretch; }
            .modal-box { padding: 1.5rem; margin: 0.5rem; }
        }


            .sidebar-overlay { display: none !important; }
            .menu-trigger { display: none !important; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
            .avatar-wrapper:hover .avatar-img,
            .avatar-wrapper:hover .avatar-placeholder { transform: none !important; }
        }

        .theme-toggle {
            background: none;
            border: none;
            font-size: 1.15rem;
            cursor: pointer;
            color: var(--text-secondary);
            transition: color 0.2s, transform 0.2s;
            padding: 6px 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-toggle:hover {
            color: var(--text-primary);
            background: var(--hover-bg);
        }
        .theme-toggle:active { transform: scale(0.9); }
</style>
@endpush

@section('content')
@php
        $adminPhoto = $adminProfile->photoUrl();
        $initials = strtoupper(substr($adminProfile->name, 0, 2));
        $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        $canEditCompanyContact = $canEditCompanyContact ?? $adminProfile->isSatria();
        $profileAddresses = old('addresses', $adminProfile->contactAddresses());
    @endphp



                <div class="profile-card">

                    <!-- ─── HEADER ─── -->
                    <div class="profile-header">
                        <div class="profile-user">
                            <div class="avatar-wrapper">
                                @if ($adminPhoto)
                                    <img src="{{ $adminPhoto }}" alt="{{ $adminProfile->name }}" class="avatar-img">
                                @else
                                    <span class="avatar-placeholder">{{ $initials }}</span>
                                @endif
                                <label class="badge-upload" for="photoInput" style="position:absolute;bottom:0;right:0;width:28px;height:28px;border-radius:50%;background:#1599d3;color:#fff;border:2px solid #fff;display:flex;align-items:center;justify-content:center;font-size:0.7rem;cursor:pointer;transition:transform 0.3s,background 0.3s;box-shadow:0 2px 8px rgba(21,153,211,0.30);">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>
                            <div class="profile-title">
                                <span class="label"><i class="fas fa-id-badge"></i> Profil Admin</span>
                                <h1>{{ $adminProfile->name }}</h1>
                            </div>
                        </div>
                        <a href="/admin" class="btn-back" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1.2rem;border-radius:100px;border:1px solid var(--border-color);background:transparent;font-size:0.8rem;font-weight:700;color:var(--text-secondary);text-decoration:none;transition:all 0.3s ease;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                    <!-- ─── ALERTS ─── -->
                    @if (session('status'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- ─── FORM ─── -->
                    <form action="/admin/profil" method="POST" enctype="multipart/form-data" class="profile-form" id="profileForm">
                        @csrf

                        <!-- Foto Profil -->
                        <div class="form-group">
                            <label for="photoInput"><i class="fas fa-image"></i> Foto Profil</label>
                            <div class="file-upload">
                                <input type="file" name="photo" id="photoInput" accept="image/*">
                                <span class="text-xs text-[#8a99b0]" id="fileName">Tidak ada file dipilih</span>
                            </div>
                        </div>

                        <!-- Username Login -->
                        <div class="form-group">
                            <label for="usernameInput"><i class="fas fa-user-lock"></i> Username Login</label>
                            <div class="input-wrap">
                                <i class="fas fa-user-lock input-icon"></i>
                                <input type="text" name="username" id="usernameInput"
                                       value="{{ old('username', $adminProfile->loginUsername()) }}"
                                       placeholder="Username untuk masuk admin" required>
                            </div>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="nameInput"><i class="fas fa-user"></i> Nama Admin</label>
                            <div class="input-wrap">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="name" id="nameInput"
                                       value="{{ old('name', $adminProfile->name) }}"
                                       placeholder="Nama lengkap admin" required>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="form-group">
                            <label for="roleInput"><i class="fas fa-user-tag"></i> Peran</label>
                            <div class="input-wrap">
                                <i class="fas fa-user-tag input-icon"></i>
                                <input type="text" name="role" id="roleInput"
                                       value="{{ old('role', $adminProfile->role) }}"
                                       placeholder="Misal: Super Admin" required>
                            </div>
                        </div>

                        @if ($canEditCompanyContact)
                            <hr class="divider">

                            <div class="form-group">
                                <label for="emailInput"><i class="fas fa-envelope"></i> Email Perusahaan</label>
                                <div class="input-wrap">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" name="email" id="emailInput"
                                           value="{{ old('email', $adminProfile->email) }}"
                                           placeholder="admin@mitra-reka.com" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="whatsappInput"><i class="fab fa-whatsapp"></i> No WhatsApp Perusahaan</label>
                                <div class="input-wrap">
                                    <i class="fab fa-whatsapp input-icon"></i>
                                    <input type="text" name="whatsapp_phone" id="whatsappInput"
                                           value="{{ old('whatsapp_phone', $adminProfile->whatsappPhone()) }}"
                                           placeholder="+62 821 1555 2333" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="instagramInput"><i class="fab fa-instagram"></i> Instagram PT</label>
                                <div class="input-wrap">
                                    <i class="fab fa-instagram input-icon"></i>
                                    <input type="text" name="instagram_url" id="instagramInput"
                                           value="{{ old('instagram_url', $adminProfile->instagram_url) }}"
                                           placeholder="https://instagram.com/mitrarekainfrastruktur atau @username">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="tiktokInput"><i class="fab fa-tiktok"></i> TikTok PT</label>
                                <div class="input-wrap">
                                    <i class="fab fa-tiktok input-icon"></i>
                                    <input type="text" name="tiktok_url" id="tiktokInput"
                                           value="{{ old('tiktok_url', $adminProfile->tiktok_url) }}"
                                           placeholder="https://tiktok.com/@mitrarekainfrastruktur atau @username">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bankInput"><i class="fas fa-building-columns"></i> Relasi Bank</label>
                                <div class="input-wrap">
                                    <i class="fas fa-building-columns input-icon"></i>
                                    <input type="text" name="bank_relation" id="bankInput"
                                           value="{{ old('bank_relation', $adminProfile->bankRelation()) }}"
                                           placeholder="Bank Mandiri Cabang ...">
                                </div>
                            </div>

                            <div class="form-group" id="addressesWrap">
                                <label><i class="fas fa-map-location-dot"></i> Alamat</label>
                                @foreach ($profileAddresses as $index => $address)
                                    <div class="grid gap-2 rounded-xl border border-[var(--border-color)] bg-[var(--input-bg)] p-3 address-row" style="margin-bottom:0.75rem;">
                                        <input type="text" name="addresses[{{ $index }}][label]" value="{{ $address['label'] ?? 'Alamat Kantor' }}" placeholder="Label alamat" style="width:100%;border:0;background:transparent;outline:0;font-weight:700;color:var(--text-primary);">
                                        <input type="text" name="addresses[{{ $index }}][address]" value="{{ $address['address'] ?? '' }}" placeholder="Isi alamat lengkap" style="width:100%;border:0;background:transparent;outline:0;color:var(--text-primary);">
                                        <button type="button" class="btn btn-outline remove-address" style="padding:0.45rem 0.8rem;justify-self:start;">Hapus Alamat</button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline" id="addAddressBtn" style="justify-self:start;">
                                <i class="fas fa-plus"></i> Tambah Alamat
                            </button>
                        @endif

                        <label class="flex items-center gap-3 rounded-xl border border-[var(--border-color)] bg-[var(--input-bg)] px-4 py-3 cursor-pointer">
                            <input type="checkbox" name="notification_sound_enabled" value="1" @checked(old('notification_sound_enabled', $adminProfile->notification_sound_enabled))>
                            <span><strong class="block text-sm">Suara notifikasi</strong><small class="block mt-1 text-[11px] text-[var(--text-muted)]">Putar bunyi ding untuk notifikasi baru setelah browser mengizinkan audio.</small></span>
                        </label>

                        <!-- Tombol Aksi -->
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Profil
                            </button>
                            <button type="button" class="btn btn-outline" id="openModalBtn">
                                <i class="fas fa-key"></i> Ganti Kata Sandi
                            </button>
                        </div>
                    </form>

                    {{-- <!-- ─── LOGOUT ─── -->
                    <hr class="divider">
                    <div>
                        <form action="/admin/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div> --}}

                </div>



</main>
    </div>

    <!-- ─── MODAL GANTI KATA SANDI ─── -->
    <div class="modal-overlay" id="passwordModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2><i class="fas fa-key"></i> Ganti Kata Sandi</h2>
                <button class="modal-close" id="closeModalBtn" aria-label="Tutup modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="passwordForm" action="/admin/profil/password" method="POST" class="modal-body">
                @csrf
                @method('PUT')

                <!-- Kata Sandi Lama -->
                <div class="form-group" style="margin-bottom:1rem;">
                    <label for="current_password"><i class="fas fa-lock"></i> Kata Sandi Lama</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="current_password" id="current_password"
                               placeholder="Masukkan kata sandi saat ini" required>
                        <button type="button" class="toggle-pwd" data-target="current_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Kata Sandi Baru -->
                <div class="form-group" style="margin-bottom:1rem;">
                    <label for="new_password"><i class="fas fa-lock"></i> Kata Sandi Baru</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="new_password" id="new_password"
                               placeholder="Buat kata sandi baru" required>
                        <button type="button" class="toggle-pwd" data-target="new_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="form-group" style="margin-bottom:1.5rem;">
                    <label for="new_password_confirmation"><i class="fas fa-lock"></i> Konfirmasi Kata Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                               placeholder="Ulangi kata sandi baru" required>
                        <button type="button" class="toggle-pwd" data-target="new_password_confirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="btn-group" style="margin-top:0;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        <i class="fas fa-check"></i> Perbarui
                    </button>
                    <button type="button" class="btn btn-outline" id="closeModalBtn2" style="flex:1;justify-content:center;">
                        Batal
                    </button>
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
            if (themeIcon) updateIcon(savedTheme);

            if (themeToggle) themeToggle.addEventListener('click', function() {
                const current = html.classList.contains('dark') ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                html.className = next;
                localStorage.setItem('theme', next);
                updateIcon(next);
            });

            function updateIcon(theme) {
                if (themeIcon) themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }

            // ── Tambah / Hapus Alamat ──
            const addressesWrap = document.getElementById('addressesWrap');
            const addAddressBtn = document.getElementById('addAddressBtn');

            function bindRemoveAddress(row) {
                const btn = row.querySelector('.remove-address');
                if (!btn) return;
                btn.addEventListener('click', function() {
                    row.remove();
                });
            }

            if (addressesWrap) {
                addressesWrap.querySelectorAll('.address-row').forEach(bindRemoveAddress);
            }

            if (addAddressBtn && addressesWrap) {
                addAddressBtn.addEventListener('click', function() {
                    const index = Date.now();
                    const row = document.createElement('div');
                    row.className = 'grid gap-2 rounded-xl border border-[var(--border-color)] bg-[var(--input-bg)] p-3 address-row';
                    row.style.marginBottom = '0.75rem';
                    row.innerHTML = `
                        <input type="text" name="addresses[${index}][label]" value="Alamat Kantor" placeholder="Label alamat" style="width:100%;border:0;background:transparent;outline:0;font-weight:700;color:var(--text-primary);">
                        <input type="text" name="addresses[${index}][address]" value="" placeholder="Isi alamat lengkap" style="width:100%;border:0;background:transparent;outline:0;color:var(--text-primary);">
                        <button type="button" class="btn btn-outline remove-address" style="padding:0.45rem 0.8rem;justify-self:start;">Hapus Alamat</button>
                    `;
                    addressesWrap.appendChild(row);
                    bindRemoveAddress(row);
                });
            }

            // ── Modal Password ──
            const modal = document.getElementById('passwordModal');
            const openModalBtn = document.getElementById('openModalBtn');
            const closeBtns = document.querySelectorAll('#closeModalBtn, #closeModalBtn2');

            function openModal() {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
                document.getElementById('passwordForm').reset();
            }
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (openModalBtn) openModalBtn.addEventListener('click', openModal);
            closeBtns.forEach(btn => btn.addEventListener('click', closeModal));

            modal.addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
            });

            // ── Toggle Password Visibility ──
            document.querySelectorAll('.toggle-pwd').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                    }
                });
            });

            // ── File Upload Preview ──
            const photoInput = document.getElementById('photoInput');
            const fileNameDisplay = document.getElementById('fileName');

            if (photoInput && fileNameDisplay) {
                photoInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        fileNameDisplay.textContent = this.files[0].name;
                    } else {
                        fileNameDisplay.textContent = 'Tidak ada file dipilih';
                    }
                });
            }

            // ── Redirect after successful save (via server-side flash) ──
            // Jika ada session 'redirect_to_dashboard', redirect ke dashboard
            @if (session('redirect_to_dashboard'))
                window.location.href = '/admin';
            @endif

        })();
    </script>
@endpush
