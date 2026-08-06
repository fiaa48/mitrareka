<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Absensi · Mitra Reka</title>
    @vite('resources/js/attendance-login.jsx')
</head>
<body>
    <div id="attendance-login-root"
         data-action="{{ route('attendance.login.store') }}"
         data-token="{{ csrf_token() }}"
         data-old-login="{{ old('login') }}"
         data-status="{{ session('status') }}"
         data-error="{{ $errors->first() }}"
         data-home-url="{{ route('home') }}"
         data-logo-url="{{ asset('images/mireka/logo-cap.svg') }}"></div>
</body>
</html>
