@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <a
                href="{{ route('admin.pengumuman.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted transition-colors hover:text-primary"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke daftar pengumuman
            </a>

            <p class="mt-5 text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
            <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Ubah Pengumuman</h2>
            <p class="mt-2 text-sm text-muted">Perbarui informasi pengumuman {{ $announcement->title }}.</p>
        </div>

        <section class="rounded-xl border border-line bg-surface p-6 shadow-card sm:p-8">
            @include('admin.announcements._form', ['announcement' => $announcement])
        </section>
    </div>
@endsection
