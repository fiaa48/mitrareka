@extends('admin.layouts.app')

@section('title', 'Admin Edit Karyawan - Mitra Reka')
@section('page_badge', 'Karyawan')
@section('page_title', 'Edit Karyawan')

@push('styles')
<style>
/* ─── Card ─── */
        .card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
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
            display: flex;
            align-items: center;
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
        .input-wrap input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
            font-size: 0.85rem;
        }

        /* Toggle password */
        .toggle-pwd {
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
            border-radius: 0 var(--radius) var(--radius) 0;
        }
        .toggle-pwd:hover { color: var(--text-primary); }
        .toggle-pwd:active { transform: scale(0.90); }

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

        .btn-primary {
            background: #07113d;
            color: #fff;
            padding: 0.7rem 1.6rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }
        .btn-primary:active { transform: scale(0.97); }

        .btn-outline {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.7rem 1.6rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
        }
        .btn-outline:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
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

        .helper-text {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }

        /* ─── Animasi ─── */
        .card { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.1s; }
        .btn-back { opacity: 0; animation: fadeUp 0.4s ease forwards; animation-delay: 0.05s; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .card, .btn-back { animation: none; opacity: 1; }
        }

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
    @endphp



                {{-- <!-- Back button -->
                <a href="/admin/karyawan" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Karyawan
                </a> --}}

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Form Card -->
                <div class="card" id="formCard">
                    <div class="card-header">
                        <h2><i class="fas fa-user-edit"></i> Edit Data Karyawan</h2>
                    </div>

                    <form action="/admin/karyawan/{{ $employee->id }}" method="POST" class="form-grid">
                        @csrf
                        @method('PUT')

                        <!-- Kode Karyawan -->
                        <div class="form-group">
                            <label><i class="fas fa-id-card"></i> Kode Karyawan <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}"
                                       placeholder="Contoh: KRY-001" required style="text-transform:uppercase;">
                            </div>
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nama Lengkap <span class="required">*</span></label>
                            <div class="input-wrap">
                                <input name="name" value="{{ old('name', $employee->name) }}" placeholder="Nama karyawan" required>
                            </div>
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label><i class="fas fa-at"></i> Username</label>
                            <div class="input-wrap">
                                <input name="username" value="{{ old('username', $employee->username) }}" placeholder="Username untuk login (opsional)">
                            </div>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label><i class="fas fa-venus-mars"></i> Jenis Kelamin</label>
                            <div class="input-wrap" style="padding-right: 1rem;">
                                <select name="gender" style="width: 100%; border: none; background: transparent; outline: none;">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" {{ old('gender', $employee->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('gender', $employee->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <!-- Jabatan -->
                        <div class="form-group">
                            <label><i class="fas fa-briefcase"></i> Jabatan</label>
                            <div class="input-wrap">
                                <input name="position" value="{{ old('position', $employee->position) }}" placeholder="Contoh: Staff Administrasi">
                            </div>
                        </div>
                        <div class="form-group"><label>NIK/NIP</label><div class="input-wrap"><input name="nik" value="{{ old('nik', $employee->nik) }}"></div></div>
                        <div class="form-group"><label>Divisi</label><div class="input-wrap"><input name="division" value="{{ old('division', $employee->division) }}"></div></div>
                        <div class="form-group"><label>Email</label><div class="input-wrap"><input type="email" name="email" value="{{ old('email', $employee->email) }}"></div></div>
                        <div class="form-group"><label>Nomor HP</label><div class="input-wrap"><input name="phone" value="{{ old('phone', $employee->phone) }}"></div></div>
                        <div class="form-group"><label>Alamat Lengkap</label><div class="input-wrap" style="height:auto;"><textarea name="address" rows="3" style="width:100%; padding:0.75rem 1rem; background:transparent; border:none; outline:none; resize:vertical;">{{ old('address', $employee->address) }}</textarea></div></div>

                        <!-- PIN Baru (dengan toggle) -->
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> PIN Baru</label>
                            <div class="input-wrap">
                                <input name="pin" type="password" id="pinInput" inputmode="numeric"
                                       placeholder="Kosongkan jika tidak diganti" value="{{ old('pin') }}">
                                <button type="button" class="toggle-pwd" id="togglePin">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <span class="helper-text">
                                <i class="fas fa-info-circle"></i> Isi hanya jika karyawan lupa PIN atau PIN perlu diganti.
                            </span>
                        </div>

                        <!-- Checkbox Aktif -->
                        <div class="checkbox-group" style="padding-top:0.25rem;">
                            <input type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $employee->is_active))>
                            <label for="isActive">Aktif</label>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex flex-wrap gap-3" style="padding-top:0.5rem;">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="/admin/karyawan" class="btn-outline">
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

            // ── 3D Tilt effect on card (desktop) ──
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

            // ── Toggle PIN visibility ──
            const pinInput = document.getElementById('pinInput');
            const toggleBtn = document.getElementById('togglePin');

            if (pinInput && toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    const isPassword = pinInput.type === 'password';
                    pinInput.type = isPassword ? 'text' : 'password';
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                    }
                    pinInput.focus();
                });
            }

        })();
    </script>
@endpush
