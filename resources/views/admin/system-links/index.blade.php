@extends('layouts.admin')

@section('title', 'Tautan Sistem Informasi')

@section('content')
    <div x-data="{ deleteId: null, deleteAction: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Tautan Sistem Informasi</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola tautan eksternal seperti SIAKAD, E-Learning, Portal Mahasiswa, dll.
                    </p>
                </div>

                <a
                    href="{{ route('admin.tautansistem.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Tautan
                </a>
            </div>

            <form method="GET" action="{{ route('admin.tautansistem.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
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
                        placeholder="Cari nama tautan..."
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
                            href="{{ route('admin.tautansistem.index') }}"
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
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">URL</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($systemLinks as $link)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-midnight">{{ $link->name }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-primary hover:underline">
                                        {{ Str::limit($link->url, 50) }}
                                        <svg class="ml-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.tautansistem.toggle-active', $link) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition-colors',
                                                'bg-green-100 text-green-800 hover:bg-green-200' => $link->is_active,
                                                'bg-gray-100 text-gray-700 hover:bg-gray-200' => ! $link->is_active,
                                            ])
                                            title="{{ $link->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $link->is_active ? 'bg-green-600' : 'bg-gray-500' }}"></span>
                                            {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.tautansistem.update-order', $link) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="sort_order"
                                            value="{{ $link->sort_order }}"
                                            min="0"
                                            class="w-20 rounded border-line px-2 py-1 text-sm focus:border-primary focus:ring-primary"
                                            required
                                        >
                                        <button
                                            type="submit"
                                            class="rounded bg-midnight px-2 py-1 text-xs font-semibold text-white transition-colors hover:bg-midnight/90"
                                            title="Simpan urutan"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.tautansistem.edit', $link) }}"
                                            class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:bg-warm-gray"
                                        >
                                            Ubah
                                        </a>
                                        <button
                                            type="button"
                                            @click="deleteId = {{ $link->id }}; deleteAction = '{{ route('admin.tautansistem.destroy', $link) }}'"
                                            class="rounded-md border border-crimson/30 bg-crimson/10 px-3 py-1.5 text-xs font-semibold text-crimson transition-colors hover:bg-crimson/20"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-midnight">Tidak ada tautan</p>
                                    <p class="mt-1 text-sm text-muted">
                                        @if ($search !== '' || $status !== '')
                                            Tidak ada tautan yang sesuai dengan pencarian.
                                        @else
                                            Mulai dengan menambahkan tautan baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($systemLinks->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $systemLinks->links() }}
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
                        <h3 class="font-display text-lg font-bold text-midnight">Hapus Tautan?</h3>
                        <p class="mt-2 text-sm text-muted">
                            Apakah Anda yakin ingin menghapus tautan ini? Tindakan ini tidak dapat dibatalkan.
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
