@extends('layouts.public')

@section('title', 'Terjadi Kesalahan')
@section('description', 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.')

@section('content')
    <section class="bg-surface py-20 lg:py-28" aria-labelledby="judul-500">
        <div class="container-page">
            <div class="mx-auto max-w-xl text-center">
                <span class="inline-flex rounded-full bg-crimson/10 px-4 py-1.5 text-sm font-bold uppercase tracking-[0.18em] text-crimson">
                    500
                </span>

                <h1 id="judul-500" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-midnight sm:text-4xl lg:text-[42px]">
                    Terjadi Kesalahan pada Server
                </h1>

                <p class="mt-4 text-[15px] leading-7 text-muted sm:text-base">
                    Maaf, permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi atau kembali ke beranda.
                </p>

                <a
                    href="{{ route('home') }}"
                    class="mt-8 inline-flex items-center gap-2 rounded-md bg-primary px-6 py-3 text-[15px] font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
