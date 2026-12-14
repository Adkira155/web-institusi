@props(['agenda'])

@php
    $detailUrl = route('agendas.show', $agenda->slug);
    $eventDate = $agenda->event_date;
    $dateLabel = $agenda->end_date && ! $agenda->end_date->equalTo($eventDate)
        ? $eventDate->locale('id')->translatedFormat('d M').' - '.$agenda->end_date->locale('id')->translatedFormat('d M Y')
        : $eventDate->locale('id')->translatedFormat('d F Y');
    $dateIso = $eventDate->toDateString();
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-line bg-surface shadow-card transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-card-hover">
    <a href="{{ $detailUrl }}" class="relative block aspect-[16/10] overflow-hidden bg-warm-gray">
        <img
            src="{{ $agenda->imageUrl() }}"
            alt="{{ $agenda->title }}"
            loading="lazy"
            decoding="async"
            class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
        >

        <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-md bg-midnight/85 px-3 py-2 text-xs font-semibold text-white backdrop-blur">
            <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <time datetime="{{ $dateIso }}">{{ $dateLabel }}</time>
        </span>
    </a>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-display text-lg font-semibold leading-7 text-midnight">
            <a href="{{ $detailUrl }}" class="transition-colors duration-150 ease-out hover:text-primary">
                {{ $agenda->title }}
            </a>
        </h3>

        <p class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-muted">
            <svg class="h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            {{ $agenda->location }}
        </p>

        <p class="mt-2 line-clamp-3 text-sm leading-6 text-muted">
            {{ Str::limit($agenda->description, 140) }}
        </p>

        <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors duration-150 ease-out group-hover:text-primary/80">
            Lihat Detail Agenda
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
            </svg>
        </span>
    </div>
</article>
