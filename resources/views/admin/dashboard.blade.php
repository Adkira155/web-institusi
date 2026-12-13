@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Ringkasan</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">
                        Selamat datang, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-2 text-sm text-muted">
                        @if ($isEditor)
                            Anda hanya melihat data berita dan pengumuman yang Anda buat.
                        @else
                            Ringkasan konten dan data institusi yang dikelola melalui panel admin.
                        @endif
                    </p>
                </div>

                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 rounded-md border border-line bg-surface px-4 py-2 text-sm font-semibold text-midnight transition-colors hover:border-primary/30 hover:bg-primary/5 hover:text-primary"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    Lihat Situs
                </a>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a
                href="{{ route('admin.berita.index') }}"
                class="group rounded-xl border border-line bg-surface p-5 shadow-card transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-card-hover"
            >
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-muted group-hover:text-primary">
                        {{ $isEditor ? 'Berita Saya' : 'Berita' }}
                    </span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold text-midnight">{{ $stats['berita'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $isEditor ? 'Berita milik Anda' : 'Total berita' }}</p>
            </a>

            <a
                href="{{ route('admin.pengumuman.index') }}"
                class="group rounded-xl border border-line bg-surface p-5 shadow-card transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-card-hover"
            >
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-muted group-hover:text-primary">
                        {{ $isEditor ? 'Pengumuman Saya' : 'Pengumuman' }}
                    </span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gold/30 text-midnight">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold text-midnight">{{ $stats['pengumuman'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $isEditor ? 'Pengumuman milik Anda' : 'Total pengumuman' }}</p>
            </a>

            @unless ($isEditor)
                <a
                    href="{{ route('admin.prodi.index') }}"
                    class="group rounded-xl border border-line bg-surface p-5 shadow-card transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-card-hover"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-muted group-hover:text-primary">Program Studi</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 font-display text-3xl font-bold text-midnight">{{ $stats['prodi'] }}</p>
                    <p class="mt-1 text-xs text-muted">Total program studi</p>
                </a>

                <a
                    href="{{ route('admin.fasilitas.index') }}"
                    class="group rounded-xl border border-line bg-surface p-5 shadow-card transition-all duration-150 ease-out hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-card-hover"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-muted group-hover:text-primary">Fasilitas</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gold/30 text-midnight">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 font-display text-3xl font-bold text-midnight">{{ $stats['fasilitas'] }}</p>
                    <p class="mt-1 text-xs text-muted">Total fasilitas</p>
                </a>
            @endunless
        </section>

        <section class="overflow-hidden rounded-xl border border-line bg-surface shadow-card">
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-midnight">
                        {{ $isEditor ? '5 Berita Terbaru Milik Anda' : '5 Berita Terbaru' }}
                    </h2>
                    <p class="mt-1 text-xs text-muted">Diurutkan berdasarkan tanggal terbit terakhir.</p>
                </div>

                <a
                    href="{{ route('admin.berita.index') }}"
                    class="text-sm font-semibold text-primary transition-colors hover:text-primary/80"
                >
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-left text-sm">
                    <thead class="bg-warm-gray/60 text-xs font-semibold uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3">Judul</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal Terbit</th>
                            <th class="px-5 py-3">Penulis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($latestNews as $news)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="max-w-md px-5 py-4">
                                    <p class="truncate font-semibold text-midnight">{{ $news->title }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($news->status === 'published')
                                        <span class="inline-flex rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-warm-gray px-2.5 py-1 text-xs font-semibold text-muted">
                                            Draf
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">
                                    {{ $news->published_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">
                                    {{ $news->user?->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-sm text-muted">
                                    Belum ada berita untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
