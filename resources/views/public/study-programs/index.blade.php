@extends('layouts.public')

@section('title', 'Program Studi')
@section('description', 'Jelajahi program studi dengan jenjang dan akreditasi yang sesuai dengan minat Anda.')

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-program-studi">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Program Studi']]" />

            <h1 id="judul-halaman-program-studi" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Program Studi
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Pilih program studi yang sesuai dengan minat dan rencana karier Anda.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="daftar-program-studi">
        <div class="container-page">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="daftar-program-studi" class="font-display text-[26px] font-bold leading-tight tracking-tight text-midnight sm:text-[34px] sm:leading-[42px]">
                        Daftar Program Studi
                    </h2>
                    <p class="mt-2 text-sm text-muted">
                        {{ $programs->count() }} program studi ditemukan.
                    </p>
                </div>

                <nav aria-label="Filter jenjang" class="-mx-1 flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('study-programs.index') }}"
                        class="rounded-full border px-4 py-2 text-sm font-semibold transition-colors duration-150 ease-out {{ $selectedLevel === '' ? 'border-primary bg-primary text-white' : 'border-line bg-surface text-muted hover:border-primary hover:text-primary' }}"
                        @if ($selectedLevel === '') aria-current="page" @endif
                    >
                        Semua
                    </a>

                    @foreach ($levels as $level)
                        <a
                            href="{{ route('study-programs.index', ['jenjang' => $level]) }}"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition-colors duration-150 ease-out {{ $selectedLevel === $level ? 'border-primary bg-primary text-white' : 'border-line bg-surface text-muted hover:border-primary hover:text-primary' }}"
                            @if ($selectedLevel === $level) aria-current="page" @endif
                        >
                            {{ $level }}
                        </a>
                    @endforeach
                </nav>
            </div>

            @if ($programs->isEmpty())
                <div class="mt-8 rounded-lg border border-dashed border-line bg-surface p-10 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-warm-gray text-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84 50.637 50.637 0 0 0-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 3.133A55.378 55.378 0 0 1 12 8.443" />
                        </svg>
                    </span>

                    <h3 class="mt-4 font-display text-lg font-semibold text-midnight">
                        Belum ada program studi
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                        @if ($selectedLevel !== '')
                            Tidak ada program studi aktif pada jenjang {{ $selectedLevel }}.
                        @else
                            Belum ada program studi aktif yang dapat ditampilkan.
                        @endif
                    </p>

                    @if ($selectedLevel !== '')
                        <a href="{{ route('study-programs.index') }}" class="mt-6 inline-flex items-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90">
                            Tampilkan semua jenjang
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-public.program-card :program="$program" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
