<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi Karyawan') · Mitra Reka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root{--blue:#1769e0;--ink:#15233d;--muted:#667085;--line:#e7ebf2;--canvas:#f6f8fc}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font:14px Inter,Arial,sans-serif}.app-shell{min-height:100vh;display:flex}.sidebar{position:sticky;top:0;width:248px;height:100vh;padding:28px 16px;background:#fff;border-right:1px solid var(--line);display:flex;flex-direction:column}.brand{font-size:18px;font-weight:800;display:flex;align-items:center;gap:10px;padding:0 10px 30px}.brand i{background:var(--blue);color:#fff;width:27px;height:27px;border-radius:7px;display:grid;place-items:center;font-size:13px}.nav-link{display:flex;align-items:center;gap:13px;padding:12px 14px;margin:3px 0;border-radius:9px;text-decoration:none;color:#526079;font-weight:600}.nav-link i{width:18px;text-align:center}.nav-link:hover{background:#f2f6ff;color:var(--blue)}.nav-link.active{background:var(--blue);color:#fff;box-shadow:0 7px 16px #1769e03d}.logout{margin-top:auto;border:0;background:transparent;width:100%;font:inherit;cursor:pointer;text-align:left}.page{width:calc(100% - 248px);max-width:1350px;padding:30px 42px;margin:auto}.page-title{font-size:22px;margin:0 0 24px;font-weight:800}.card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 5px 18px rgba(24,39,75,.045)}.btn{border:0;border-radius:9px;padding:12px 16px;background:var(--blue);color:#fff;font:700 14px Inter;cursor:pointer;text-decoration:none;display:inline-flex;justify-content:center;align-items:center;gap:9px}.btn.secondary{background:#edf4ff;color:var(--blue)}.btn.outline{background:#fff;border:1px solid #cbd9f1;color:var(--blue)}.muted{color:var(--muted)}.notice{border-radius:10px;padding:13px 15px;margin-bottom:18px;background:#eff6ff;color:#1d4ed8}.notice.error{background:#fff1f2;color:#be123c}@media(max-width:800px){.sidebar{position:fixed;z-index:3;bottom:0;top:auto;width:100%;height:auto;padding:7px 8px;flex-direction:row;border-top:1px solid var(--line);border-right:0}.brand{display:none}.sidebar nav{display:flex;flex:1;justify-content:space-around}.nav-link{font-size:0;padding:11px 13px;margin:0}.nav-link i{font-size:18px}.logout{margin:0;width:auto}.page{width:100%;padding:24px 16px 86px}.hide-mobile{display:none}}
    </style>
    @yield('styles')
</head>
<body class="bg-[#f6f8fc] text-[#15233d] m-0 font-['Inter',Arial,sans-serif] text-[14px]">
    <div class="min-h-screen flex app-shell">
        <aside class="sidebar sticky top-0 w-[248px] h-screen p-7 bg-white border-r border-[#e7ebf2] flex flex-col max-[800px]:fixed max-[800px]:z-10 max-[800px]:bottom-0 max-[800px]:top-auto max-[800px]:w-full max-[800px]:h-auto max-[800px]:p-2 max-[800px]:flex-row max-[800px]:border-t max-[800px]:border-r-0">
            <div class="brand text-[18px] font-extrabold flex items-center gap-2.5 px-2.5 pb-7 max-[800px]:hidden">
                <i class="fa-solid fa-check bg-[#1769e0] text-white w-[27px] h-[27px] rounded-lg grid place-items-center text-[13px]"></i> Absensi
            </div>
            <nav class="max-[800px]:flex max-[800px]:flex-1 max-[800px]:justify-around">
                <a class="nav-link {{ request()->routeIs('attendance.dashboard') ? 'active bg-[#1769e0] text-white shadow-[0_7px_16px_#1769e03d]' : 'text-[#526079] hover:bg-[#f2f6ff] hover:text-[#1769e0]' }} flex items-center gap-3.5 py-3 px-3.5 my-1 rounded-xl font-semibold no-underline transition-all max-[800px]:text-[0px] max-[800px]:p-3 max-[800px]:m-0" href="{{ route('attendance.dashboard') }}">
                    <i class="fa-solid fa-house w-[18px] text-center max-[800px]:text-[18px]"></i><span class="max-[800px]:hidden">Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('attendance.method','attendance.office','attendance.field') ? 'active bg-[#1769e0] text-white shadow-[0_7px_16px_#1769e03d]' : 'text-[#526079] hover:bg-[#f2f6ff] hover:text-[#1769e0]' }} flex items-center gap-3.5 py-3 px-3.5 my-1 rounded-xl font-semibold no-underline transition-all max-[800px]:text-[0px] max-[800px]:p-3 max-[800px]:m-0" href="{{ route('attendance.method') }}">
                    <i class="fa-regular fa-calendar-check w-[18px] text-center max-[800px]:text-[18px]"></i><span class="max-[800px]:hidden">Absen</span>
                </a>
                <a class="nav-link {{ request()->routeIs('attendance.history') ? 'active bg-[#1769e0] text-white shadow-[0_7px_16px_#1769e03d]' : 'text-[#526079] hover:bg-[#f2f6ff] hover:text-[#1769e0]' }} flex items-center gap-3.5 py-3 px-3.5 my-1 rounded-xl font-semibold no-underline transition-all max-[800px]:text-[0px] max-[800px]:p-3 max-[800px]:m-0" href="{{ route('attendance.history') }}">
                    <i class="fa-regular fa-clock w-[18px] text-center max-[800px]:text-[18px]"></i><span class="max-[800px]:hidden">Riwayat Absensi</span>
                </a>
                <a class="nav-link {{ request()->routeIs('attendance.profile') ? 'active bg-[#1769e0] text-white shadow-[0_7px_16px_#1769e03d]' : 'text-[#526079] hover:bg-[#f2f6ff] hover:text-[#1769e0]' }} flex items-center gap-3.5 py-3 px-3.5 my-1 rounded-xl font-semibold no-underline transition-all max-[800px]:text-[0px] max-[800px]:p-3 max-[800px]:m-0" href="{{ route('attendance.profile') }}">
                    <i class="fa-regular fa-user w-[18px] text-center max-[800px]:text-[18px]"></i><span class="max-[800px]:hidden">Profil</span>
                </a>
            </nav>
            <form action="/absensi/logout" method="post" class="mt-auto max-[800px]:mt-0 max-[800px]:w-auto">
                @csrf
                <button class="nav-link logout w-full border-0 bg-transparent flex items-center gap-3.5 py-3 px-3.5 my-1 rounded-xl font-semibold text-[#ef4444] hover:bg-[#fef2f2] cursor-pointer text-left transition-all max-[800px]:text-[0px] max-[800px]:p-3 max-[800px]:m-0" type="submit">
                    <i class="fa-solid fa-arrow-right-from-bracket w-[18px] text-center max-[800px]:text-[18px]"></i><span class="max-[800px]:hidden">Logout</span>
                </button>
            </form>
        </aside>
        <main class="page w-[calc(100%-248px)] max-w-[1350px] py-[30px] px-[42px] mx-auto max-[800px]:w-full max-[800px]:px-4 max-[800px]:pt-6 max-[800px]:pb-[86px]">
            @yield('content')
        </main>
    </div>
    @yield('scripts')
</body>
</html>
