@extends('layouts.admin')

@section('title', e($title))

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Modul Admin</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">{{ $title }}</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-muted">
                        Halaman ini masih berupa placeholder. Fitur pengelolaan data untuk modul
                        {{ $title }} akan dibuat pada tahap berikutnya.
                    </p>
                </div>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-md border border-line bg-surface px-4 py-2 text-sm font-semibold text-midnight transition-colors hover:border-primary/30 hover:bg-primary/5 hover:text-primary"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Dasbor
                </a>
            </div>

            <div class="mt-6 rounded-lg border border-gold/40 bg-gold/20 px-4 py-3 text-sm text-midnight">
                <span class="font-semibold">Proteksi permission:</span>
                <code class="ml-1 rounded bg-surface px-2 py-0.5 font-mono text-xs text-primary">{{ $module }}.lihat</code>
            </div>
        </section>
    </div>
@endsection
