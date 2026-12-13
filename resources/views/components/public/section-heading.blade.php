@props([
    'id' => null,
    'eyebrow' => null,
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
    <div class="max-w-2xl">
        @if ($eyebrow)
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-primary">
                <span class="h-1.5 w-1.5 rounded-full bg-crimson" aria-hidden="true"></span>
                {{ $eyebrow }}
            </span>
        @endif

        <h2 @if ($id) id="{{ $id }}" @endif class="mt-3 font-display text-[26px] font-bold leading-tight tracking-tight text-midnight sm:text-[34px] sm:leading-[42px]">
            {{ $title }}
        </h2>

        @if ($description)
            <p class="mt-3 text-[15px] leading-6 text-muted sm:text-base sm:leading-7">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionUrl)
        <a
            href="{{ $actionUrl }}"
            class="inline-flex shrink-0 items-center gap-2 self-start rounded-md border border-line bg-surface px-5 py-3 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:border-primary hover:bg-primary hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 sm:self-auto"
        >
            {{ $actionLabel }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    @endif
</div>
