@extends('attendance.layout')

@section('title', 'Profil Saya - Mitra Reka')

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
        --green: #22c55e;
        --red: #ef4444;
        --orange: #f39a1e;
    }

    /* ─── Page Title ─── */
    .page-title-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }
    .page-title-wrapper i {
        color: var(--blue);
        font-size: 1.4rem;
    }
    .page-title-wrapper h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 900;
        letter-spacing: -0.02em;
        color: var(--text-primary);
    }
    .page-subtitle {
        color: var(--text-secondary);
        font-weight: 500;
        margin: 0 0 24px 44px;
        font-size: 0.9rem;
    }

    /* ─── Alert ─── */
    .alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 16px;
        animation: fadeIn 0.3s ease;
    }
    .alert-success {
        background: rgba(34,197,94,0.06);
        border: 1px solid rgba(34,197,94,0.12);
        color: var(--green);
    }
    .alert-success i { color: var(--green); }
    .alert-error {
        background: rgba(239,68,68,0.06);
        border: 1px solid rgba(239,68,68,0.12);
        color: var(--red);
    }
    .alert-error i { color: var(--red); }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(-6px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* ─── Profile Header ─── */
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px 28px;
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
        flex-wrap: wrap;
        margin-top: 0;
    }
    .profile-header:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .profile-avatar {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        background: linear-gradient(135deg, #1599d3, #0f7fb3);
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 2.2rem;
        font-weight: 800;
        flex-shrink: 0;
        border: 3px solid #fff;
        box-shadow: 0 4px 16px rgba(21,153,211,0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-header:hover .profile-avatar {
        transform: scale(1.04) rotate(-2deg);
        box-shadow: 0 8px 28px rgba(21,153,211,0.25);
    }
    .profile-name h2 {
        margin: 0 0 4px;
        font-size: 1.4rem;
        font-weight: 900;
        color: var(--text-primary);
    }
    .profile-name .role {
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.9rem;
    }
    .profile-name .badge-code {
        display: inline-block;
        margin-top: 6px;
        padding: 4px 14px;
        border-radius: 100px;
        background: rgba(21,153,211,0.08);
        color: var(--blue);
        font-size: 0.7rem;
        font-weight: 700;
        border: 1px solid rgba(21,153,211,0.10);
    }

    /* ─── Details Card ─── */
    .details-card {
        padding: 24px 28px;
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
        margin-top: 20px;
    }
    .details-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 32px;
    }
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-color);
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-item .label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .detail-item .label i {
        color: var(--blue);
        width: 16px;
        font-size: 0.7rem;
    }
    .detail-item .value {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    /* ─── Form Card ─── */
    .form-card {
        padding: 24px 28px;
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
        margin-top: 20px;
    }
    .form-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px var(--shadow-hover);
    }
    .form-card .form-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-card .form-title i {
        color: var(--blue);
    }
    .form-card .form-desc {
        color: var(--text-secondary);
        font-size: 0.85rem;
        margin: 0 0 18px;
        font-weight: 500;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 24px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .form-group label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-group label i {
        color: var(--blue);
        font-size: 0.7rem;
        width: 16px;
    }
    .form-group .input-wrap {
        position: relative;
        border-radius: 10px;
        background: var(--bg-body);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .form-group .input-wrap:focus-within {
        border-color: var(--blue);
        background: var(--bg-card);
        box-shadow: 0 0 0 4px rgba(21,153,211,0.06);
    }
    .form-group .input-wrap input {
        width: 100%;
        padding: 10px 14px;
        background: transparent;
        border: none;
        outline: none;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--text-primary);
        font-family: inherit;
    }
    .form-group .input-wrap input::placeholder {
        color: var(--text-muted);
        font-weight: 400;
        font-size: 0.85rem;
    }
    .form-group .input-wrap .toggle-pwd {
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 0.95rem;
        cursor: pointer;
        transition: color 0.25s ease, transform 0.2s ease;
    }
    .form-group .input-wrap .toggle-pwd:hover {
        color: var(--text-primary);
    }
    .form-group .input-wrap .toggle-pwd:active {
        transform: scale(0.90);
    }
    .form-group .helper-text {
        font-size: 0.7rem;
        color: var(--text-muted);
        margin-top: 4px;
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    /* ─── Buttons ─── */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 24px;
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
    .btn-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        padding: 10px 20px;
        justify-content: center;
        min-width: 100px;
    }
    .btn-outline:hover {
        background: var(--bg-body);
        color: var(--text-primary);
        border-color: var(--blue);
        transform: translateY(-2px);
    }
    .btn-outline i {
        font-size: 1.1rem;
        color: inherit;
    }

    /* ─── Responsive ─── */
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
            padding: 20px 16px;
            gap: 14px;
        }
        .profile-avatar {
            width: 72px;
            height: 72px;
            font-size: 1.8rem;
        }
        .profile-name h2 {
            font-size: 1.2rem;
        }
        .details-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .detail-item {
            padding: 8px 0;
        }
        .form-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .form-card {
            padding: 18px 16px;
        }
        .details-card {
            padding: 18px 16px;
        }
        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }
        .page-subtitle {
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .profile-header {
            padding: 16px 12px;
        }
        .profile-avatar {
            width: 64px;
            height: 64px;
            font-size: 1.5rem;
        }
        .profile-name h2 {
            font-size: 1.05rem;
        }
        .form-group .input-wrap input {
            padding: 8px 12px;
            font-size: 0.85rem;
        }
        .btn {
            padding: 10px 16px;
            font-size: 0.8rem;
        }
        .btn-outline {
            min-width: 80px;
        }
    }

    /* ─── Animasi ─── */
    .profile-header,
    .details-card,
    .form-card {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .profile-header { animation-delay: 0.04s; }
    .details-card { animation-delay: 0.10s; }
    .form-card { animation-delay: 0.16s; }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .profile-header,
        .details-card,
        .form-card { animation: none; opacity: 1; }
    }
