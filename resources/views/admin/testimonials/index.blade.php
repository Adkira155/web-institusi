@extends('layouts.admin')

@section('title', 'Testimoni')

@section('content')
    <div x-data="{ deleteId: null, deleteAction: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Testimoni</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola testimoni mahasiswa dan alumni dengan foto dan asal.
                    </p>
                </div>

                <a
                    href="{{ route('admin.testimoni.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Testimoni
                </a>
            </div>

            <form method="GET" action="{{ route('admin.testimoni.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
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
                        placeholder="Cari nama atau asal..."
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
                            href="{{ route('admin.testimoni.index') }}"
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
                            <th class="px-5 py-3">Foto</th>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Asal</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($testimonials as $testimonial)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <img
                                        src="{{ $testimonial->photoUrl() }}"
                                        alt="Foto {{ $testimonial->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-12 w-12 rounded-full border border-line object-cover"
                                    >
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-midnight">{{ $testimonial->name }}</p>
                                    <p class="mt-1 text-xs text-muted">{{ Str::limit($testimonial->content, 50) }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm text-midnight">{{ $testimonial->origin }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.testimoni.toggle-active', $testimonial) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition-colors',
                                                'bg-green-100 text-green-800 hover:bg-green-200' => $testimonial->is_active,
                                                'bg-gray-100 text-gray-700 hover:bg-gray-200' => ! $testimonial->is_active,
                                            ])
                                            title="{{ $testimonial->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $testimonial->is_active ? 'bg-green-600' : 'bg-gray-500' }}"></span>
                                            {{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.testimoni.update-order', $testimonial) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="sort_order"
                                            value="{{ $testimonial->sort_order }}"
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
                                            href="{{ route('admin.testimoni.edit', $testimonial) }}"
                                            class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:bg-warm-gray"
                                        >
                                            Ubah
                                        </a>
                                        <button
                                            type="button"
                                            @click="deleteId = {{ $testimonial->id }}; deleteAction = '{{ route('admin.testimoni.destroy', $testimonial) }}'"
                                            class="rounded-md border border-crimson/30 bg-crimson/10 px-3 py-1.5 text-xs font-semibold text-crimson transition-colors hover:bg-crimson/20"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-midnight">Tidak ada testimoni</p>
                                    <p class="mt-1 text-sm text-muted">
                                        @if ($search !== '' || $status !== '')
                                            Tidak ada testimoni yang sesuai dengan pencarian.
                                        @else
                                            Mulai dengan menambahkan testimoni baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($testimonials->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $testimonials->links() }}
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
                        <h3 class="font-display text-lg font-bold text-midnight">Hapus Testimoni?</h3>
                        <p class="mt-2 text-sm text-muted">
                            Apakah Anda yakin ingin menghapus testimoni ini? Tindakan ini tidak dapat dibatalkan dan foto akan dihapus dari server.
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
