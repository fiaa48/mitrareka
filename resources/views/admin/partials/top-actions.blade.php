@php
    $adminProfile = \App\Models\AdminProfile::current();
    $adminPhoto = $adminProfile->photoUrl();
    $adminUnreadMessagesCount = $unreadMessagesCount ?? \App\Models\ContactMessage::query()->whereNull('read_at')->count();
@endphp

<div class="flex items-center gap-3 rounded-full bg-white px-3 py-2 shadow-sm shadow-black/5">
    <button type="button" data-admin-theme-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#fff3df] text-[#f39a1e] transition hover:bg-[#f39a1e] hover:text-white" aria-label="Ganti tema gelap terang">
        <svg data-admin-theme-icon="sun" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" />
            <path d="M12 20v2" />
            <path d="m4.93 4.93 1.41 1.41" />
            <path d="m17.66 17.66 1.41 1.41" />
            <path d="M2 12h2" />
            <path d="M20 12h2" />
            <path d="m6.34 17.66-1.41 1.41" />
            <path d="m19.07 4.93-1.41 1.41" />
        </svg>
        <svg data-admin-theme-icon="moon" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M20.99 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 20.99 12.79Z" />
        </svg>
    </button>

    <a href="/admin/pesan-masuk" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-[#4b5565] transition hover:bg-[#f7f4ee] hover:text-[#0f3d3e]" aria-label="Notifikasi pesan masuk">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 7h18s-3 0-3-7" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </svg>
        @if ($adminUnreadMessagesCount > 0)
            <span class="absolute -right-0.5 -top-0.5 grid min-h-4 min-w-4 place-items-center rounded-full bg-[#f39a1e] px-1 text-[10px] font-black text-[#07113d]">{{ $adminUnreadMessagesCount }}</span>
        @endif
    </a>

    <a href="/admin/profil" class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#d6eadf] ring-4 ring-[#f1f5f4] transition hover:ring-[#d6eadf]" aria-label="Profil admin">
        @if ($adminPhoto)
            <img src="{{ $adminPhoto }}" alt="{{ $adminProfile->name }}" class="h-11 w-11 rounded-full object-cover">
        @else
            <span class="grid h-11 w-11 place-items-center rounded-full bg-[#0f3d3e] text-xs font-black text-white">{{ strtoupper(substr($adminProfile->name, 0, 2)) }}</span>
        @endif
    </a>
</div>
