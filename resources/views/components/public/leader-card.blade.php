@props(['leader'])

<article class="grid gap-6 rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8 md:grid-cols-[220px_1fr] md:gap-8">
    <div class="overflow-hidden rounded-md border border-line bg-warm-gray">
        <img
            src="{{ $leader->photoUrl() }}"
            alt="Foto {{ $leader->name }}, {{ $leader->position }}"
            loading="lazy"
            decoding="async"
            class="aspect-[4/5] w-full object-cover md:h-full"
        >
    </div>

    <div class="min-w-0">
        <svg class="h-8 w-8 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M7.17 6A5.17 5.17 0 0 0 2 11.17V18h6.83v-6.83H5.17A2 2 0 0 1 7.17 9V6Zm10 0A5.17 5.17 0 0 0 12 11.17V18h6.83v-6.83h-3.66A2 2 0 0 1 17.17 9V6Z" />
        </svg>

        <div class="mt-3 whitespace-pre-line break-words text-[15px] leading-7 text-muted sm:text-base sm:leading-8">
            {{ $leader->content }}
        </div>

        <div class="mt-6 border-t border-line pt-5">
            <p class="font-display text-lg font-bold leading-7 text-midnight">
                {{ $leader->name }}
            </p>
            <p class="mt-1 text-sm font-semibold text-primary">
                {{ $leader->position }}
            </p>
        </div>
    </div>
</article>
