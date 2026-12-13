@extends('layouts.public')

@section('title', 'Kontak')
@section('description', e($siteSetting?->address ?? $siteSetting?->tagline ?? 'Informasi kontak institusi.'))

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-kontak">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Kontak']]" />

            <h1 id="judul-halaman-kontak" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Kontak
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Hubungi institusi melalui alamat, telepon, surel, atau media sosial resmi berikut.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="informasi-kontak">
        <div class="container-page">
            <h2 id="informasi-kontak" class="sr-only">Informasi kontak</h2>

            <div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                <div class="rounded-lg bg-midnight p-6 text-white shadow-identity sm:p-8">
                    <h3 class="font-display text-xl font-bold text-white">Informasi Kontak</h3>

                    <dl class="mt-6 space-y-5">
                        @if ($siteSetting?->address)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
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
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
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
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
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
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-white/10 text-gold">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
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
                        <div class="mt-8 border-t border-white/10 pt-6">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/50">Media Sosial</p>
                            <div class="mt-3">
                                <x-public.social-links :site-setting="$siteSetting" variant="footer" />
                            </div>
                        </div>
                    @endif
                </div>

                <div class="rounded-lg border border-line bg-surface p-4 shadow-card-soft sm:p-5">
                    <div class="relative min-h-[360px] overflow-hidden rounded-md border border-line bg-warm-gray">
                        <svg class="absolute inset-0 h-full w-full text-line" aria-hidden="true">
                            <defs>
                                <pattern id="pola-peta" width="44" height="44" patternUnits="userSpaceOnUse">
                                    <path d="M44 0H0V44" fill="none" stroke="currentColor" stroke-width="1" />
                                </pattern>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#pola-peta)" />
                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                            <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-primary text-white shadow-card">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>

                            <p class="mt-4 font-display text-lg font-bold text-midnight">Peta Lokasi</p>

                            @if ($siteSetting?->address)
                                <p class="mt-1 max-w-sm text-sm leading-6 text-muted">{{ $siteSetting->address }}</p>

                                <a
                                    href="https://maps.google.com/?q={{ rawurlencode($siteSetting->address) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-5 inline-flex items-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90"
                                >
                                    Buka di Google Maps
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8" />
                                    </svg>
                                </a>
                            @else
                                <p class="mt-1 max-w-sm text-sm leading-6 text-muted">Alamat institusi belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
