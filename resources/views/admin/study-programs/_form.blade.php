@php
    $selectedIsActive = old('is_active', $studyProgram?->is_active ?? true);
    $selectedLevel = old('level', $studyProgram?->level ?? '');
@endphp

<form
    method="POST"
    action="{{ $studyProgram ? route('admin.prodi.update', $studyProgram) : route('admin.prodi.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($studyProgram)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama Program Studi</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $studyProgram?->name) }}"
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
            @if ($studyProgram)
                <p class="mt-2 text-xs text-muted">
                    Slug saat ini: <span class="font-medium text-midnight">{{ $studyProgram->slug }}</span> (diperbarui otomatis dari nama + jenjang).
                </p>
            @else
                <p class="mt-2 text-xs text-muted">Slug URL akan dibuat otomatis dari nama + jenjang dan dijamin unik.</p>
            @endif
            @error('name')
                <p id="error-name" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="level" class="mb-2 block text-sm font-semibold text-midnight">Jenjang Pendidikan</label>
            <select
                id="level"
                name="level"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('level'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('level'),
                ])
                @error('level') aria-invalid="true" aria-describedby="error-level" @enderror
            >
                <option value="">Pilih jenjang</option>
                <option value="D3" @selected($selectedLevel === 'D3')>D3 - Diploma Tiga</option>
                <option value="D4" @selected($selectedLevel === 'D4')>D4 - Diploma Empat</option>
                <option value="S1" @selected($selectedLevel === 'S1')>S1 - Sarjana</option>
                <option value="S2" @selected($selectedLevel === 'S2')>S2 - Magister</option>
                <option value="S3" @selected($selectedLevel === 'S3')>S3 - Doktor</option>
            </select>
            @error('level')
                <p id="error-level" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="accreditation" class="mb-2 block text-sm font-semibold text-midnight">
                Akreditasi
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="accreditation"
                name="accreditation"
                type="text"
                value="{{ old('accreditation', $studyProgram?->accreditation) }}"
                maxlength="50"
                placeholder="Contoh: A, Unggul, Baik Sekali"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('accreditation'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('accreditation'),
                ])
                @error('accreditation') aria-invalid="true" aria-describedby="error-accreditation" @enderror
            >
            @error('accreditation')
                <p id="error-accreditation" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="head_of_program" class="mb-2 block text-sm font-semibold text-midnight">
                Ketua Program Studi
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="head_of_program"
                name="head_of_program"
                type="text"
                value="{{ old('head_of_program', $studyProgram?->head_of_program) }}"
                maxlength="255"
                placeholder="Contoh: Dr. Budi Santoso, M.Kom"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('head_of_program'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('head_of_program'),
                ])
                @error('head_of_program') aria-invalid="true" aria-describedby="error-head-of-program" @enderror
            >
            @error('head_of_program')
                <p id="error-head-of-program" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="mb-2 block text-sm font-semibold text-midnight">Deskripsi Program Studi</label>
            <textarea
                id="description"
                name="description"
                rows="6"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('description'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('description'),
                ])
                @error('description') aria-invalid="true" aria-describedby="error-description" @enderror
            >{{ old('description', $studyProgram?->description) }}</textarea>
            @error('description')
                <p id="error-description" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="image" class="mb-2 block text-sm font-semibold text-midnight">
                Gambar Program Studi
                @if ($studyProgram)
                    <span class="font-normal text-muted">(opsional)</span>
                @endif
            </label>

            @if ($studyProgram && $studyProgram->image)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $studyProgram->imageUrl() }}"
                        alt="Pratinjau gambar {{ $studyProgram->name }}"
                        class="h-16 w-24 rounded-md border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Gambar program studi saat ini</p>
                        <p class="mt-1">Unggah gambar baru jika ingin mengganti gambar yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @if (!$studyProgram) required @endif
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
                value="{{ old('sort_order', $studyProgram?->sort_order ?? 0) }}"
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
            href="{{ route('admin.prodi.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $studyProgram ? 'Simpan Perubahan' : 'Tambah Program Studi' }}
        </button>
    </div>
</form>
