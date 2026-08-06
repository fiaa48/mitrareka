<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Absensi - Mitra Reka</title>
    {{-- Font & Ikon --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Reset & Base */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif;
            background: #f6f8fb;
            color: #111827;
            -webkit-font-smoothing: antialiased;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-image: radial-gradient(circle at 10% 20%, rgba(7,17,61,0.03) 0%, transparent 50%),
                              radial-gradient(circle at 90% 80%, rgba(12,98,162,0.04) 0%, transparent 50%);
        }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; border: none; background: none; font: inherit; }

        /* Utility */
        .rounded-soft { border-radius: 12px; }
        .border-soft { border: 1px solid rgba(0,0,0,0.08); }
        .shadow-soft { box-shadow: 0 8px 30px rgba(0,0,0,0.05); }

        /* Card utama */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 20px 60px rgba(7,17,61,0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 80px rgba(7,17,61,0.12);
        }

        /* Header card */
        .login-header {
            background: #07113d;
            padding: 2rem 2rem 1.8rem;
            color: #fff;
            border-bottom: 4px solid #f39a1e;
        }
        .login-header .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .login-header .brand .logo-img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 6px;
        }
        .login-header .brand .name {
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: 0.02em;
            line-height: 1.2;
        }
        .login-header .brand .sub {
            font-size: 0.7rem;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .login-header h1 {
            margin-top: 1.5rem;
            font-size: 2rem;
            font-weight: 900;
            line-height: 1.1;
        }
        .login-header p {
            margin-top: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            line-height: 1.6;
        }

        /* Body card */
        .login-body {
            padding: 2rem;
        }

        /* Alert */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
            border: 1px solid transparent;
        }
        .alert-success {
            background: #e6f3fb;
            color: #0c62a2;
            border-color: rgba(12,98,162,0.15);
        }
        .alert-error {
            background: #fee9e7;
            color: #b91c1c;
            border-color: rgba(185,28,28,0.12);
        }

        /* Info box */
        .info-box {
            background: #f4f7fb;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.04);
            font-size: 0.85rem;
            font-weight: 600;
            color: #4b5565;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        .info-box i {
            color: #0c62a2;
            margin-right: 0.5rem;
        }

        /* Form group */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.25rem;
        }
        .form-group label {
            font-weight: 700;
            font-size: 0.85rem;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-group label i {
            color: #0c62a2;
            font-size: 0.8rem;
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrapper input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(0,0,0,0.12);
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            color: #111827;
            background: #fafbfc;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            outline: none;
        }
        .input-wrapper input:focus {
            border-color: #0c62a2;
            box-shadow: 0 0 0 3px rgba(12,98,162,0.12);
            background: #fff;
        }
        .input-wrapper input::placeholder {
            color: #9aa2ad;
            font-weight: 500;
        }
        .input-wrapper .toggle-password {
            position: absolute;
            right: 0.75rem;
            color: #9aa2ad;
            font-size: 1rem;
            padding: 0.25rem 0.4rem;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }
        .input-wrapper .toggle-password:hover {
            color: #0c62a2;
            background: rgba(12,98,162,0.08);
        }

        /* Button */
        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #0c62a2, #07113d);
            border: none;
            border-radius: 10px;
            font-weight: 900;
            font-size: 0.95rem;
            color: #fff;
            transition: transform 0.2s, box-shadow 0.3s;
            box-shadow: 0 4px 12px rgba(12,98,162,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 24px rgba(12,98,162,0.3);
        }
        .btn-login:active {
            transform: scale(0.98);
        }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #6b7a8f;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #0c62a2;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-header { padding: 1.5rem; }
            .login-body { padding: 1.5rem; }
            .login-header h1 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>

    <div class="login-card">
        {{-- HEADER --}}
        <div class="login-header">
            <div class="brand">
                {{-- Ganti teks "MR" dengan logo --}}
                <img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Logo Mitra Reka" class="logo-img">
                <div>
                    <div class="name">Mitra Reka</div>
                    <div class="sub">Absensi Karyawan</div>
                </div>
            </div>
            <h1>Login Karyawan</h1>
            <p>Buka halaman ini dari HP karyawan. Setelah login, scan QR absensi yang ditampilkan admin.</p>
        </div>

        {{-- BODY --}}
        <div class="login-body">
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

            <div class="info-box">
                <i class="fas fa-info-circle"></i> Gunakan Email atau Username yang terdaftar. Hubungi admin jika lupa PIN atau akun belum aktif.
            </div>

            <form action="{{ route('attendance.login.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="login"><i class="fas fa-envelope"></i> Email / Username</label>
                    <div class="input-wrapper">
                        <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="Contoh: budi@gmail.com atau budi123" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="pin"><i class="fas fa-lock"></i> PIN</label>
                    <div class="input-wrapper">
                        <input type="password" id="pin" name="pin" placeholder="Masukkan PIN" required>
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan/sembunyikan PIN">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-arrow-right-to-bracket"></i> Masuk Absensi
                </button>
            </form>

            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    {{-- Script Show/Hide Password --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('pin');

            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
            });
        });
    </script>
</body>
</html>
