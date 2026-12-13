@php
    $selectedIsActive = old('is_active', $slide?->is_active ?? true);
@endphp

<form
    method="POST"
    action="{{ $slide ? route('admin.hero.update', $slide) : route('admin.hero.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($slide)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-2 block text-sm font-semibold text-midnight">Judul Slide</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $slide?->title) }}"
                required
                autofocus
                maxlength="255"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('title'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('title'),
                ])
                @error('title') aria-invalid="true" aria-describedby="error-title" @enderror
            >
            @error('title')
                <p id="error-title" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="subtitle" class="mb-2 block text-sm font-semibold text-midnight">
                Subjudul
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="subtitle"
                name="subtitle"
                type="text"
                value="{{ old('subtitle', $slide?->subtitle) }}"
                maxlength="255"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('subtitle'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('subtitle'),
                ])
                @error('subtitle') aria-invalid="true" aria-describedby="error-subtitle" @enderror
            >
            @error('subtitle')
                <p id="error-subtitle" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="button_text" class="mb-2 block text-sm font-semibold text-midnight">
                Teks Tombol
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="button_text"
                name="button_text"
                type="text"
                value="{{ old('button_text', $slide?->button_text) }}"
                maxlength="100"
                placeholder="Contoh: Daftar Sekarang"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('button_text'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('button_text'),
                ])
                @error('button_text') aria-invalid="true" aria-describedby="error-button-text" @enderror
            >
            @error('button_text')
                <p id="error-button-text" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="button_link" class="mb-2 block text-sm font-semibold text-midnight">
                Tautan Tombol
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="button_link"
                name="button_link"
                type="text"
                value="{{ old('button_link', $slide?->button_link) }}"
                maxlength="255"
                placeholder="Contoh: /pmb atau https://example.com"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('button_link'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('button_link'),
                ])
                @error('button_link') aria-invalid="true" aria-describedby="error-button-link" @enderror
            >
            @error('button_link')
                <p id="error-button-link" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="image" class="mb-2 block text-sm font-semibold text-midnight">
                Gambar Slide
                @if ($slide)
                    <span class="font-normal text-muted">(opsional)</span>
                @endif
            </label>

            @if ($slide && $slide->image)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $slide->imageUrl() }}"
                        alt="Pratinjau gambar {{ $slide->title }}"
                        class="h-16 w-24 rounded-md border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Gambar slide saat ini</p>
                        <p class="mt-1">Unggah gambar baru jika ingin mengganti gambar yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @if (!$slide) required @endif
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2 text-sm text-ink shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20 focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('image'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('image'),
                ])
                @error('image') aria-invalid="true" aria-describedby="error-image" @enderror
            >
            <p class="mt-2 text-xs text-muted">Format yang didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
            @error('image')
                <p id="error-image" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-2 block text-sm font-semibold text-midnight">Urutan Tampil</label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                value="{{ old('sort_order', $slide?->sort_order ?? 0) }}"
                required
                min="0"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('sort_order'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('sort_order'),
                ])
                @error('sort_order') aria-invalid="true" aria-describedby="error-sort-order" @enderror
            >
            <p class="mt-2 text-xs text-muted">Angka lebih kecil muncul lebih dulu. Contoh: 0, 1, 2, ...</p>
            @error('sort_order')
                <p id="error-sort-order" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="is_active" class="mb-2 block text-sm font-semibold text-midnight">Status</label>
            <select
                id="is_active"
                name="is_active"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('is_active'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('is_active'),
                ])
                @error('is_active') aria-invalid="true" aria-describedby="error-is-active" @enderror
            >
                <option value="1" @selected($selectedIsActive == 1)>Aktif</option>
                <option value="0" @selected($selectedIsActive == 0)>Nonaktif</option>
            </select>
            @error('is_active')
                <p id="error-is-active" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.hero.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $slide ? 'Simpan Perubahan' : 'Tambah Slide' }}
        </button>
    </div>
</form>
