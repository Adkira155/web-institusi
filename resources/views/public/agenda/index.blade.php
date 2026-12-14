@extends('layouts.public')

@section('title', 'Agenda')
@section('description', 'Jadwal seminar, workshop, dan kegiatan kampus yang akan datang.')

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-agenda">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Agenda']]" />

            <h1 id="judul-halaman-agenda" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Agenda Kegiatan
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Jadwal seminar, workshop, dan kegiatan kampus yang akan datang.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="daftar-agenda">
        <div class="container-page">
            <h2 id="daftar-agenda" class="sr-only">Daftar agenda kegiatan</h2>

            @if ($agendas->isEmpty())
                <div class="rounded-lg border border-dashed border-line bg-surface p-10 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-warm-gray text-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </span>

                    <h3 class="mt-4 font-display text-lg font-semibold text-midnight">
                        Belum ada agenda kegiatan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                        Saat ini tidak ada agenda yang akan datang. Silakan kunjungi kembali halaman ini secara berkala.
                    </p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($agendas as $agenda)
                        <x-public.agenda-card :agenda="$agenda" />
                    @endforeach
                </div>

                @if ($agendas->hasPages())
                    <div class="mt-10">
                        {{ $agendas->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
