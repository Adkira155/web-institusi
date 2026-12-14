@extends('layouts.public')

@section('title', $agenda->title)
@section('description', e(Str::limit(Str::squish(strip_tags($agenda->description)), 155)))

@section('content')
    @php
        $eventDate = $agenda->event_date;
        $endDate = $agenda->end_date;
        $dateLabel = $endDate && ! $endDate->equalTo($eventDate)
            ? $eventDate->locale('id')->translatedFormat('d F Y').' - '.$endDate->locale('id')->translatedFormat('d F Y')
            : $eventDate->locale('id')->translatedFormat('d F Y');
    @endphp

    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-agenda">
        <div class="container-page">
            <x-public.breadcrumb :items="[
                ['label' => 'Agenda', 'url' => route('agendas.index')],
                ['label' => $agenda->title],
            ]" />

            <h1 id="judul-agenda" class="mt-5 max-w-4xl break-words font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                {{ $agenda->title }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/70">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <time datetime="{{ $eventDate->toDateString() }}">{{ $dateLabel }}</time>
                </span>

                <span class="hidden h-1 w-1 rounded-full bg-white/30 sm:block" aria-hidden="true"></span>

                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    {{ $agenda->location }}
                </span>
            </div>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-label="Detail agenda">
        <div class="container-page">
            <article class="mx-auto max-w-3xl">
                <div class="overflow-hidden rounded-lg border border-line bg-surface shadow-card">
                    <img
                        src="{{ $agenda->imageUrl() }}"
                        alt="{{ $agenda->title }}"
                        loading="lazy"
                        decoding="async"
                        class="aspect-[16/9] w-full object-cover"
                    >
                </div>

                <div class="mt-8 rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                    <div class="grid gap-4 border-b border-line pb-6 sm:grid-cols-2">
                        <div class="rounded-md bg-warm-gray p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-primary">Waktu</p>
                            <p class="mt-2 text-sm font-semibold text-midnight">{{ $dateLabel }}</p>
                        </div>

                        <div class="rounded-md bg-warm-gray p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-primary">Lokasi</p>
                            <p class="mt-2 text-sm font-semibold text-midnight">{{ $agenda->location }}</p>
                        </div>
                    </div>

                    <div class="mt-6 whitespace-pre-line break-words text-[15px] leading-8 text-muted sm:text-base">
                        {{ $agenda->description }}
                    </div>

                    <div class="mt-8 border-t border-line pt-6">
                        <a href="{{ route('agendas.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            Kembali ke daftar agenda
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
