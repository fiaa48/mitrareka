<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/admin" class="brand-link">
            <span style="display:flex;width:44px;height:44px;flex:0 0 44px;align-items:center;justify-content:center;overflow:hidden;border-radius:50%;background:#fff;"><img src="{{ asset('images/mireka/logo-cap.svg') }}" alt="Mitra Reka" style="width:36px;height:36px;object-fit:contain;"></span>
            <div class="brand-text">
                Mitra Reka
                <small>Infrastruktur</small>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        @include('admin.partials.service-sidebar-menu')
        <a href="/admin/portfolio" class="{{ request()->is('admin/portfolio*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Portofolio
        </a>
        <a href="/admin/inventaris" class="{{ request()->is('admin/inventaris*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i> Inventaris
        </a>
        <a href="{{ route('admin.company-profile.edit') }}" class="{{ request()->routeIs('admin.company-profile.edit') ? 'active' : '' }}">
            <i class="fas fa-building"></i> Profil Perusahaan
        </a>
        <a href="{{ route('admin.legalities.edit') }}" class="{{ request()->routeIs('admin.legalities.edit') ? 'active' : '' }}">
            <i class="fas fa-file-shield"></i> Legalitas
        </a>

        <div class="nav-label" style="margin-top:12px;">Manajemen</div>

        <a href="/admin/karyawan" class="{{ request()->is('admin/karyawan*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Karyawan
        </a>
        <details class="sidebar-services" {{ request()->is('admin/absensi*') || request()->routeIs('admin.attendance.qr.index') || request()->routeIs('admin.work-locations.index') ? 'open' : '' }}>
            <summary><i class="fas fa-clipboard-check"></i> Absensi</summary>
            <a href="/admin/absensi" class="sidebar-service-link {{ request()->is('admin/absensi') ? 'active' : '' }}"><i class="fas fa-list-ul"></i> Data Absensi</a>
            <a href="{{ route('admin.attendance.qr.index') }}" class="sidebar-service-link {{ request()->routeIs('admin.attendance.qr.index') ? 'active' : '' }}"><i class="fas fa-qrcode"></i> QR Code</a>
            {{-- <a href="{{ route('admin.work-locations.index') }}" class="sidebar-service-link {{ request()->routeIs('admin.work-locations.index') ? 'active' : '' }}"><i class="fas fa-building"></i> Lokasi Kerja</a> --}}
        </details>
        <a href="/admin/pesan-masuk" style="justify-content:space-between;" class="{{ request()->is('admin/pesan-masuk*') ? 'active' : '' }}">
            <span style="display:flex;align-items:center;gap:12px;"><i class="fas fa-envelope"></i> Pesan Masuk</span>
            @if (($unreadMessagesCount ?? 0) > 0)
                <span class="badge-nav">{{ $unreadMessagesCount }}</span>
            @endif
        </a>
        <a href="/admin/admins" class="{{ request()->is('admin/admins*') ? 'active' : '' }}">
            <i class="fas fa-user-shield"></i> Manajemen Admin
        </a>
    </nav>
    <div style="margin-top: auto; padding: 0 16px 24px;">
        <form action="/admin/logout" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="display:flex; align-items:center; gap:12px; width:100%; padding:10px 14px; border:none; border-radius:10px; background:rgba(239,68,68,0.1); color:#ef4444; font-size:0.875rem; font-weight:600; cursor:pointer; transition:background 0.2s;" onmouseover="this.style.background='rgba(239,68,68,0.15)'" onmouseout="this.style.background='rgba(239,68,68,0.1)'">
                <i class="fas fa-sign-out-alt" style="width:20px; text-align:center; font-size:1rem;"></i> Keluar
            </button>
        </form>
    </div>
</aside>
