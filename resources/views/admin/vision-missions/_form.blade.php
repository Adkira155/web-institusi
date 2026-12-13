@php
    $selectedType = old('type', $visionMission?->type ?? '');
@endphp

<form
    method="POST"
    action="{{ $visionMission ? route('admin.visimisi.update', $visionMission) : route('admin.visimisi.store') }}"
    class="space-y-6"
>
    @csrf

    @if ($visionMission)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="type" class="mb-2 block text-sm font-semibold text-midnight">Tipe</label>
            <select
                id="type"
                name="type"
                required
                autofocus
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('type'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('type'),
                ])
                @error('type') aria-invalid="true" aria-describedby="error-type" @enderror
            >
                <option value="">Pilih tipe</option>
                <option value="visi" @selected($selectedType === 'visi')>Visi</option>
                <option value="misi" @selected($selectedType === 'misi')>Misi</option>
                <option value="tujuan" @selected($selectedType === 'tujuan')>Tujuan</option>
            </select>
            <p class="mt-2 text-xs text-muted">Visi biasanya 1 item, Misi dan Tujuan bisa banyak item.</p>
            @error('type')
                <p id="error-type" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="content" class="mb-2 block text-sm font-semibold text-midnight">Isi Konten</label>
            <textarea
                id="content"
                name="content"
                rows="6"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('content'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('content'),
                ])
                @error('content') aria-invalid="true" aria-describedby="error-content" @enderror
            >{{ old('content', $visionMission?->content) }}</textarea>
            @error('content')
                <p id="error-content" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="sort_order" class="mb-2 block text-sm font-semibold text-midnight">Urutan Tampil</label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                value="{{ old('sort_order', $visionMission?->sort_order ?? 0) }}"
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
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.visimisi.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $visionMission ? 'Simpan Perubahan' : 'Tambah Item' }}
        </button>
    </div>
</form>
