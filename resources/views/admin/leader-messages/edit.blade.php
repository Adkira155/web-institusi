@extends('layouts.admin')

@section('title', 'Sambutan Pimpinan')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="mb-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Konten</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Sambutan Pimpinan</h2>
                <p class="mt-2 text-sm text-muted">
                    Kelola sambutan pimpinan yang ditampilkan di halaman beranda.
                </p>
            </div>

            @if ($leaderMessage)
                <form
                    method="POST"
                    action="{{ route('admin.sambutan.update') }}"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama Pimpinan</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $leaderMessage->name) }}"
                                required
                                autofocus
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('name'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('name'),
                                ])
                                @error('name') aria-invalid="true" aria-describedby="error-name" @enderror
                            >
                            @error('name')
                                <p id="error-name" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="position" class="mb-2 block text-sm font-semibold text-midnight">Jabatan</label>
                            <input
                                id="position"
                                name="position"
                                type="text"
                                value="{{ old('position', $leaderMessage->position) }}"
                                required
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('position'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('position'),
                                ])
                                @error('position') aria-invalid="true" aria-describedby="error-position" @enderror
                            >
                            @error('position')
                                <p id="error-position" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="content" class="mb-2 block text-sm font-semibold text-midnight">Isi Sambutan</label>
                            <textarea
                                id="content"
                                name="content"
                                rows="8"
                                required
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('content'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('content'),
                                ])
                                @error('content') aria-invalid="true" aria-describedby="error-content" @enderror
                            >{{ old('content', $leaderMessage->content) }}</textarea>
                            @error('content')
                                <p id="error-content" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-midnight">Foto Pimpinan</label>
                            
                            @if ($leaderMessage->photo)
                                <div class="mb-4">
                                    <p class="mb-2 text-xs text-muted">Foto saat ini:</p>
                                    <img
                                        src="{{ $leaderMessage->photoUrl() }}"
                                        alt="Foto {{ $leaderMessage->name }}"
                                        class="h-48 w-auto rounded-md border border-line object-cover shadow-sm"
                                    >
                                </div>
                            @endif

                            <input
                                id="photo"
                                name="photo"
                                type="file"
                                accept="image/jpeg,image/jpg,image/png,image/webp"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary file:mr-4 file:rounded file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20',
                                    'border-line focus:border-primary' => ! $errors->has('photo'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('photo'),
                                ])
                                @error('photo') aria-invalid="true" aria-describedby="error-photo" @enderror
                            >
                            <p class="mt-2 text-xs text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</p>
                            @error('photo')
                                <p id="error-photo" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            @else
                <div class="rounded-md border border-line bg-warm-gray/40 p-6 text-center">
                    <p class="text-sm text-muted">Data sambutan pimpinan tidak ditemukan.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
