@extends('layouts.admin')

@section('title', 'Visi, Misi, dan Tujuan')

@section('content')
    <div x-data="{ deleteId: null, deleteAction: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Visi, Misi, dan Tujuan</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola visi, misi, dan tujuan institusi.
                    </p>
                </div>

                <a
                    href="{{ route('admin.visimisi.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Item
                </a>
            </div>

            <form method="GET" action="{{ route('admin.visimisi.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
                <div class="lg:w-64">
                    <label for="type" class="sr-only">Tipe</label>
                    <select
                        id="type"
                        name="type"
                        class="block w-full rounded-md border-line bg-surface py-2.5 pl-3 pr-9 text-sm text-ink shadow-sm focus:border-primary focus:ring-primary"
                    >
                        <option value="" @selected($type === '')>Semua tipe</option>
                        <option value="visi" @selected($type === 'visi')>Visi</option>
                        <option value="misi" @selected($type === 'misi')>Misi</option>
                        <option value="tujuan" @selected($type === 'tujuan')>Tujuan</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-md bg-midnight px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-midnight/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-midnight focus-visible:ring-offset-2 lg:flex-none"
                    >
                        Filter
                    </button>

                    @if ($type !== '')
                        <a
                            href="{{ route('admin.visimisi.index') }}"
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
                            <th class="px-5 py-3">Tipe</th>
                            <th class="px-5 py-3">Konten</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($visionMissions as $item)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-sm px-2.5 py-1 text-xs font-semibold',
                                        'bg-blue-100 text-blue-800' => $item->type === 'visi',
                                        'bg-green-100 text-green-800' => $item->type === 'misi',
                                        'bg-purple-100 text-purple-800' => $item->type === 'tujuan',
                                    ])>
                                        {{ ucfirst($item->type) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm text-midnight">{{ Str::limit($item->content, 100) }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.visimisi.update-order', $item) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="sort_order"
                                            value="{{ $item->sort_order }}"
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
                                            href="{{ route('admin.visimisi.edit', $item) }}"
                                            class="rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:bg-warm-gray"
                                        >
                                            Ubah
                                        </a>
                                        <button
                                            type="button"
                                            @click="deleteId = {{ $item->id }}; deleteAction = '{{ route('admin.visimisi.destroy', $item) }}'"
                                            class="rounded-md border border-crimson/30 bg-crimson/10 px-3 py-1.5 text-xs font-semibold text-crimson transition-colors hover:bg-crimson/20"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-midnight">Tidak ada item</p>
                                    <p class="mt-1 text-sm text-muted">
                                        @if ($type !== '')
                                            Tidak ada {{ $type }} yang tersimpan.
                                        @else
                                            Mulai dengan menambahkan visi, misi, atau tujuan baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
                        <h3 class="font-display text-lg font-bold text-midnight">Hapus Item?</h3>
                        <p class="mt-2 text-sm text-muted">
                            Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.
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
