@extends('layouts.admin')

@section('title', 'Agenda')

@section('content')
    <div x-data="{ deleteId: null, deleteAction: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Agenda</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola agenda kegiatan kampus, jadwal pelaksanaan, lokasi, dan status tampilnya.
                    </p>
                </div>

                <a
                    href="{{ route('admin.agenda.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Agenda
                </a>
            </div>

            <form method="GET" action="{{ route('admin.agenda.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau lokasi agenda..."
                        class="block w-full rounded-md border-line bg-surface py-2.5 pl-10 pr-4 text-sm text-ink shadow-sm focus:border-primary focus:ring-primary"
                    >
                </div>

                <div class="lg:w-48">
                    <label for="status" class="sr-only">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="block w-full rounded-md border-line bg-surface py-2.5 pl-3 pr-9 text-sm text-ink shadow-sm focus:border-primary focus:ring-primary"
                    >
                        <option value="" @selected($status === '')>Semua status</option>
                        <option value="1" @selected($status === '1')>Aktif</option>
                        <option value="0" @selected($status === '0')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-md bg-midnight px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-midnight/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-midnight focus-visible:ring-offset-2 lg:flex-none"
                    >
                        Cari
                    </button>

                    @if ($search !== '' || $status !== '')
                        <a
                            href="{{ route('admin.agenda.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:border-primary/30 hover:bg-primary/5 hover:text-primary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl border border-line bg-surface shadow-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-left text-sm">
                    <thead class="bg-warm-gray/60 text-xs font-semibold uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3">Gambar</th>
                            <th class="px-5 py-3">Agenda</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($agendas as $agenda)
                            @php
                                $dateLabel = $agenda->end_date && ! $agenda->end_date->equalTo($agenda->event_date)
                                    ? $agenda->event_date->locale('id')->translatedFormat('d M Y').' - '.$agenda->end_date->locale('id')->translatedFormat('d M Y')
                                    : $agenda->event_date->locale('id')->translatedFormat('d M Y');
                            @endphp
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <img
                                        src="{{ $agenda->imageUrl() }}"
                                        alt="Gambar {{ $agenda->title }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-12 w-20 rounded-md border border-line object-cover"
                                    >
                                </td>
                                <td class="px-5 py-4">
                                    <p class="max-w-xs truncate font-semibold text-midnight">{{ $agenda->title }}</p>
                                    <p class="mt-1 max-w-xs truncate text-xs text-muted">{{ Str::limit($agenda->description, 70) }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">
                                    {{ $dateLabel }}
                                </td>
                                <td class="px-5 py-4 text-muted">
                                    {{ $agenda->location }}
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.agenda.toggle-active', $agenda) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition-colors',
                                                'bg-green-100 text-green-800 hover:bg-green-200' => $agenda->is_active,
                                                'bg-gray-100 text-gray-700 hover:bg-gray-200' => ! $agenda->is_active,
                                            ])
                                            title="{{ $agenda->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $agenda->is_active ? 'bg-green-600' : 'bg-gray-500' }}"></span>
                                            {{ $agenda->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('update', $agenda)
                                            <a
                                                href="{{ route('admin.agenda.edit', $agenda) }}"
                                                class="inline-flex items-center gap-1.5 rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:border-primary/30 hover:bg-primary/5 hover:text-primary"
                                            >
                                                Ubah
                                            </a>
                                        @endcan

                                        @can('delete', $agenda)
                                            <button
                                                type="button"
                                                class="inline-flex items-center gap-1.5 rounded-md border border-crimson/20 bg-crimson/5 px-3 py-1.5 text-xs font-semibold text-crimson transition-colors hover:bg-crimson/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-crimson"
                                                @click="deleteId = {{ $agenda->id }}; deleteAction = '{{ route('admin.agenda.destroy', $agenda) }}'"
                                            >
                                                Hapus
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-midnight">Tidak ada agenda</p>
                                    <p class="mt-1 text-sm text-muted">
                                        @if ($search !== '' || $status !== '')
                                            Tidak ada agenda yang sesuai dengan pencarian atau filter.
                                        @else
                                            Mulai dengan menambahkan agenda kegiatan baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($agendas->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $agendas->links() }}
                </div>
            @endif
        </section>

        <!-- Modal Konfirmasi Hapus -->
        <div
            x-show="deleteId !== null"
            x-cloak
            @click.self="deleteId = null"
            class="fixed inset-0 z-50 flex items-center justify-center bg-midnight/50 px-4"
            role="dialog"
            aria-modal="true"
        >
            <div
                @click.away="deleteId = null"
                class="w-full max-w-md rounded-xl border border-line bg-surface p-6 shadow-2xl"
            >
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-crimson/10">
                        <svg class="h-5 w-5 text-crimson" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-display text-lg font-bold text-midnight">Hapus Agenda?</h3>
                        <p class="mt-2 text-sm text-muted">
                            Apakah Anda yakin ingin menghapus agenda ini? Tindakan ini tidak dapat dibatalkan dan gambar akan dihapus dari server.
                        </p>
                    </div>
                </div>

                <form :action="deleteAction" method="POST" class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        @click="deleteId = null"
                        class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-md bg-crimson px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-crimson/90"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
