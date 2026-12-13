@extends('layouts.admin')

@section('title', 'Tambah Visi/Misi/Tujuan')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="mb-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Tambah Visi/Misi/Tujuan</h2>
                <p class="mt-2 text-sm text-muted">
                    Tambahkan item baru untuk visi, misi, atau tujuan institusi.
                </p>
            </div>

            @include('admin.vision-missions._form', ['visionMission' => null])
        </section>
    </div>
@endsection
