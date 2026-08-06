<details class="sidebar-services" {{ request()->routeIs('layanan.*') || request()->routeIs('admin.survey-services.*') || request()->is('admin/layanan*') || request()->is('admin/services*') ? 'open' : '' }}>
    <summary><i class="fas fa-cubes"></i> Layanan</summary>
    <a href="{{ route('layanan.index') }}" class="sidebar-service-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}"><i class="fas fa-list"></i> Semua Layanan</a>
    <a href="{{ route('admin.survey-services.index') }}" class="sidebar-service-link {{ request()->routeIs('admin.survey-services.*') ? 'active' : '' }}"><i class="fas fa-map-marked-alt"></i> Jasa Survei</a>
</details>
