@props(['items' => []])

<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-2 text-sm text-white/65">
        <li>
            <a href="{{ route('home') }}" class="transition-colors duration-150 ease-out hover:text-gold">
                Beranda
            </a>
        </li>

        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                <svg class="h-3.5 w-3.5 shrink-0 text-white/35" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>

                @if (! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="transition-colors duration-150 ease-out hover:text-gold">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-white" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
