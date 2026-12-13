@props(['href', 'active' => false, 'icon' => null])

<a
    href="{{ $href }}"
    @class([
        'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-colors duration-150 ease-out',
        'bg-primary text-white shadow-nav' => $active,
        'text-midnight-muted hover:bg-white/5 hover:text-white' => ! $active,
    ])
    @if ($active) aria-current="page" @endif
    @click="sidebarOpen = false"
>
    @if ($icon)
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
        </svg>
    @endif

    <span class="truncate">{{ $slot }}</span>
</a>
