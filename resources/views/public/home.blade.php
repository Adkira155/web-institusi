@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <x-public.hero-slider :slides="$heroSlides" />

    @if ($leaderMessage)
        <section id="sambutan" class="bg-surface py-16 lg:py-20" aria-labelledby="judul-sambutan">
            <div class="container-page">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-16">
                    <div class="relative lg:col-span-5">
                        <div class="absolute -inset-3 -z-10 rounded-lg bg-gold/40" aria-hidden="true"></div>

                        <div class="overflow-hidden rounded-lg border border-line bg-warm-gray shadow-[0_12px_40px_-12px_rgba(31,36,51,0.25)]">
                            <img
                                src="{{ $leaderMessage->photoUrl() }}"
                                alt="Foto {{ $leaderMessage->name }}, {{ $leaderMessage->position }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-[4/5] w-full object-cover"
                            >
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-primary">
                            <span class="h-1.5 w-1.5 rounded-full bg-crimson" aria-hidden="true"></span>
                            Sambutan Pimpinan
                        </span>

                        <h2 id="judul-sambutan" class="mt-3 font-display text-[26px] font-bold leading-tight tracking-tight text-midnight sm:text-[34px] sm:leading-[42px]">
                            Pesan dari Pimpinan Institusi
                        </h2>

                        <svg class="mt-6 h-10 w-10 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M7.17 6A5.17 5.17 0 0 0 2 11.17V18h6.83v-6.83H5.17A2 2 0 0 1 7.17 9V6Zm10 0A5.17 5.17 0 0 0 12 11.17V18h6.83v-6.83h-3.66A2 2 0 0 1 17.17 9V6Z" />
                        </svg>

                        <blockquote class="mt-3 text-base leading-7 text-muted sm:text-lg sm:leading-8">
                            {{ $leaderMessage->content }}
                        </blockquote>

                        <div class="mt-8 flex flex-col gap-5 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-display text-xl font-bold leading-7 text-midnight">
                                    {{ $leaderMessage->name }}
                                </p>
                                <p class="mt-1 text-sm font-semibold text-primary">
                                    {{ $leaderMessage->position }}
                                </p>
                            </div>

                            <a
                                href="{{ url('/profil') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-6 py-3 text-[15px] font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                            >
                                Selengkapnya
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($latestNews->isNotEmpty())
        <section id="berita" class="bg-warm-gray py-16 lg:py-20" aria-labelledby="judul-berita">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-berita"
                    eyebrow="Informasi Kampus"
                    title="Berita Terbaru"
                    description="Ikuti perkembangan kegiatan, prestasi, dan inovasi terbaru dari lingkungan institusi."
                    action-label="Lihat Semua Berita"
                    :action-url="url('/berita')"
                />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestNews as $news)
                        <x-public.news-card :news="$news" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($announcements->isNotEmpty())
        <section id="pengumuman" class="bg-surface py-16 lg:py-20" aria-labelledby="judul-pengumuman">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-pengumuman"
                    eyebrow="Informasi Akademik"
                    title="Pengumuman Aktif"
                    description="Daftar pengumuman yang masih berlaku beserta tanggal publikasinya."
                    action-label="Lihat Semua Pengumuman"
                    :action-url="url('/pengumuman')"
                />

                <ul class="mt-10 divide-y divide-line overflow-hidden rounded-lg border border-line bg-surface shadow-[0_4px_20px_-2px_rgba(31,36,51,0.05)]">
                    @foreach ($announcements as $announcement)
                        @php
                            $announcementUrl = url('/pengumuman/'.$announcement->slug);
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
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($vision || $missions->isNotEmpty())
        <section id="visi-misi" class="bg-warm-gray py-16 lg:py-20" aria-labelledby="judul-visi-misi">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-visi-misi"
                    eyebrow="Arah Institusi"
                    title="Visi dan Misi"
                    description="Komitmen institusi dalam menyelenggarakan pendidikan yang bermutu dan berdampak."
                />

                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    @if ($vision)
                        <article class="flex h-full flex-col rounded-md bg-midnight p-6 text-white shadow-[0_4px_20px_-2px_rgba(31,36,51,0.06)] sm:p-8">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-md bg-gold text-midnight">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </span>

                            <h3 class="mt-5 font-display text-xl font-bold leading-7 text-white">
                                Visi
                            </h3>

                            <p class="mt-3 text-[15px] leading-7 text-white/80 sm:text-base">
                                {{ $vision->content }}
                            </p>
                        </article>
                    @endif

                    @if ($missions->isNotEmpty())
                        <article class="flex h-full flex-col rounded-md border border-line bg-surface p-6 shadow-[0_4px_20px_-2px_rgba(31,36,51,0.05)] sm:p-8">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-md bg-primary text-white">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                                </svg>
                            </span>

                            <h3 class="mt-5 font-display text-xl font-bold leading-7 text-midnight">
                                Misi
                            </h3>

                            <ul class="mt-3 space-y-3">
                                @foreach ($missions as $mission)
                                    <li class="flex gap-3 text-[15px] leading-6 text-muted">
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span>{{ $mission->content }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($studyPrograms->isNotEmpty())
        <section id="program-studi" class="bg-surface py-16 lg:py-20" aria-labelledby="judul-program-studi">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-program-studi"
                    eyebrow="Pilihan Studi"
                    title="Program Studi"
                    description="Jelajahi program studi dengan jenjang dan akreditasi yang sesuai dengan minat Anda."
                    action-label="Lihat Semua Program Studi"
                    :action-url="url('/program-studi')"
                />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($studyPrograms as $program)
                        <x-public.program-card :program="$program" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($facilities->isNotEmpty())
        <section id="fasilitas" class="bg-warm-gray py-16 lg:py-20" aria-labelledby="judul-fasilitas">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-fasilitas"
                    eyebrow="Sarana Belajar"
                    title="Fasilitas Kampus"
                    description="Lingkungan belajar yang nyaman dan lengkap untuk mendukung kegiatan akademik maupun non-akademik."
                    action-label="Lihat Semua Fasilitas"
                    :action-url="url('/fasilitas')"
                />

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <a
                            href="{{ url('/fasilitas') }}"
                            class="group relative block overflow-hidden rounded-md border border-line bg-midnight shadow-[0_4px_20px_-2px_rgba(31,36,51,0.08)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        >
                            <img
                                src="{{ $facility->imageUrl() }}"
                                alt="Fasilitas {{ $facility->name }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-[4/3] w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/40 to-transparent" aria-hidden="true"></div>

                            <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-3 p-5">
                                <span class="font-display text-base font-semibold text-white sm:text-lg">
                                    {{ $facility->name }}
                                </span>
                                <svg class="h-5 w-5 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section id="testimoni" class="bg-surface py-16 lg:py-20" aria-labelledby="judul-testimoni">
            <div class="container-page">
                <x-public.section-heading
                    id="judul-testimoni"
                    eyebrow="Suara Mereka"
                    title="Testimoni"
                    description="Pengalaman mahasiswa, alumni, dan mitra tentang belajar dan berkolaborasi bersama institusi."
                />

                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    @foreach ($testimonials as $testimonial)
                        @php
                            $originLabels = [
                                'mahasiswa' => 'Mahasiswa',
                                'alumni' => 'Alumni',
                                'mitra' => 'Mitra Industri',
                            ];
                        @endphp

                        <article class="flex h-full flex-col rounded-md border border-line bg-surface p-6 shadow-[0_4px_20px_-2px_rgba(31,36,51,0.05)] transition-colors duration-150 ease-out hover:border-primary/30 sm:p-8">
                            <svg class="h-8 w-8 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M7.17 6A5.17 5.17 0 0 0 2 11.17V18h6.83v-6.83H5.17A2 2 0 0 1 7.17 9V6Zm10 0A5.17 5.17 0 0 0 12 11.17V18h6.83v-6.83h-3.66A2 2 0 0 1 17.17 9V6Z" />
                            </svg>

                            <p class="mt-4 flex-1 text-[15px] leading-7 text-muted sm:text-base sm:leading-8">
                                {{ $testimonial->content }}
                            </p>

                            <div class="mt-6 flex items-center gap-4 border-t border-line pt-5">
                                <img
                                    src="{{ $testimonial->photoUrl() }}"
                                    alt="Foto {{ $testimonial->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-12 w-12 shrink-0 rounded-full object-cover"
                                >

                                <div class="min-w-0">
                                    <p class="truncate font-display text-base font-semibold text-midnight">
                                        {{ $testimonial->name }}
                                    </p>
                                    <p class="mt-0.5 text-xs font-semibold uppercase tracking-[0.12em] text-primary">
                                        {{ $originLabels[$testimonial->origin] ?? ucfirst($testimonial->origin) }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