</style>
@endsection

@section('content')
@php
    // Employee data already passed from controller
    // Use $employee directly
@endphp

<div class="page-title-wrapper">
    <i class="fa-regular fa-user"></i>
    <h1>Profil Saya</h1>
</div>
<p class="page-subtitle">Kelola informasi profil dan pengaturan akun Anda.</p>

@if(session('status'))
    <div class="alert alert-success">
        <i class="fa-regular fa-circle-check"></i> {{ session('status') }}
    </div>
@endif
@if($errors->any())
    <div class="alert alert-error">
        <i class="fa-regular fa-circle-exclamation"></i> {{ $errors->first() }}
    </div>
@endif

<!-- ─── Profile Header ─── -->
<section class="profile-header">
    <div class="profile-avatar">
        @if($employee->photo_path)
            <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto profil">
        @else
            {{ strtoupper(substr($employee->name, 0, 1)) }}
        @endif
    </div>
    <div class="profile-name">
        <h2>{{ $employee->name }}</h2>
        <div class="role">{{ $employee->position ?: 'Karyawan' }}</div>
        <span class="badge-code">
            <i class="fa-regular fa-id-card"></i> {{ $employee->employee_code ?: ($employee->nik ?: 'ID tidak tersedia') }}
        </span>
    </div>
</section>

