@extends('layouts.public')

@section('title', $announcement->title)
@section('description', e(Str::limit(Str::squish(strip_tags($announcement->content)), 155)))

@section('content')
    @php
        $publishedLabel = $announcement->published_at->locale('id')->translatedFormat('d F Y');
        $expiresLabel = $announcement->expires_at
            ? $announcement->expires_at->locale('id')->translatedFormat('d F Y')
            : null;
        $isExpired = $announcement->expires_at && now()->greaterThan($announcement->expires_at);
        $attachmentUrl = $announcement->attachmentUrl();
    @endphp

    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-pengumuman">
        <div class="container-page">
            <x-public.breadcrumb :items="[
                ['label' => 'Pengumuman', 'url' => route('announcements.index')],
                ['label' => $announcement->title],
            ]" />

            <h1 id="judul-pengumuman" class="mt-5 max-w-4xl break-words font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                {{ $announcement->title }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/70">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <time datetime="{{ $announcement->published_at->toIso8601String() }}">Dipublikasikan {{ $publishedLabel }}</time>
                </span>

                @if ($expiresLabel)
                    <span class="hidden h-1 w-1 rounded-full bg-white/30 sm:block" aria-hidden="true"></span>

                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ $isExpired ? 'Telah berakhir pada' : 'Berlaku hingga' }} {{ $expiresLabel }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-label="Isi pengumuman">
        <div class="container-page">
            <article class="mx-auto max-w-3xl">
                @if ($isExpired)
                    <div class="mb-6 flex items-start gap-3 rounded-md border border-crimson/20 bg-crimson/5 p-4 text-sm leading-6 text-crimson">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Pengumuman ini telah melewati masa berlakunya.</span>
                    </div>
                @endif

                <div class="rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                    <div class="whitespace-pre-line break-words text-[15px] leading-8 text-muted sm:text-base">
                        {{ $announcement->content }}
                    </div>

                    @if ($attachmentUrl)
                        <div class="mt-8 rounded-md border border-line bg-warm-gray p-4 sm:p-5">
                            <h2 class="font-display text-sm font-bold uppercase tracking-[0.14em] text-midnight">
                                Lampiran
                            </h2>

                            <a
                                href="{{ $attachmentUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-3 inline-flex items-center gap-3 rounded-md border border-line bg-surface px-4 py-3 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:border-primary hover:text-primary/80"
                            >
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                Unduh lampiran pengumuman
                            </a>
                        </div>
                    @endif

                    <div class="mt-8 border-t border-line pt-6">
                        <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            Kembali ke daftar pengumuman
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
