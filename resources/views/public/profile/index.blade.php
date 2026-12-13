@extends('layouts.public')

@section('title', 'Profil')
@section('description', e($siteSetting?->tagline ?? $siteSetting?->footer_text ?? 'Profil institusi.'))

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-profil">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Profil']]" />

            <h1 id="judul-halaman-profil" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Profil Institusi
            </h1>

            @if ($siteSetting?->tagline)
                <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                    {{ $siteSetting->tagline }}
                </p>
            @endif
        </div>
    </section>

    <section class="bg-surface py-12 lg:py-16" aria-labelledby="judul-identitas">
        <div class="container-page">
            <x-public.section-heading
                id="judul-identitas"
                eyebrow="Identitas"
                title="Ringkasan Identitas Institusi"
                description="Informasi resmi mengenai institusi, alamat, dan layanan yang dapat dihubungi."
            />

            <div class="mt-8 overflow-hidden rounded-lg bg-midnight p-6 text-white shadow-identity sm:p-8">
                <div class="grid gap-8 md:grid-cols-[auto_1fr] md:items-start">
                    <div class="flex items-center gap-4 md:flex-col md:items-start">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-md bg-white/10">
                            <img
                                src="{{ $siteSetting?->logoUrl() ?? asset('images/placeholder/logo.svg') }}"
                                alt="Logo {{ $siteSetting?->institution_name ?? config('app.name') }}"
                                loading="lazy"
                                decoding="async"
                                class="h-16 w-16 object-contain"
                            >
                        </div>

                        @if ($siteSetting?->abbreviation)
                            <span class="inline-flex rounded-sm bg-gold px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-midnight">
                                {{ $siteSetting->abbreviation }}
                            </span>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <h2 class="font-display text-2xl font-bold leading-8 text-white">
                            {{ $siteSetting?->institution_name ?? config('app.name') }}
                        </h2>

                        @if ($siteSetting?->tagline)
                            <p class="mt-2 text-sm leading-6 text-white/70">
                                {{ $siteSetting->tagline }}
                            </p>
                        @endif

                        <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                            @if ($siteSetting?->address)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/50">Alamat</dt>
                                        <dd class="mt-1 text-sm leading-6 text-white/80">{{ $siteSetting->address }}</dd>
                                    </div>
                                </div>
                            @endif

                            @if ($siteSetting?->phone)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293a1.125 1.125 0 0 1-1.21.38 12.035 12.035 0 0 1-7.143-7.143 1.125 1.125 0 0 1 .38-1.21l1.293-.97c.348-.261.529-.688.438-1.107L6.81 3.402A1.125 1.125 0 0 0 5.719 2.55H4.5A2.25 2.25 0 0 0 2.25 4.8v1.95Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/50">Telepon</dt>
                                        <dd class="mt-1 text-sm leading-6 text-white/80">
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSetting->phone) }}" class="transition-colors duration-150 ease-out hover:text-gold">
                                                {{ $siteSetting->phone }}
                                            </a>
                                        </dd>
                                    </div>
                                </div>
                            @endif

                            @if ($siteSetting?->email)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/50">Surel</dt>
                                        <dd class="mt-1 text-sm leading-6 text-white/80">
                                            <a href="mailto:{{ $siteSetting->email }}" class="transition-colors duration-150 ease-out hover:text-gold">
                                                {{ $siteSetting->email }}
                                            </a>
                                        </dd>
                                    </div>
                                </div>
                            @endif

                            @if ($siteSetting?->service_hours)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/50">Jam Layanan</dt>
                                        <dd class="mt-1 text-sm leading-6 text-white/80">{{ $siteSetting->service_hours }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        @if ($siteSetting)
                            <div class="mt-6">
                                <x-public.social-links :site-setting="$siteSetting" variant="footer" />
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($leaderMessages->isNotEmpty())
        <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="judul-sambutan-lengkap">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-sambutan-lengkap"
                    eyebrow="Sambutan"
                    title="Sambutan Pimpinan"
                    description="Pesan dan arahan dari pimpinan institusi bagi seluruh sivitas akademika."
                />

                <div class="mt-8 space-y-6">
                    @foreach ($leaderMessages as $leader)
                        <x-public.leader-card :leader="$leader" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($visions->isNotEmpty() || $missions->isNotEmpty() || $objectives->isNotEmpty())
        <section class="bg-surface py-12 lg:py-16" aria-labelledby="judul-visi-misi-tujuan">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-visi-misi-tujuan"
                    eyebrow="Arah Institusi"
                    title="Visi, Misi, dan Tujuan"
                    description="Landasan dan komitmen institusi dalam penyelenggaraan pendidikan tinggi."
                />

                <div class="mt-8 space-y-6">
                    @if ($visions->isNotEmpty())
                        <article class="rounded-lg bg-midnight p-6 text-white shadow-identity sm:p-8">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-gold text-midnight">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </span>
                                <h3 class="font-display text-xl font-bold text-white">Visi</h3>
                            </div>

                            <div class="mt-4 space-y-4 break-words text-[15px] leading-7 text-white/80 sm:text-base sm:leading-8">
                                @foreach ($visions as $vision)
                                    <p class="whitespace-pre-line">{{ $vision->content }}</p>
                                @endforeach
                            </div>
                        </article>
                    @endif

                    <div class="grid gap-6 lg:grid-cols-2">
                        @if ($missions->isNotEmpty())
                            <article class="rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-primary text-white">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                                        </svg>
                                    </span>
                                    <h3 class="font-display text-xl font-bold text-midnight">Misi</h3>
                                </div>

                                <ol class="mt-5 space-y-4">
                                    @foreach ($missions as $index => $mission)
                                        <li class="flex gap-3 text-[15px] leading-7 text-muted">
                                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="whitespace-pre-line">{{ $mission->content }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </article>
                        @endif

                        @if ($objectives->isNotEmpty())
                            <article class="rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-crimson/10 text-crimson">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </span>
                                    <h3 class="font-display text-xl font-bold text-midnight">Tujuan</h3>
                                </div>

                                <ol class="mt-5 space-y-4">
                                    @foreach ($objectives as $index => $objective)
                                        <li class="flex gap-3 text-[15px] leading-7 text-muted">
                                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-crimson/10 text-xs font-bold text-crimson">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="whitespace-pre-line">{{ $objective->content }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </article>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
