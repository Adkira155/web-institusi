@extends('layouts.public')

@section('title', 'Pengumuman')
@section('description', 'Informasi akademik dan kegiatan yang masih berlaku bagi mahasiswa dan seluruh sivitas akademika.')

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-pengumuman">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Pengumuman']]" />

            <h1 id="judul-halaman-pengumuman" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Pengumuman
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Informasi akademik dan kegiatan yang masih berlaku bagi mahasiswa dan seluruh sivitas akademika.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="daftar-pengumuman">
        <div class="container-page">
            <h2 id="daftar-pengumuman" class="sr-only">Daftar pengumuman</h2>

            @if ($announcements->isEmpty())
                <div class="rounded-lg border border-dashed border-line bg-surface p-10 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-warm-gray text-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </span>

                    <h3 class="mt-4 font-display text-lg font-semibold text-midnight">
                        Belum ada pengumuman aktif
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                        Saat ini tidak ada pengumuman yang masih berlaku. Silakan kunjungi kembali halaman ini secara berkala.
                    </p>
                </div>
            @else
                <ul class="divide-y divide-line overflow-hidden rounded-lg border border-line bg-surface shadow-card-soft">
                    @foreach ($announcements as $announcement)
                        <x-public.announcement-item :announcement="$announcement" />
                    @endforeach
                </ul>

                @if ($announcements->hasPages())
                    <div class="mt-10">
                        {{ $announcements->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
