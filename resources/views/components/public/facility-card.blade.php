@props(['facility', 'href' => null])

@php
    $targetUrl = $href ?: $facility->imageUrl();
@endphp

<a
    href="{{ $targetUrl }}"
    @if (! $href)
        @click.prevent="$dispatch('open-facility', { name: @js($facility->name), description: @js($facility->description ?? ''), image: @js($facility->imageUrl()) })"
    @endif
    class="group relative block overflow-hidden rounded-md border border-line bg-midnight shadow-gallery focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
    aria-label="{{ $href ? 'Buka halaman fasilitas' : 'Lihat detail fasilitas '.$facility->name }}"
>
    <img
        src="{{ $facility->imageUrl() }}"
        alt="Fasilitas {{ $facility->name }}"
        loading="lazy"
        decoding="async"
        class="aspect-[4/3] w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
    >

    <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/40 to-transparent" aria-hidden="true"></div>

    <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-3 p-5">
        <span class="font-display text-base font-semibold text-white sm:text-lg">
            {{ $facility->name }}
        </span>

        @if ($href)
            <svg class="h-5 w-5 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
            </svg>
        @else
            <svg class="h-5 w-5 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
            </svg>
        @endif
    </span>
</a>
