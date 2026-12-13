@php
    $selectedIsActive = old('is_active', $testimonial?->is_active ?? true);
@endphp

<form
    method="POST"
    action="{{ $testimonial ? route('admin.testimoni.update', $testimonial) : route('admin.testimoni.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($testimonial)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $testimonial?->name) }}"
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
            <label for="origin" class="mb-2 block text-sm font-semibold text-midnight">Asal</label>
            <input
                id="origin"
                name="origin"
                type="text"
                value="{{ old('origin', $testimonial?->origin) }}"
                required
                maxlength="100"
                placeholder="Contoh: Alumni 2020, Mahasiswa Teknik Informatika"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('origin'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('origin'),
                ])
                @error('origin') aria-invalid="true" aria-describedby="error-origin" @enderror
            >
            <p class="mt-2 text-xs text-muted">Asal atau identitas pemberi testimoni, maksimal 100 karakter.</p>
            @error('origin')
                <p id="error-origin" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="content" class="mb-2 block text-sm font-semibold text-midnight">Isi Testimoni</label>
            <textarea
                id="content"
                name="content"
                rows="5"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('content'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('content'),
                ])
                @error('content') aria-invalid="true" aria-describedby="error-content" @enderror
            >{{ old('content', $testimonial?->content) }}</textarea>
            @error('content')
                <p id="error-content" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="photo" class="mb-2 block text-sm font-semibold text-midnight">
                Foto
                <span class="font-normal text-muted">(opsional)</span>
            </label>

            @if ($testimonial && $testimonial->photo)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $testimonial->photoUrl() }}"
                        alt="Pratinjau foto {{ $testimonial->name }}"
                        class="h-16 w-16 rounded-full border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Foto saat ini</p>
                        <p class="mt-1">Unggah foto baru jika ingin mengganti foto yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="photo"
                name="photo"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2 text-sm text-ink shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20 focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('photo'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('photo'),
                ])
                @error('photo') aria-invalid="true" aria-describedby="error-photo" @enderror
            >
            <p class="mt-2 text-xs text-muted">Format yang didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
            @error('photo')
                <p id="error-photo" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-2 block text-sm font-semibold text-midnight">Urutan Tampil</label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                value="{{ old('sort_order', $testimonial?->sort_order ?? 0) }}"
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
            href="{{ route('admin.testimoni.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $testimonial ? 'Simpan Perubahan' : 'Tambah Testimoni' }}
        </button>
    </div>
</form>
