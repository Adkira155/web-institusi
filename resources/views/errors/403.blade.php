@extends('layouts.public')

@section('title', 'Akses Ditolak')
@section('description', 'Anda tidak memiliki izin untuk membuka halaman ini.')

@section('content')
    <section class="bg-warm-gray py-20">
        <div class="container-page max-w-3xl">
            <div class="rounded-2xl border border-line bg-surface p-8 text-center shadow-card sm:p-12">
                <p class="font-display text-6xl font-bold leading-none text-crimson">403</p>
                <h1 class="mt-4 font-display text-3xl font-bold text-midnight">Akses Ditolak</h1>
                <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-muted">
                    Anda tidak memiliki izin untuk membuka halaman ini. Silakan kembali ke halaman
                    sebelumnya atau hubungi administrator bila Anda merasa seharusnya memiliki akses.
                </p>

                @php
                    $bisaKeDasbor = auth()->check()
                        && auth()->user()->is_active
                        && auth()->user()->hasAnyRole(['super_admin', 'admin_konten', 'editor']);
                @endphp

                <a
                    href="{{ $bisaKeDasbor ? route('admin.dashboard') : route('home') }}"
                    class="mt-8 inline-flex items-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>
@endsection
