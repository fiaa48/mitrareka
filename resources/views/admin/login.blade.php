<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk Admin · Mitra Reka</title>

    <!-- Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        /* ── reset & base ── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #07113d;
            --navy-light: #0e1b4f;
            --blue: #1599d3;
            --blue-dark: #0f7fb3;
            --blue-glow: rgba(21, 153, 211, 0.35);
            --text-light: #f0f4ff;
            --text-muted: #a8b5d9;
            --text-dim: #6b7a9e;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.08);
            --shadow-heavy: 0 30px 80px rgba(7, 17, 61, 0.75);
            --radius: 1.25rem;
            --radius-sm: 0.75rem;
        }

        html {
            font-size: 16px;
            -webkit-font-smoothing: antialiased;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--navy);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* ── animated background orbs ── */
        .bg-orbs {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-orbs span {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.25;
            will-change: transform;
            animation: orbFloat 20s ease-in-out infinite alternate;
        }

        .bg-orbs span:nth-child(1) {
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, #1599d3, transparent 70%);
            top: -15%;
            left: -12%;
            animation-duration: 24s;
        }

        .bg-orbs span:nth-child(2) {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, #6c3ecf, transparent 70%);
            bottom: -12%;
            right: -10%;
            animation-duration: 28s;
            animation-delay: -7s;
        }

        .bg-orbs span:nth-child(3) {
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, #00bcd4, transparent 70%);
            top: 45%;
            left: 55%;
            animation-duration: 22s;
            animation-delay: -12s;
            opacity: 0.12;
        }

        @keyframes orbFloat {
            0% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(50px, -40px) scale(1.06);
            }
            66% {
                transform: translate(-30px, 50px) scale(0.94);
            }
            100% {
                transform: translate(40px, 25px) scale(1.02);
            }
        }

        /* ── overlay gradient ── */
        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            background: linear-gradient(160deg, rgba(7, 17, 61, 0.93) 0%, rgba(7, 17, 61, 0.72) 100%);
            pointer-events: none;
        }

        /* ── main card wrapper ── */
        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 464px;
            perspective: 1400px;
        }

        /* ── card with 3D tilt ── */
        .login-card {
            position: relative;
            background: var(--card-bg);
            backdrop-filter: blur(20px) saturate(1.3);
            -webkit-backdrop-filter: blur(20px) saturate(1.3);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 2.5rem 2rem 2rem;
            box-shadow: var(--shadow-heavy), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            transform-style: preserve-3d;
            transition: transform 0.06s ease-out, box-shadow 0.4s ease;
            will-change: transform;
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: var(--radius);
            padding: 1px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.08));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .login-card::after {
            content: '';
            position: absolute;
            top: -1.5px;
            left: 50%;
            transform: translateX(-50%);
            width: 55%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--blue), transparent);
            border-radius: 100%;
            filter: blur(3px);
            opacity: 0.5;
        }

        /* ── brand / logo (diperbaiki background agar logo terlihat) ── */
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
            transform: translateZ(20px);
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            object-fit: contain;
            flex-shrink: 0;
            background: rgba(7, 17, 61, 0.85); /* background gelap agar logo putih terlihat */
            padding: 6px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand:hover .brand-logo {
            transform: scale(1.03) rotate(-2deg);
            box-shadow: 0 8px 28px rgba(21, 153, 211, 0.25);
        }

        .brand-text {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
        }

        .brand-text small {
            display: block;
            font-weight: 400;
            font-size: 0.65rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-top: 0.05rem;
        }

        /* ── header ── */
        .login-header {
            margin-bottom: 1.75rem;
            transform: translateZ(10px);
        }

        .login-header .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--blue);
            background: rgba(21, 153, 211, 0.10);
            padding: 0.3rem 0.85rem;
            border-radius: 100px;
            border: 1px solid rgba(21, 153, 211, 0.12);
            margin-bottom: 0.7rem;
        }

        .login-header h1 {
            font-size: 1.95rem;
            font-weight: 900;
            letter-spacing: -0.03em;
            line-height: 1.1;
            color: #fff;
        }

        .login-header p {
            margin-top: 0.4rem;
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
            font-weight: 400;
        }

        /* ── alerts ── */
        .alert {
            margin-bottom: 1.25rem;
            padding: 0.75rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.82rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transform: translateZ(8px);
            animation: alertSlide 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .alert i {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .alert-success {
            background: rgba(21, 153, 211, 0.10);
            border: 1px solid rgba(21, 153, 211, 0.18);
            color: #7fc9f0;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #f8a5a5;
        }

        @keyframes alertSlide {
            0% {
                opacity: 0;
                transform: translateY(-10px) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ── form ── */
        .login-form {
            display: grid;
            gap: 1.2rem;
            transform: translateZ(12px);
        }

        .form-group {
            display: grid;
            gap: 0.35rem;
        }

        .form-group label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .form-group label i {
            font-size: 0.65rem;
            color: var(--blue);
        }

        .input-wrap {
            position: relative;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .input-wrap:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(21, 153, 211, 0.12), inset 0 0 0 1px rgba(21, 153, 211, 0.04);
            background: rgba(255, 255, 255, 0.05);
        }

        .input-wrap input {
            flex: 1;
            padding: 0.8rem 1rem;
            background: transparent;
            border: none;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            font-weight: 500;
            color: #fff;
            letter-spacing: 0.01em;
            min-width: 0;
        }

        .input-wrap input::placeholder {
            color: rgba(255, 255, 255, 0.20);
            font-weight: 400;
            font-size: 0.88rem;
        }

        .input-wrap input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px rgba(7, 17, 61, 0.95) inset !important;
            -webkit-text-fill-color: #fff !important;
            border-radius: var(--radius-sm);
        }

        /* ── password toggle ── */
        .toggle-pwd {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: var(--text-dim);
            font-size: 0.95rem;
            cursor: pointer;
            transition: color 0.25s ease, transform 0.2s ease;
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
        }

        .toggle-pwd:hover {
            color: var(--text-light);
        }

        .toggle-pwd:active {
            transform: scale(0.90);
        }

        .toggle-pwd i {
            transition: transform 0.3s ease;
        }

        .toggle-pwd:hover i {
            transform: scale(1.1);
        }

        /* ── extra form row (remember + forgot) ── */
        .form-extra {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.1rem;
            font-size: 0.8rem;
            transform: translateZ(6px);
        }

        .form-extra .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            font-weight: 500;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .form-extra .remember:hover {
            color: #fff;
        }

        .form-extra .remember input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 4px;
            background: transparent;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .form-extra .remember input[type="checkbox"]:checked {
            background: var(--blue);
            border-color: var(--blue);
            box-shadow: 0 0 12px rgba(21, 153, 211, 0.25);
        }

        .form-extra .remember input[type="checkbox"]:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 10px;
            color: #fff;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .form-extra .remember input[type="checkbox"]:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
        }

        .form-extra .forgot-link {
            color: var(--text-dim);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.25s ease;
            font-size: 0.78rem;
        }

        .form-extra .forgot-link:hover {
            color: var(--blue);
        }

        /* ── submit button ── */
        .btn-submit {
            margin-top: 0.3rem;
            padding: 0.95rem 1.5rem;
            border: none;
            border-radius: var(--radius-sm);
            background: linear-gradient(145deg, var(--blue), var(--blue-dark));
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #fff;
            cursor: pointer;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, background 0.35s ease;
            box-shadow: 0 8px 32px rgba(21, 153, 211, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), transparent 60%);
            pointer-events: none;
        }

        .btn-submit:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 14px 44px rgba(21, 153, 211, 0.35);
            background: linear-gradient(145deg, #1aa8e8, var(--blue-dark));
        }

        .btn-submit:active {
            transform: scale(0.97);
            box-shadow: 0 4px 16px rgba(21, 153, 211, 0.15);
        }

        .btn-submit i {
            font-size: 0.85rem;
            transition: transform 0.35s ease;
        }

        .btn-submit:hover i {
            transform: translateX(5px);
        }

        /* ── footer link ── */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.25s ease, transform 0.25s ease;
            transform: translateZ(6px);
        }

        .back-link i {
            font-size: 0.7rem;
            transition: transform 0.25s ease;
        }

        .back-link:hover {
            color: #fff;
        }

        .back-link:hover i {
            transform: translateX(-4px);
        }

        /* ── entrance animations ── */
        .login-card {
            opacity: 0;
            transform: translateY(30px) rotateX(3deg) scale(0.97);
            animation: cardEntrance 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.08s;
        }

        @keyframes cardEntrance {
            0% {
                opacity: 0;
                transform: translateY(30px) rotateX(3deg) scale(0.97);
            }
            100% {
                opacity: 1;
                transform: translateY(0) rotateX(0) scale(1);
            }
        }

        .brand {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.2s;
        }

        .login-header {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.3s;
        }

        .login-form .form-group:nth-child(1) {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.4s;
        }

        .login-form .form-group:nth-child(2) {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.5s;
        }

        .form-extra {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.6s;
        }

        .login-form .btn-submit {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.7s;
        }

        .back-link {
            opacity: 0;
            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.8s;
        }

        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(16px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── responsive ── */
        @media (max-width: 540px) {
            body {
                padding: 0.75rem;
                align-items: flex-start;
                padding-top: 1.75rem;
            }

            .login-card {
                padding: 1.75rem 1.25rem 1.5rem;
                border-radius: 1.25rem;
            }

            .login-header h1 {
                font-size: 1.6rem;
            }

            .brand-text {
                font-size: 1rem;
            }

            .brand-logo {
                width: 40px;
                height: 40px;
                border-radius: 10px;
                padding: 4px;
            }

            .input-wrap input {
                padding: 0.7rem 0.85rem;
                font-size: 0.88rem;
            }

            .btn-submit {
                padding: 0.8rem 1.2rem;
                font-size: 0.8rem;
            }

            .form-extra {
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .bg-orbs span:nth-child(1) {
                width: 280px;
                height: 280px;
            }
            .bg-orbs span:nth-child(2) {
                width: 230px;
                height: 230px;
            }
            .bg-orbs span:nth-child(3) {
                width: 180px;
                height: 180px;
            }
        }

        @media (max-width: 380px) {
            .login-card {
                padding: 1.25rem 0.9rem 1.25rem;
                border-radius: 1rem;
            }
            .login-header h1 {
                font-size: 1.3rem;
            }
            .brand-text {
                font-size: 0.85rem;
            }
            .brand-logo {
                width: 34px;
                height: 34px;
                border-radius: 8px;
                padding: 3px;
            }
            .input-wrap input {
                font-size: 0.82rem;
                padding: 0.6rem 0.75rem;
            }
            .btn-submit {
                font-size: 0.75rem;
                padding: 0.7rem 1rem;
            }
            .toggle-pwd {
                width: 38px;
                height: 38px;
                font-size: 0.85rem;
            }
        }

        @media (min-width: 768px) {
            .login-card {
                padding: 3rem 2.75rem 2.5rem;
            }
            .login-header h1 {
                font-size: 2.2rem;
            }
        }

        @media (min-height: 820px) {
            body {
                align-items: center;
            }
        }

        /* ── reduce motion ── */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .login-card {
                opacity: 1;
                transform: none;
            }
            .brand,
            .login-header,
            .login-form .form-group,
            .form-extra,
            .login-form .btn-submit,
            .back-link {
                opacity: 1;
                transform: none;
                animation: none;
            }
            .bg-orbs span {
                animation: none;
                opacity: 0.10;
            }
            .brand:hover .brand-logo {
                transform: none;
            }
        }

        /* ── focus-visible for accessibility ── */
        .input-wrap input:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: -2px;
        }

        .btn-submit:focus-visible {
            outline: 3px solid var(--blue);
            outline-offset: 3px;
        }

        .back-link:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 4px;
            border-radius: 4px;
        }

        .toggle-pwd:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 0px;
            border-radius: var(--radius-sm);
        }

        .form-extra .forgot-link:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 3px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <!-- ─── Background Orbs ─── -->
    <div class="bg-orbs" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div class="bg-overlay" aria-hidden="true"></div>

    <!-- ─── Login Card ─── -->
    <div class="login-wrapper">
        <div class="login-card" id="tiltCard">

            <!-- Brand dengan logo gambar -->
            <div class="brand">
                <img src="{{ asset('images/mireka/logo-cap.svg') }}"
                     alt="Mitra Reka"
                     class="brand-logo">
                <div class="brand-text">
                    Mitra Reka
                    <small>Infrastruktur</small>
                </div>
            </div>

            <!-- Header -->
            <div class="login-header">
                <span class="badge">
                    <i class="fas fa-shield-alt"></i>
                    Admin
                </span>
                <h1>Masuk Dashboard</h1>
                <p>Gunakan kredensial yang diberikan untuk mengelola sistem.</p>
            </div>

            <!-- Alerts -->
            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.login.store') }}" method="POST" class="login-form">
                @csrf

                <!-- Username -->
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <div class="input-wrap">
                        <input
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        placeholder="Masukkan username"
                        required
                        autofocus
                        />
                    </div>
                </div>

                <!-- Password with toggle -->
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-wrap">
                        <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="••••••••"
                        required
                        />
                        <button
                        type="button"
                        class="toggle-pwd"
                        id="togglePassword"
                        aria-label="Tampilkan atau sembunyikan password"
                        tabindex="0"
                        >
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Extra: Remember + Forgot -->
            <div class="form-extra">
                <label class="remember">
                    <input type="checkbox" name="remember" />
                    <span>Ingat saya</span>
                </label>
                {{-- <a href="#" class="forgot-link">Lupa password?</a> --}}
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-submit">
                <span>Masuk</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <!-- Back link -->
        <a href="/" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali ke website
        </a>

    </div>
