@php
    $selectedIsActive = old('is_active', $systemLink?->is_active ?? true);
@endphp

<form
    method="POST"
    action="{{ $systemLink ? route('admin.tautansistem.update', $systemLink) : route('admin.tautansistem.store') }}"
    class="space-y-6"
>
    @csrf

    @if ($systemLink)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama Tautan</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $systemLink?->name) }}"
                required
                autofocus
                maxlength="255"
                placeholder="Contoh: SIAKAD, E-Learning, Portal Mahasiswa"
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
            <label for="url" class="mb-2 block text-sm font-semibold text-midnight">URL Tautan</label>
            <input
                id="url"
                name="url"
                type="url"
                value="{{ old('url', $systemLink?->url) }}"
                required
                maxlength="255"
                placeholder="https://siakad.example.ac.id"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('url'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('url'),
                ])
                @error('url') aria-invalid="true" aria-describedby="error-url" @enderror
            >
            <p class="mt-2 text-xs text-muted">URL harus lengkap dengan protokol (http:// atau https://).</p>
            @error('url')
                <p id="error-url" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-2 block text-sm font-semibold text-midnight">Urutan Tampil</label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                value="{{ old('sort_order', $systemLink?->sort_order ?? 0) }}"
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
            href="{{ route('admin.tautansistem.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $systemLink ? 'Simpan Perubahan' : 'Tambah Tautan' }}
        </button>
    </div>
</form>
