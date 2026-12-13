@extends('layouts.public')

@section('title', $program->name)
@section('description', e(Str::limit(Str::squish(strip_tags($program->description)), 155)))

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-program-studi">
        <div class="container-page">
            <x-public.breadcrumb :items="[
                ['label' => 'Program Studi', 'url' => route('study-programs.index')],
                ['label' => $program->name],
            ]" />

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <span class="inline-flex rounded-sm bg-gold px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-midnight">
                    {{ $program->level }}
                </span>

                @if ($program->accreditation)
                    <span class="inline-flex rounded-sm bg-white/10 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-white">
                        Akreditasi {{ $program->accreditation }}
                    </span>
                @endif
            </div>

            <h1 id="judul-program-studi" class="mt-4 max-w-3xl break-words font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                {{ $program->name }}
            </h1>

            @if ($program->head_of_program)
                <p class="mt-4 inline-flex items-center gap-2 text-sm text-white/70">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                    </svg>
                    Ketua Program Studi: <span class="font-semibold text-white">{{ $program->head_of_program }}</span>
                </p>
            @endif
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-label="Detail program studi">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-lg border border-line bg-surface shadow-card">
                        <img
                            src="{{ $program->imageUrl() }}"
                            alt="Ilustrasi Program Studi {{ $program->name }}"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                        <h2 class="font-display text-xl font-bold text-midnight">
                            Tentang Program Studi
                        </h2>

                        <div class="mt-4 space-y-4 break-words text-[15px] leading-7 text-muted sm:text-base sm:leading-8">
                            <p class="whitespace-pre-line">{{ $program->description }}</p>
                        </div>

                        <dl class="mt-8 grid gap-4 border-t border-line pt-6 sm:grid-cols-2">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warm-gray text-primary">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84 50.637 50.637 0 0 0-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 3.133A55.378 55.378 0 0 1 12 8.443" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted/70">Jenjang</dt>
                                    <dd class="mt-1 text-sm font-semibold text-midnight">{{ $program->level }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warm-gray text-crimson">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted/70">Akreditasi</dt>
                                    <dd class="mt-1 text-sm font-semibold text-midnight">{{ $program->accreditation ?? 'Belum tersedia' }}</dd>
                                </div>
                            </div>

                            @if ($program->head_of_program)
                                <div class="flex items-start gap-3 sm:col-span-2">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-warm-gray text-primary">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted/70">Ketua Program Studi</dt>
                                        <dd class="mt-1 text-sm font-semibold text-midnight">{{ $program->head_of_program }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-8 border-t border-line pt-6">
                            <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                                </svg>
                                Lihat Semua Program Studi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
