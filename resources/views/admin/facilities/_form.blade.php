@php
    $selectedIsActive = old('is_active', $facility?->is_active ?? true);
@endphp

<form
    method="POST"
    action="{{ $facility ? route('admin.fasilitas.update', $facility) : route('admin.fasilitas.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($facility)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama Fasilitas</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $facility?->name) }}"
                required
                autofocus
                maxlength="255"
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
            <label for="description" class="mb-2 block text-sm font-semibold text-midnight">
                Deskripsi
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <textarea
                id="description"
                name="description"
                rows="4"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('description'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('description'),
                ])
                @error('description') aria-invalid="true" aria-describedby="error-description" @enderror
            >{{ old('description', $facility?->description) }}</textarea>
            <p class="mt-2 text-xs text-muted">Deskripsi singkat tentang fasilitas ini.</p>
            @error('description')
                <p id="error-description" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="image" class="mb-2 block text-sm font-semibold text-midnight">
                Gambar Fasilitas
                @if ($facility)
                    <span class="font-normal text-muted">(opsional)</span>
                @endif
            </label>

            @if ($facility && $facility->image)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $facility->imageUrl() }}"
                        alt="Pratinjau gambar {{ $facility->name }}"
                        class="h-16 w-24 rounded-md border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Gambar fasilitas saat ini</p>
                        <p class="mt-1">Unggah gambar baru jika ingin mengganti gambar yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @if (!$facility) required @endif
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
                value="{{ old('sort_order', $facility?->sort_order ?? 0) }}"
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
            href="{{ route('admin.fasilitas.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $facility ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}
        </button>
    </div>
</form>
