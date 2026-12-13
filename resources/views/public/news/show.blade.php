@extends('layouts.public')

@section('title', $news->title)
@section('description', e(Str::limit(Str::squish(strip_tags($news->excerpt ?: $news->content)), 155)))

@section('content')
    @php
        $shareUrl = route('news.show', $news->slug);
        $shareText = $news->title;
        $authorName = $news->user?->name ?? 'Redaksi';
        $publishedLabel = $news->published_at->locale('id')->translatedFormat('d F Y');
    @endphp

    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-berita">
        <div class="container-page">
            <x-public.breadcrumb :items="[
                ['label' => 'Berita', 'url' => route('news.index')],
                ['label' => $news->title],
            ]" />

            <h1 id="judul-berita" class="mt-5 max-w-4xl break-words font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                {{ $news->title }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/70">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <time datetime="{{ $news->published_at->toIso8601String() }}">{{ $publishedLabel }}</time>
                </span>

                <span class="hidden h-1 w-1 rounded-full bg-white/30 sm:block" aria-hidden="true"></span>

                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                    </svg>
                    {{ $authorName }}
                </span>
            </div>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-label="Isi berita">
        <div class="container-page">
            <article class="mx-auto max-w-3xl">
                <div class="overflow-hidden rounded-lg border border-line bg-surface shadow-card">
                    <img
                        src="{{ $news->coverImageUrl() }}"
                        alt="{{ $news->title }}"
                        loading="lazy"
                        decoding="async"
                        class="aspect-[16/9] w-full object-cover"
                    >
                </div>

                <div class="mt-8 rounded-lg border border-line bg-surface p-6 shadow-card-soft sm:p-8">
                    <div class="whitespace-pre-line break-words text-[15px] leading-8 text-muted sm:text-base">
                        {{ $news->content }}
                    </div>

                    <div class="mt-8 border-t border-line pt-6">
                        <h2 class="font-display text-sm font-bold uppercase tracking-[0.14em] text-midnight">
                            Bagikan Berita
                        </h2>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a
                                href="https://wa.me/?text={{ rawurlencode($shareText.' '.$shareUrl) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-muted transition-colors duration-150 ease-out hover:border-primary hover:text-primary"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M17.47 14.38c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.09 3.19 5.07 4.47.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/>
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm0 18.13h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.36c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24Z"/>
                                </svg>
                                WhatsApp
                            </a>

                            <a
                                href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($shareUrl) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-muted transition-colors duration-150 ease-out hover:border-primary hover:text-primary"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.91 3.77-3.91 1.09 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.63.78-1.63 1.57v1.88h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94Z"/>
                                </svg>
                                Facebook
                            </a>

                            <a
                                href="https://twitter.com/intent/tweet?text={{ rawurlencode($shareText) }}&url={{ rawurlencode($shareUrl) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-muted transition-colors duration-150 ease-out hover:border-primary hover:text-primary"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.23l-4.88-6.38L6.5 22H3.37l7.24-8.28L2.8 2h6.39l4.41 5.83L18.9 2Zm-1.09 18.1h1.73L7.28 3.79H5.43L17.81 20.1Z"/>
                                </svg>
                                X
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            Kembali ke daftar berita
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>

    @if ($relatedNews->isNotEmpty())
        <section class="bg-surface py-12 lg:py-16" aria-labelledby="judul-berita-terkait">
            <div class="container-page">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.18em] text-primary">Berita Lainnya</span>
                        <h2 id="judul-berita-terkait" class="mt-2 font-display text-[26px] font-bold leading-tight tracking-tight text-midnight sm:text-[34px] sm:leading-[42px]">
                            Berita Terkait
                        </h2>
                    </div>

                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition-colors duration-150 ease-out hover:text-primary/80">
                        Lihat Semua Berita
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedNews as $related)
                        <x-public.news-card :news="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
