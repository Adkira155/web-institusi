@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl border border-line bg-surface p-6 shadow-card">
            <div class="mb-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Administrasi</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-midnight">Pengaturan Situs</h2>
                <p class="mt-2 text-sm text-muted">
                    Kelola identitas, kontak, media sosial, teks footer, dan warna tema website.
                </p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.pengaturan.update') }}"
                enctype="multipart/form-data"
                class="space-y-8"
            >
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <h3 class="border-b border-line pb-3 font-display text-base font-bold text-midnight">Identitas Institusi</h3>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label for="institution_name" class="mb-2 block text-sm font-semibold text-midnight">Nama Institusi</label>
                            <input
                                id="institution_name"
                                name="institution_name"
                                type="text"
                                value="{{ old('institution_name', $siteSetting?->institution_name) }}"
                                required
                                autofocus
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('institution_name'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('institution_name'),
                                ])
                                @error('institution_name') aria-invalid="true" aria-describedby="error-institution-name" @enderror
                            >
                            @error('institution_name')
                                <p id="error-institution-name" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="abbreviation" class="mb-2 block text-sm font-semibold text-midnight">Singkatan</label>
                            <input
                                id="abbreviation"
                                name="abbreviation"
                                type="text"
                                value="{{ old('abbreviation', $siteSetting?->abbreviation) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('abbreviation'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('abbreviation'),
                                ])
                                @error('abbreviation') aria-invalid="true" aria-describedby="error-abbreviation" @enderror
                            >
                            @error('abbreviation')
                                <p id="error-abbreviation" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label for="tagline" class="mb-2 block text-sm font-semibold text-midnight">Tagline</label>
                            <input
                                id="tagline"
                                name="tagline"
                                type="text"
                                value="{{ old('tagline', $siteSetting?->tagline) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('tagline'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('tagline'),
                                ])
                                @error('tagline') aria-invalid="true" aria-describedby="error-tagline" @enderror
                            >
                            @error('tagline')
                                <p id="error-tagline" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-3">
                            <label class="mb-2 block text-sm font-semibold text-midnight">Logo Institusi</label>

                            <div class="mb-4 flex flex-wrap items-center gap-4 rounded-md border border-line bg-warm-gray/40 p-4">
                                <img
                                    src="{{ $siteSetting?->logoUrl() ?? asset('images/placeholder/logo.svg') }}"
                                    alt="Logo {{ $siteSetting?->institution_name ?? 'institusi' }}"
                                    class="h-20 w-20 rounded-md border border-line bg-surface object-contain p-2 shadow-sm"
                                >
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">Logo saat ini</p>
                                    <p class="mt-1 text-sm text-ink">{{ $siteSetting?->logo ?: 'Belum ada logo khusus' }}</p>
                                </div>
                            </div>

                            <input
                                id="logo"
                                name="logo"
                                type="file"
                                accept="image/jpeg,image/jpg,image/png,image/webp"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary file:mr-4 file:rounded file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20',
                                    'border-line focus:border-primary' => ! $errors->has('logo'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('logo'),
                                ])
                                @error('logo') aria-invalid="true" aria-describedby="error-logo" @enderror
                            >
                            <p class="mt-2 text-xs text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti logo.</p>
                            @error('logo')
                                <p id="error-logo" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="border-b border-line pb-3 font-display text-base font-bold text-midnight">Kontak dan Layanan</h3>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="address" class="mb-2 block text-sm font-semibold text-midnight">Alamat</label>
                            <input
                                id="address"
                                name="address"
                                type="text"
                                value="{{ old('address', $siteSetting?->address) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('address'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('address'),
                                ])
                                @error('address') aria-invalid="true" aria-describedby="error-address" @enderror
                            >
                            @error('address')
                                <p id="error-address" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-midnight">Telepon</label>
                            <input
                                id="phone"
                                name="phone"
                                type="text"
                                value="{{ old('phone', $siteSetting?->phone) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('phone'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('phone'),
                                ])
                                @error('phone') aria-invalid="true" aria-describedby="error-phone" @enderror
                            >
                            @error('phone')
                                <p id="error-phone" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-midnight">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email', $siteSetting?->email) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('email'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('email'),
                                ])
                                @error('email') aria-invalid="true" aria-describedby="error-email" @enderror
                            >
                            @error('email')
                                <p id="error-email" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="service_hours" class="mb-2 block text-sm font-semibold text-midnight">Jam Layanan</label>
                            <input
                                id="service_hours"
                                name="service_hours"
                                type="text"
                                value="{{ old('service_hours', $siteSetting?->service_hours) }}"
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('service_hours'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('service_hours'),
                                ])
                                @error('service_hours') aria-invalid="true" aria-describedby="error-service-hours" @enderror
                            >
                            @error('service_hours')
                                <p id="error-service-hours" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="border-b border-line pb-3 font-display text-base font-bold text-midnight">Media Sosial</h3>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="facebook" class="mb-2 block text-sm font-semibold text-midnight">Facebook</label>
                            <input
                                id="facebook"
                                name="facebook"
                                type="url"
                                value="{{ old('facebook', $siteSetting?->facebook) }}"
                                placeholder="https://facebook.com/..."
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('facebook'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('facebook'),
                                ])
                                @error('facebook') aria-invalid="true" aria-describedby="error-facebook" @enderror
                            >
                            @error('facebook')
                                <p id="error-facebook" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="instagram" class="mb-2 block text-sm font-semibold text-midnight">Instagram</label>
                            <input
                                id="instagram"
                                name="instagram"
                                type="url"
                                value="{{ old('instagram', $siteSetting?->instagram) }}"
                                placeholder="https://instagram.com/..."
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('instagram'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('instagram'),
                                ])
                                @error('instagram') aria-invalid="true" aria-describedby="error-instagram" @enderror
                            >
                            @error('instagram')
                                <p id="error-instagram" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="youtube" class="mb-2 block text-sm font-semibold text-midnight">YouTube</label>
                            <input
                                id="youtube"
                                name="youtube"
                                type="url"
                                value="{{ old('youtube', $siteSetting?->youtube) }}"
                                placeholder="https://youtube.com/..."
                                @class([
                                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                                    'border-line focus:border-primary' => ! $errors->has('youtube'),
                                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('youtube'),
                                ])
                                @error('youtube') aria-invalid="true" aria-describedby="error-youtube" @enderror
                            >
                            @error('youtube')
                                <p id="error-youtube" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="border-b border-line pb-3 font-display text-base font-bold text-midnight">Teks Footer</h3>

                    <div>
                        <label for="footer_text" class="mb-2 block text-sm font-semibold text-midnight">Teks Footer</label>
                        <textarea
                            id="footer_text"
                            name="footer_text"
                            rows="4"
                            @class([
                                'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink shadow-sm focus:ring-primary',
                                'border-line focus:border-primary' => ! $errors->has('footer_text'),
                                'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('footer_text'),
                            ])
                            @error('footer_text') aria-invalid="true" aria-describedby="error-footer-text" @enderror
                        >{{ old('footer_text', $siteSetting?->footer_text) }}</textarea>
                        @error('footer_text')
                            <p id="error-footer-text" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="border-b border-line pb-3 font-display text-base font-bold text-midnight">Warna Tema</h3>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div x-data="{ color: @js(old('primary_color', $siteSetting?->primary_color ?? '#2456A0')) }">
                            <label for="primary_color" class="mb-2 block text-sm font-semibold text-midnight">Warna Utama</label>
                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    x-model="color"
                                    class="h-11 w-16 cursor-pointer rounded-md border border-line bg-surface p-1 shadow-sm"
                                    aria-label="Pilih warna utama"
                                >
                                <input
                                    id="primary_color"
                                    name="primary_color"
                                    type="text"
                                    x-model="color"
                                    maxlength="7"
                                    pattern="^#[0-9A-Fa-f]{6}$"
                                    @class([
                                        'block w-full rounded-md border bg-surface px-3.5 py-2.5 font-mono text-sm text-ink shadow-sm focus:ring-primary',
                                        'border-line focus:border-primary' => ! $errors->has('primary_color'),
                                        'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('primary_color'),
                                    ])
                                    @error('primary_color') aria-invalid="true" aria-describedby="error-primary-color" @enderror
                                >
                            </div>
                            <p class="mt-2 text-xs text-muted">Format hex, contoh #2456A0. Dipakai untuk tombol dan aksen utama.</p>
                            @error('primary_color')
                                <p id="error-primary-color" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ color: @js(old('accent_color', $siteSetting?->accent_color ?? '#F5D98B')) }">
                            <label for="accent_color" class="mb-2 block text-sm font-semibold text-midnight">Warna Aksen</label>
                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    x-model="color"
                                    class="h-11 w-16 cursor-pointer rounded-md border border-line bg-surface p-1 shadow-sm"
                                    aria-label="Pilih warna aksen"
                                >
                                <input
                                    id="accent_color"
                                    name="accent_color"
                                    type="text"
                                    x-model="color"
                                    maxlength="7"
                                    pattern="^#[0-9A-Fa-f]{6}$"
                                    @class([
                                        'block w-full rounded-md border bg-surface px-3.5 py-2.5 font-mono text-sm text-ink shadow-sm focus:ring-primary',
                                        'border-line focus:border-primary' => ! $errors->has('accent_color'),
                                        'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('accent_color'),
                                    ])
                                    @error('accent_color') aria-invalid="true" aria-describedby="error-accent-color" @enderror
                                >
                            </div>
                            <p class="mt-2 text-xs text-muted">Format hex, contoh #F5D98B. Dipakai untuk tombol sekunder dan sorotan.</p>
                            @error('accent_color')
                                <p id="error-accent-color" class="mt-2 text-sm text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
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
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