</div>

<!-- ─── 3D Tilt & Password Toggle Script ─── -->
<script>
    (function() {
        'use strict';

        // ── 3D Tilt ──
        const card = document.getElementById('tiltCard');
        if (card) {
            const isMobile = window.matchMedia('(max-width: 767px)');
            let active = !isMobile.matches;
            let bounds = card.getBoundingClientRect();
            let centerX = bounds.left + bounds.width / 2;
            let centerY = bounds.top + bounds.height / 2;

            const maxRotateX = 4;
            const maxRotateY = 6;

            function updateBounds() {
                const rect = card.getBoundingClientRect();
                bounds = rect;
                centerX = rect.left + rect.width / 2;
                centerY = rect.top + rect.height / 2;
            }

            function handleMove(e) {
                if (!active) return;
                let clientX, clientY;
                if (e.type === 'mousemove') {
                    clientX = e.clientX;
                    clientY = e.clientY;
                } else if (e.type === 'touchmove') {
                    const touch = e.touches[0];
                    if (!touch) return;
                    clientX = touch.clientX;
                    clientY = touch.clientY;
                } else {
                    return;
                }

                const deltaX = (clientX - centerX) / bounds.width;
                const deltaY = (clientY - centerY) / bounds.height;
                const rotateY = deltaX * maxRotateY * 2;
                const rotateX = -deltaY * maxRotateX * 2;

                card.style.transform =
                    `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(2px)`;
            }

            function handleLeave() {
                if (!active) return;
                card.style.transform = 'rotateX(0deg) rotateY(0deg) translateZ(0px)';
            }

            function handleResize() {
                updateBounds();
                const nowMobile = isMobile.matches;
                if (nowMobile !== !active) {
                    active = !nowMobile;
                    if (!active) {
                        card.style.transform = 'rotateX(0deg) rotateY(0deg) translateZ(0px)';
                    }
                }
            }

            const throttledMove = (fn) => {
                let timer = null;
                return function(...args) {
                    if (timer) return;
                    timer = requestAnimationFrame(() => {
                        fn.apply(this, args);
                        timer = null;
                    });
                };
            };

            const onMove = throttledMove(handleMove);

            document.addEventListener('mousemove', onMove);
            document.addEventListener('touchmove', onMove, { passive: true });

            card.addEventListener('mouseleave', handleLeave);
            card.addEventListener('touchend', handleLeave);
            card.addEventListener('touchcancel', handleLeave);

            window.addEventListener('resize', handleResize);
            window.addEventListener('orientationchange', () => {
                setTimeout(handleResize, 200);
            });

            updateBounds();
            document.addEventListener('scroll', updateBounds, { passive: true });
        }

        // ── Password Toggle ──
        const toggleBtn = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        if (toggleBtn && passwordField) {
            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordField.type === 'password';
                passwordField.type = isPassword ? 'text' : 'password';
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                }
                passwordField.focus();
            });

            toggleBtn.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        }

    })();
</script>

</body>
</html>