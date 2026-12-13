@extends('layouts.admin')

@section('title', 'Hero Slider')

@section('content')
    <div x-data="{ deleteId: null, deleteAction: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Hero Slider</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola slide gambar beranda dengan tombol CTA dan pengaturan urutan tampil.
                    </p>
                </div>

                <a
                    href="{{ route('admin.hero.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Slide
                </a>
            </div>

            <form method="GET" action="{{ route('admin.hero.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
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
                        placeholder="Cari judul slide..."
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
                            href="{{ route('admin.hero.index') }}"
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
                            <th class="px-5 py-3">Judul</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($slides as $slide)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <img
                                        src="{{ $slide->imageUrl() }}"
                                        alt="Gambar {{ $slide->title }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-12 w-20 rounded-md border border-line object-cover"
                                    >
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-midnight">{{ $slide->title }}</p>
                                    @if ($slide->subtitle)
                                        <p class="mt-1 text-xs text-muted">{{ Str::limit($slide->subtitle, 60) }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.hero.toggle-active', $slide) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition-colors',
                                                'bg-green-100 text-green-800 hover:bg-green-200' => $slide->is_active,
                                                'bg-gray-100 text-gray-700 hover:bg-gray-200' => ! $slide->is_active,
                                            ])
                                            title="{{ $slide->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $slide->is_active ? 'bg-green-600' : 'bg-gray-500' }}"></span>
                                            {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.hero.update-order', $slide) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="sort_order"
                                            value="{{ $slide->sort_order }}"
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
                                            href="{{ route('admin.hero.edit', $slide) }}"
                                            class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:bg-warm-gray"
                                        >
                                            Ubah
                                        </a>
                                        <button
                                            type="button"
                                            @click="deleteId = {{ $slide->id }}; deleteAction = '{{ route('admin.hero.destroy', $slide) }}'"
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-midnight">Tidak ada slide</p>
                                    <p class="mt-1 text-sm text-muted">
                                        @if ($search !== '' || $status !== '')
                                            Tidak ada slide yang sesuai dengan pencarian.
                                        @else
                                            Mulai dengan menambahkan slide baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($slides->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $slides->links() }}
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
                        <h3 class="font-display text-lg font-bold text-midnight">Hapus Slide?</h3>
                        <p class="mt-2 text-sm text-muted">
                            Apakah Anda yakin ingin menghapus slide ini? Tindakan ini tidak dapat dibatalkan dan gambar akan dihapus dari server.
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