<!-- ─── Detail Informasi ─── -->
<section class="details-card">
    <h3 style="margin:0 0 16px;font-size:0.9rem;font-weight:800;color:var(--text-primary);display:flex;align-items:center;gap:8px;">
        <i class="fa-regular fa-circle-info" style="color:var(--blue);"></i> Data Diri
    </h3>
    <div class="details-grid">
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-user"></i> Nama</span>
            <span class="value">{{ $employee->name }}</span>
        </div>
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-user-lock"></i> Username</span>
            <span class="value">{{ $employee->username ?: '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-envelope"></i> Email</span>
            <span class="value">{{ $employee->email ?: '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-id-card"></i> NIK / NIP</span>
            <span class="value">{{ $employee->nik ?: $employee->employee_code ?: '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-briefcase"></i> Jabatan</span>
            <span class="value">{{ $employee->position ?: '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="label"><i class="fa-regular fa-building"></i> Divisi</span>
            <span class="value">{{ $employee->division ?: '-' }}</span>
        </div>
        <div class="detail-item" style="grid-column:1/-1;">
            <span class="label"><i class="fa-regular fa-phone"></i> Nomor HP</span>
            <span class="value">{{ $employee->phone ?: '-' }}</span>
        </div>
    </div>
</section>

<!-- ─── Form Pengaturan Akun ─── -->
<form class="form-card" method="post" action="{{ route('attendance.profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <h3 class="form-title"><i class="fa-regular fa-gear"></i> Pengaturan Akun</h3>
    <p class="form-desc">Nama, NIK/NIP, jabatan, dan divisi dikelola oleh Admin.</p>

    <div class="form-grid">

        <!-- Foto -->
        <div class="form-group">
            <label><i class="fa-regular fa-image"></i> Ubah Foto</label>
            <div class="input-wrap">
                <input type="file" name="photo" accept="image/*">
            </div>
            <span class="helper-text">Format JPG, PNG. Maks 2 MB.</span>
        </div>

        <!-- Username -->
        <div class="form-group">
            <label><i class="fa-regular fa-user-lock"></i> Ganti Username</label>
            <div class="input-wrap">
                <input type="text" name="username" value="{{ old('username', $employee->username) }}" placeholder="Username login">
            </div>
        </div>

        <!-- Password Lama -->
        <div class="form-group">
            <label><i class="fa-regular fa-lock"></i> Password Lama</label>
            <div class="input-wrap">
                <input type="password" name="current_password" id="currentPassword" placeholder="Isi jika ingin ganti password" autocomplete="current-password">
                <button type="button" class="toggle-pwd" id="toggleCurrentPassword" aria-label="Tampilkan password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
            <span class="helper-text">Wajib diisi jika ingin mengganti password. Browser bisa otomatis mengisi jika sebelumnya pernah disimpan.</span>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label><i class="fa-regular fa-lock"></i> Password Baru</label>
            <div class="input-wrap">
                <input type="password" name="password" id="password" placeholder="Kosongkan bila tidak diubah" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')">
                <button type="button" class="toggle-pwd" id="togglePassword" aria-label="Tampilkan password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
            <span class="helper-text">Minimal 8 karakter.</span>
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label><i class="fa-regular fa-lock"></i> Konfirmasi Password</label>
            <div class="input-wrap">
                <input type="password" name="password_confirmation" id="passwordConfirmation" placeholder="Ulangi password baru" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')">
                <button type="button" class="toggle-pwd" id="togglePasswordConf" aria-label="Tampilkan password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fa-regular fa-floppy-disk"></i> Simpan Perubahan
        </button>
        <a href="{{ route('attendance.dashboard') }}" class="btn btn-outline" title="Batal">
            <i class="fas fa-times"></i> Batal
        </a>
    </div>
</form>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const toggleCurrentPassword = document.getElementById('toggleCurrentPassword');
        const currentPasswordInput = document.getElementById('currentPassword');
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const togglePasswordConf = document.getElementById('togglePasswordConf');
        const passwordConfInput = document.getElementById('passwordConfirmation');

        function toggleVisibility(btn, input) {
            btn.addEventListener('click', function() {
                const type = input.type === 'password' ? 'text' : 'password';
                input.type = type;
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = type === 'password' ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
                }
            });
        }

        if (toggleCurrentPassword && currentPasswordInput) {
            toggleVisibility(toggleCurrentPassword, currentPasswordInput);
        }
        if (togglePassword && passwordInput) {
            toggleVisibility(togglePassword, passwordInput);
        }
        if (togglePasswordConf && passwordConfInput) {
            toggleVisibility(togglePasswordConf, passwordConfInput);
        }

        // Paksa kosongkan field password (jaga-jaga dari autofill browser)
        setTimeout(function() {
            if (passwordInput) passwordInput.value = '';
            if (passwordConfInput) passwordConfInput.value = '';
        }, 150);

    });
</script>
@endsection
