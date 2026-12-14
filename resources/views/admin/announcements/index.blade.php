@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <div x-data="{ open: false, action: '' }" class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Manajemen Pengumuman</h2>
                    <p class="mt-2 text-sm text-muted">
                        Kelola pengumuman kampus, status publikasi, tanggal berakhir, dan lampiran.
                    </p>
                </div>

                <a
                    href="{{ route('admin.pengumuman.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Pengumuman
                </a>
            </div>

            <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="mt-6 flex flex-col gap-3 lg:flex-row">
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
                        placeholder="Cari judul pengumuman..."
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
                        <option value="draft" @selected($status === 'draft')>Draf</option>
                        <option value="published" @selected($status === 'published')>Terbit</option>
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
                            href="{{ route('admin.pengumuman.index') }}"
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
                            <th class="px-5 py-3">Judul</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Terbit</th>
                            <th class="px-5 py-3">Berakhir</th>
                            <th class="px-5 py-3">Lampiran</th>
                            <th class="px-5 py-3">Penulis</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($announcements as $item)
                            <tr class="transition-colors hover:bg-warm-gray/40">
                                <td class="px-5 py-4">
                                    <p class="max-w-xs truncate font-semibold text-midnight">{{ $item->title }}</p>
                                    <p class="mt-1 max-w-xs truncate text-xs text-muted">{{ $item->slug }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->status === 'published')
                                        <span class="inline-flex rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gold/30 px-2.5 py-1 text-xs font-semibold text-midnight">
                                            Draf
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">
                                    @if ($item->published_at)
                                        <time datetime="{{ $item->published_at->toIso8601String() }}">
                                            {{ $item->published_at->locale('id')->translatedFormat('d M Y') }}
                                        </time>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">
                                    @if ($item->expires_at)
                                        <time datetime="{{ $item->expires_at->toIso8601String() }}">
                                            {{ $item->expires_at->locale('id')->translatedFormat('d M Y') }}
                                        </time>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->attachmentUrl())
                                        <a
                                            href="{{ $item->attachmentUrl() }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs font-semibold text-primary hover:text-primary/80"
                                        >
                                            Lihat lampiran
                                        </a>
                                    @else
                                        <span class="text-xs text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-muted">
                                    {{ $item->user?->name ?? 'Tanpa penulis' }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('update', $item)
                                            <a
                                                href="{{ route('admin.pengumuman.edit', $item) }}"
                                                class="inline-flex items-center gap-1.5 rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-midnight transition-colors hover:border-primary/30 hover:bg-primary/5 hover:text-primary"
                                            >
                                                Ubah
                                            </a>
                                        @endcan

                                        @can('delete', $item)
                                            <button
                                                type="button"
                                                class="inline-flex items-center gap-1.5 rounded-md border border-crimson/20 bg-crimson/5 px-3 py-1.5 text-xs font-semibold text-crimson transition-colors hover:bg-crimson/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-crimson"
                                                @click="action = '{{ route('admin.pengumuman.destroy', $item) }}'; open = true"
                                            >
                                                Hapus
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-muted">
                                    Tidak ada pengumuman yang cocok dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($announcements->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $announcements->links() }}
                </div>
            @endif
        </section>

        @can('pengumuman.hapus')
            <div
                x-cloak
                x-show="open"
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-midnight/60 p-4"
                role="dialog"
                aria-modal="true"
                aria-labelledby="judul-konfirmasi-hapus-pengumuman"
                @keydown.escape.window="open = false"
            >
                <div class="w-full max-w-md rounded-xl border border-line bg-surface p-6 shadow-modal" @click.outside="open = false">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-crimson/10 text-crimson">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="judul-konfirmasi-hapus-pengumuman" class="font-display text-lg font-bold text-midnight">
                                Hapus pengumuman ini?
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-muted">
                                Pengumuman dan lampirannya akan dihapus permanen dan tidak dapat dikembalikan.
                            </p>
                        </div>
                    </div>

                    <form method="POST" :action="action" class="mt-6 flex justify-end gap-3">
                        @csrf
                        @method('DELETE')

                        <button
                            type="button"
                            class="rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
                            @click="open = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="rounded-md bg-crimson px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-crimson/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-crimson focus-visible:ring-offset-2"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
@endsection
