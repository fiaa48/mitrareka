@props([
    'title',
    'value',
    'icon',
    'colorTheme' => 'primary',
    'badgeText' => null,
    'badgeIcon' => null,
    'subtitle' => null,
    'url' => null
])

@php
    $themes = [
        'primary' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-500', 'hoverBg' => 'group-hover:bg-blue-500', 'borderHover' => 'hover:border-blue-200'],
        'info' => ['bg' => 'bg-cyan-50', 'text' => 'text-cyan-500', 'hoverBg' => 'group-hover:bg-cyan-500', 'borderHover' => 'hover:border-cyan-200'],
        'success' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-500', 'hoverBg' => 'group-hover:bg-emerald-500', 'borderHover' => 'hover:border-emerald-200'],
        'warning' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-500', 'hoverBg' => 'group-hover:bg-amber-500', 'borderHover' => 'hover:border-amber-200'],
        'error' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-500', 'hoverBg' => 'group-hover:bg-rose-500', 'borderHover' => 'hover:border-rose-200'],
        'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-500', 'hoverBg' => 'group-hover:bg-purple-500', 'borderHover' => 'hover:border-purple-200'],
        'orange' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-500', 'hoverBg' => 'group-hover:bg-orange-500', 'borderHover' => 'hover:border-orange-200'],
    ];
    $theme = $themes[$colorTheme] ?? $themes['primary'];
@endphp

<{{ $url ? 'a' : 'div' }} {{ $url ? 'href='.$url : '' }} {{ $attributes->merge(['class' => 'group relative bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300 overflow-hidden flex flex-col justify-between ' . ($url ? 'cursor-pointer hover:shadow-xl ' : '') . $theme['borderHover']]) }} style="text-decoration: none;">
    <!-- Ghost icon -->
    <div class="absolute top-0 right-0 p-4 opacity-5 transition-transform duration-500 pointer-events-none group-hover:scale-150 group-hover:-rotate-12 {{ $theme['text'] }}">
        <i class="{{ $icon }}" style="font-size: 5rem;"></i>
    </div>

    <div class="flex items-center justify-between mb-4 relative z-10">
        <div class="w-12 h-12 rounded-xl flex justify-center items-center transition-colors duration-300 shadow-sm group-hover:text-white {{ $theme['bg'] }} {{ $theme['text'] }} {{ $theme['hoverBg'] }}">
            <i class="{{ $icon }} text-xl"></i>
        </div>

        @if($badgeText)
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold border border-slate-100 {{ $theme['bg'] }} {{ $theme['text'] }}">
                @if($badgeIcon)
                    <i class="{{ $badgeIcon }}"></i>
                @endif
                {{ $badgeText }}
            </span>
        @endif
    </div>

    <div class="relative z-10 w-full min-w-0">
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1 truncate m-0">{{ $title }}</p>
        <p class="font-black text-slate-900 tracking-tighter truncate m-0 {{ strlen((string)$value) > 12 ? 'text-[12px] sm:text-[14px] lg:text-[16px] xl:text-[18px]' : 'text-sm sm:text-base lg:text-lg xl:text-xl 2xl:text-2xl' }}">
            {{ $value }}
        </p>
        @if($subtitle)
            <p class="text-[9px] text-slate-500 font-bold mt-1 truncate m-0">{{ $subtitle }}</p>
        @endif
    </div>
</{{ $url ? 'a' : 'div' }}>
