@props(['news'])

@php
    $detailUrl = url('/berita/'.$news->slug);
    $publishedLabel = $news->published_at
        ? $news->published_at->locale('id')->translatedFormat('d F Y')
        : null;
    $publishedIso = $news->published_at?->toIso8601String();
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-line bg-surface shadow-[0_4px_20px_-2px_rgba(31,36,51,0.06)] transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_8px_24px_-4px_rgba(36,86,160,0.14)]">
    <a href="{{ $detailUrl }}" class="block aspect-[16/10] overflow-hidden bg-warm-gray">
        <img
            src="{{ $news->coverImageUrl() }}"
            alt="{{ $news->title }}"
            loading="lazy"
            decoding="async"
            class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
        >
    </a>

    <div class="flex flex-1 flex-col p-6">
        @if ($publishedLabel)
            <time datetime="{{ $publishedIso }}" class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">
                {{ $publishedLabel }}
            </time>
        @endif

        <h3 class="mt-2 font-display text-lg font-semibold leading-7 text-midnight">
            <a href="{{ $detailUrl }}" class="transition-colors duration-150 ease-out hover:text-primary">
                {{ $news->title }}
            </a>
        </h3>

        @if ($news->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-6 text-muted">
                {{ $news->excerpt }}
            </p>
        @endif

        <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors duration-150 ease-out group-hover:text-primary/80">
            Baca Selengkapnya
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
            </svg>
        </span>
    </div>
</article>
