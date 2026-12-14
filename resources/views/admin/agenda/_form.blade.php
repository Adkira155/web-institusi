@php
    $selectedIsActive = old('is_active', $agenda?->is_active ?? true);
    $eventDate = old('event_date', $agenda?->event_date?->format('Y-m-d'));
    $endDate = old('end_date', $agenda?->end_date?->format('Y-m-d'));
@endphp

<form
    method="POST"
    action="{{ $agenda ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($agenda)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-2 block text-sm font-semibold text-midnight">Judul Agenda</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $agenda?->title) }}"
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
            <label for="description" class="mb-2 block text-sm font-semibold text-midnight">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('description'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('description'),
                ])
                @error('description') aria-invalid="true" aria-describedby="error-description" @enderror
            >{{ old('description', $agenda?->description) }}</textarea>
            <p class="mt-2 text-xs text-muted">Jelaskan tujuan, peserta, dan rangkaian kegiatan agenda.</p>
            @error('description')
                <p id="error-description" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="event_date" class="mb-2 block text-sm font-semibold text-midnight">Tanggal Kegiatan</label>
            <input
                id="event_date"
                name="event_date"
                type="date"
                value="{{ $eventDate }}"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('event_date'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('event_date'),
                ])
                @error('event_date') aria-invalid="true" aria-describedby="error-event-date" @enderror
            >
            @error('event_date')
                <p id="error-event-date" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="end_date" class="mb-2 block text-sm font-semibold text-midnight">
                Tanggal Berakhir
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <input
                id="end_date"
                name="end_date"
                type="date"
                value="{{ $endDate }}"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('end_date'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('end_date'),
                ])
                @error('end_date') aria-invalid="true" aria-describedby="error-end-date" @enderror
            >
            <p class="mt-2 text-xs text-muted">Isi jika kegiatan berlangsung lebih dari satu hari.</p>
            @error('end_date')
                <p id="error-end-date" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="location" class="mb-2 block text-sm font-semibold text-midnight">Lokasi Kegiatan</label>
            <input
                id="location"
                name="location"
                type="text"
                value="{{ old('location', $agenda?->location) }}"
                required
                maxlength="255"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('location'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('location'),
                ])
                @error('location') aria-invalid="true" aria-describedby="error-location" @enderror
            >
            @error('location')
                <p id="error-location" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="image" class="mb-2 block text-sm font-semibold text-midnight">
                Gambar Agenda
                <span class="font-normal text-muted">(opsional)</span>
            </label>

            @if ($agenda && $agenda->image)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $agenda->imageUrl() }}"
                        alt="Pratinjau gambar {{ $agenda->title }}"
                        class="h-16 w-24 rounded-md border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Gambar agenda saat ini</p>
                        <p class="mt-1">Unggah gambar baru jika ingin mengganti gambar yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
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
            href="{{ route('admin.agenda.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $agenda ? 'Simpan Perubahan' : 'Tambah Agenda' }}
        </button>
    </div>
</form>
