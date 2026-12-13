@extends('layouts.public')

@section('title', 'Berita')
@section('description', 'Informasi kegiatan, prestasi, dan inovasi terbaru dari lingkungan institusi.')

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-berita">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Berita']]" />

            <h1 id="judul-halaman-berita" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Berita
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Informasi kegiatan, prestasi, dan inovasi terbaru dari lingkungan institusi.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="daftar-berita">
        <div class="container-page">
            <h2 id="daftar-berita" class="sr-only">Daftar berita</h2>

            <form method="GET" action="{{ route('news.index') }}" role="search" class="flex flex-col gap-3 rounded-lg border border-line bg-surface p-4 shadow-card-soft sm:flex-row sm:items-center sm:p-5">
                <div class="relative flex-1">
                    <label for="cari-berita" class="sr-only">Cari berita</label>

                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>

                    <input
                        id="cari-berita"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau ringkasan berita..."
                        class="w-full rounded-md border border-line bg-surface py-3 pl-11 pr-4 text-sm text-ink placeholder:text-muted/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25"
                    >
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-md bg-primary px-6 py-3 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 sm:flex-none"
                    >
                        Cari
                    </button>

                    @if ($search !== '')
                        <a
                            href="{{ route('news.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-3 text-sm font-semibold text-muted transition-colors duration-150 ease-out hover:border-primary hover:text-primary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($search !== '')
                <p class="mt-6 text-sm text-muted">
                    Menampilkan hasil untuk
                    <span class="font-semibold text-midnight">&ldquo;{{ $search }}&rdquo;</span>.
                </p>
            @endif

            @if ($news->isEmpty())
                <div class="mt-8 rounded-lg border border-dashed border-line bg-surface p-10 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-warm-gray text-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>

                    <h3 class="mt-4 font-display text-lg font-semibold text-midnight">
                        Tidak ada berita yang ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                        @if ($search !== '')
                            Tidak ada berita yang cocok dengan kata kunci pencarian Anda. Silakan coba kata kunci lain.
                        @else
                            Belum ada berita yang dipublikasikan saat ini.
                        @endif
                    </p>

                    @if ($search !== '')
                        <a
                            href="{{ route('news.index') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90"
                        >
                            Tampilkan semua berita
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($news as $item)
                        <x-public.news-card :news="$item" />
                    @endforeach
                </div>

                @if ($news->hasPages())
                    <div class="mt-10">
                        {{ $news->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
