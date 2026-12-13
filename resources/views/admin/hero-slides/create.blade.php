@extends('layouts.admin')

@section('title', 'Tambah Slide Hero')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="mb-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Tambah Slide Hero</h2>
                <p class="mt-2 text-sm text-muted">
                    Tambahkan slide baru untuk banner beranda dengan gambar, judul, dan tombol CTA.
                </p>
            </div>

            @include('admin.hero-slides._form', ['slide' => null])
        </section>
    </div>
@endsection
