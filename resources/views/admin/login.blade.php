<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator Panel · Mitra Reka</title>
    @vite('resources/js/admin-login.jsx')
</head>
<body>
    <div id="admin-login-root"
         data-action="{{ route('admin.login.store') }}"
         data-token="{{ csrf_token() }}"
         data-old-username="{{ old('username') }}"
         data-status="{{ session('status') }}"
         data-error="{{ $errors->first() }}"
         data-home-url="{{ route('home') }}"
         data-logo-url="{{ asset('images/mireka/logo-cap.svg') }}"></div>
</body>
</html>
