@props(['program'])

@php
    $detailUrl = route('study-programs.show', $program->slug);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-line bg-surface shadow-card-soft transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-card-hover">
    <div class="relative aspect-[16/9] overflow-hidden bg-warm-gray">
        <img
            src="{{ $program->imageUrl() }}"
            alt="Ilustrasi Program Studi {{ $program->name }}"
            loading="lazy"
            decoding="async"
            class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
        >
        <span class="absolute left-4 top-4 rounded-sm bg-primary px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-white">
            {{ $program->level }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-start justify-between gap-3">
            <h3 class="font-display text-lg font-semibold leading-7 text-midnight">
                <a href="{{ $detailUrl }}" class="transition-colors duration-150 ease-out hover:text-primary">
                    {{ $program->name }}
                </a>
            </h3>

            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-warm-gray text-primary">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84 50.637 50.637 0 0 0-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 3.133A55.378 55.378 0 0 1 12 8.443" />
                </svg>
            </span>
        </div>

        <p class="mt-2 line-clamp-3 text-sm leading-6 text-muted">
            {{ $program->description }}
        </p>

        @if ($program->head_of_program)
            <p class="mt-3 flex items-start gap-2 text-xs leading-5 text-muted">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
                <span>
                    Ketua Prodi:
                    <span class="font-semibold text-midnight">{{ $program->head_of_program }}</span>
                </span>
            </p>
        @endif

        <div class="mt-auto flex items-center justify-between gap-3 border-t border-line pt-4">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted">
                Akreditasi
                <span class="rounded-sm bg-crimson/10 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-crimson">
                    {{ $program->accreditation ?? 'Belum tersedia' }}
                </span>
            </span>

            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                Lihat Detail
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</article>
