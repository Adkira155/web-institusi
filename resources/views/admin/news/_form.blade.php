@php
    $canPublish = auth()->user()?->can('berita.terbitkan') ?? false;
    $selectedStatus = old('status', $news?->status ?? 'draft');
    $publishedAtValue = old('published_at', $news?->published_at?->format('Y-m-d\TH:i'));
    $authorName = $news?->user?->name ?? auth()->user()?->name;
@endphp

<form
    method="POST"
    action="{{ $news ? route('admin.berita.update', $news) : route('admin.berita.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf

    @if ($news)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-2 block text-sm font-semibold text-midnight">Judul Berita</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $news?->title) }}"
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
            @if ($news)
                <p class="mt-2 text-xs text-muted">
                    Slug saat ini: <span class="font-medium text-midnight">{{ $news->slug }}</span> (diperbarui otomatis dari judul).
                </p>
            @else
                <p class="mt-2 text-xs text-muted">Slug URL akan dibuat otomatis dan unik dari judul berita.</p>
            @endif
            @error('title')
                <p id="error-title" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="excerpt" class="mb-2 block text-sm font-semibold text-midnight">
                Ringkasan
                <span class="font-normal text-muted">(opsional)</span>
            </label>
            <textarea
                id="excerpt"
                name="excerpt"
                rows="3"
                maxlength="255"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('excerpt'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('excerpt'),
                ])
                @error('excerpt') aria-invalid="true" aria-describedby="error-excerpt" @enderror
            >{{ old('excerpt', $news?->excerpt) }}</textarea>
            <p class="mt-2 text-xs text-muted">Ringkasan singkat berita, maksimal 255 karakter.</p>
            @error('excerpt')
                <p id="error-excerpt" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="content" class="mb-2 block text-sm font-semibold text-midnight">Isi Berita</label>
            <textarea
                id="content"
                name="content"
                rows="10"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('content'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('content'),
                ])
                @error('content') aria-invalid="true" aria-describedby="error-content" @enderror
            >{{ old('content', $news?->content) }}</textarea>
            @error('content')
                <p id="error-content" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="cover_image" class="mb-2 block text-sm font-semibold text-midnight">
                Gambar Sampul
                @if ($news)
                    <span class="font-normal text-muted">(opsional)</span>
                @endif
            </label>

            @if ($news && $news->cover_image)
                <div class="mb-3 flex items-center gap-4 rounded-lg border border-line bg-warm-gray/50 p-3">
                    <img
                        src="{{ $news->coverImageUrl() }}"
                        alt="Pratinjau gambar sampul {{ $news->title }}"
                        class="h-16 w-24 rounded-md border border-line object-cover"
                    >
                    <div class="min-w-0 text-xs text-muted">
                        <p class="font-semibold text-midnight">Gambar sampul saat ini</p>
                        <p class="mt-1">Unggah gambar baru jika ingin mengganti gambar sampul yang ada.</p>
                    </div>
                </div>
            @endif

            <input
                id="cover_image"
                name="cover_image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2 text-sm text-ink shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20 focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('cover_image'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('cover_image'),
                ])
                @error('cover_image') aria-invalid="true" aria-describedby="error-cover-image" @enderror
            >
            <p class="mt-2 text-xs text-muted">Format yang didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
            @error('cover_image')
                <p id="error-cover-image" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        @if ($canPublish)
            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-midnight">Status Publikasi</label>
                <select
                    id="status"
                    name="status"
                    required
                    @class([
                        'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                        'border-line focus:border-primary' => ! $errors->has('status'),
                        'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('status'),
                    ])
                    @error('status') aria-invalid="true" aria-describedby="error-status" @enderror
                >
                    <option value="draft" @selected($selectedStatus === 'draft')>Draf</option>
                    <option value="published" @selected($selectedStatus === 'published')>Terbit</option>
                </select>
                @error('status')
                    <p id="error-status" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="published_at" class="mb-2 block text-sm font-semibold text-midnight">
                    Tanggal Terbit
                    <span class="font-normal text-muted">(opsional)</span>
                </label>
                <input
                    id="published_at"
                    name="published_at"
                    type="datetime-local"
                    value="{{ $publishedAtValue }}"
                    @class([
                        'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                        'border-line focus:border-primary' => ! $errors->has('published_at'),
                        'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('published_at'),
                    ])
                    @error('published_at') aria-invalid="true" aria-describedby="error-published-at" @enderror
                >
                <p class="mt-2 text-xs text-muted">Jika status Terbit dan dikosongkan, waktu saat ini akan digunakan.</p>
                @error('published_at')
                    <p id="error-published-at" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div class="sm:col-span-2 rounded-lg border border-gold/40 bg-gold/10 px-4 py-3 text-sm text-midnight">
                Berita yang Anda simpan akan berstatus <span class="font-semibold">Draf</span> hingga diterbitkan oleh Admin Konten atau Super Admin.
            </div>
        @endif

        <div class="sm:col-span-2 rounded-lg border border-line bg-warm-gray/50 px-4 py-3 text-xs text-muted">
            Penulis: <span class="font-semibold text-midnight">{{ $authorName ?? 'Pengguna' }}</span>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.berita.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $news ? 'Simpan Perubahan' : 'Tambah Berita' }}
        </button>
    </div>
</form>
