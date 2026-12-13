@props(['announcement'])

@php
    $announcementUrl = route('announcements.show', $announcement->slug);
@endphp

<li>
    <a href="{{ $announcementUrl }}" class="group flex items-center gap-4 p-5 transition-colors duration-150 ease-out hover:bg-warm-gray sm:gap-6 sm:p-6">
        <span class="flex w-14 shrink-0 flex-col items-center justify-center rounded-md bg-warm-gray px-2 py-2 text-center group-hover:bg-surface">
            <span class="font-display text-xl font-bold leading-none text-midnight">
                {{ $announcement->published_at->locale('id')->translatedFormat('d') }}
            </span>
            <span class="mt-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">
                {{ $announcement->published_at->locale('id')->translatedFormat('M') }}
            </span>
        </span>

        <span class="min-w-0 flex-1">
            <span class="block font-display text-base font-semibold leading-6 text-midnight transition-colors duration-150 ease-out group-hover:text-primary sm:text-lg">
                {{ $announcement->title }}
            </span>
            <span class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                <time datetime="{{ $announcement->published_at->toIso8601String() }}">
                    Dipublikasikan {{ $announcement->published_at->locale('id')->translatedFormat('d F Y') }}
                </time>
                @if ($announcement->expires_at)
                    <span class="h-1 w-1 rounded-full bg-muted/50" aria-hidden="true"></span>
                    <span>Berlaku hingga {{ $announcement->expires_at->locale('id')->translatedFormat('d F Y') }}</span>
                @endif
            </span>
        </span>

        <svg class="h-5 w-5 shrink-0 text-muted transition-colors duration-150 ease-out group-hover:text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
    </a>
</li>
