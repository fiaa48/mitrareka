@php
    $icon = $icon ?? 'map';
@endphp

<svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
    @switch($icon)
        @case('traffic')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 20V4m10 16V4M5 8h14M5 16h14M8 4h8a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3Z" />
            @break

        @case('wave')
        @case('tide')
        @case('water')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 2-2M4 11c1.8 0 1.8-2 3.6-2s1.8 2 3.6 2S13 9 14.8 9s1.8 2 3.6 2M7 20h10" />
            @break

        @case('soil')
        @case('layers')
        @case('profile')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16M7 7c1.5 2 2.5 2 4 0m2 5c1.5 2 2.5 2 4 0M6 17c2 2 4 2 6 0" />
            @break

        @case('leaf')
        @case('environment')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19c8 0 14-6 14-14-8 0-14 6-14 14Zm0 0 8-8m-6.5 1.5c0 2.5 2 4.5 4.5 4.5" />
            @break

        @case('pin')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.4 7-12a7 7 0 1 0-14 0c0 6.6 7 12 7 12Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
            @break

        @case('radar')
        @case('scan')
        @case('drone')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h.01M4 12a8 8 0 0 1 16 0M7 12a5 5 0 0 1 10 0M12 12l5 7M8 19h8" />
            @break

        @case('bolt')
        @case('pulse')
            <path stroke-linecap="round" stroke-linejoin="round" d="m13 2-8 12h6l-1 8 9-13h-6l1-7Z" />
            @break

        @case('air')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h11a3 3 0 1 0-3-3M4 13h15a3 3 0 1 1-3 3M4 18h7" />
            @break

        @case('hammer')
            <path stroke-linecap="round" stroke-linejoin="round" d="m14 5 5 5M12 7l5 5M4 20l8-8m-3-3 6-6 6 6-6 6-6-6Z" />
            @break

        @case('crack')
            <path stroke-linecap="round" stroke-linejoin="round" d="m13 2-2 6 4 3-5 4 2 7M5 6h5M4 18h6M16 6h3M15 18h5" />
            @break

        @case('rebar')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h14M5 19h14M7 5v14m5-14v14m5-14v14M4 9h16M4 15h16" />
            @break

        @case('corrosion')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 4v6m10-6v6M5 10h14v4a7 7 0 0 1-14 0v-4Zm4 9 1.5-3 2 2 1.5-3 1 2" />
            @break

        @case('core')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8v18H8V3Zm0 4h8M8 12h8M8 17h8" />
            @break

        @case('map')
        @default
            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3-6-3Zm0 0V3m6 18V6" />
    @endswitch
</svg>
