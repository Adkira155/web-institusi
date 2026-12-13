@php
    $selectedRole = old('role', $user?->roles->first()?->name);
    $isActive = old('is_active', $user?->is_active ?? true);
@endphp

<form
    method="POST"
    action="{{ $user ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}"
    class="space-y-6"
>
    @csrf

    @if ($user)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-midnight">Nama</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user?->name) }}"
                required
                autofocus
                autocomplete="name"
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
            <label for="email" class="mb-2 block text-sm font-semibold text-midnight">Alamat Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user?->email) }}"
                required
                autocomplete="email"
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

        <div>
            <label for="role" class="mb-2 block text-sm font-semibold text-midnight">Role</label>
            <select
                id="role"
                name="role"
                required
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('role'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('role'),
                ])
                @error('role') aria-invalid="true" aria-describedby="error-role" @enderror
            >
                <option value="" disabled @selected($selectedRole === null)>Pilih role</option>
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role')
                <p id="error-role" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-start gap-3 pt-7">
            <input type="hidden" name="is_active" value="0">
            <input
                id="is_active"
                name="is_active"
                type="checkbox"
                value="1"
                @checked((bool) $isActive)
                class="mt-0.5 h-4 w-4 rounded border-line text-primary focus:ring-primary"
            >
            <div>
                <label for="is_active" class="text-sm font-semibold text-midnight">Akun aktif</label>
                <p class="mt-1 text-xs leading-5 text-muted">
                    Akun nonaktif tidak dapat masuk ke area admin.
                </p>
                @error('is_active')
                    <p class="mt-2 text-sm text-crimson">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-midnight">
                Kata Sandi
                @if ($user)
                    <span class="font-normal text-muted">(opsional)</span>
                @endif
            </label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                @if (! $user) required @endif
                @class([
                    'block w-full rounded-md border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:ring-primary',
                    'border-line focus:border-primary' => ! $errors->has('password'),
                    'border-crimson focus:border-crimson focus:ring-crimson' => $errors->has('password'),
                ])
                @error('password') aria-invalid="true" aria-describedby="error-password" @enderror
            >
            @if ($user)
                <p class="mt-2 text-xs text-muted">Kosongkan jika tidak ingin mengubah kata sandi.</p>
            @endif
            @error('password')
                <p id="error-password" class="mt-2 text-sm text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-midnight">Konfirmasi Kata Sandi</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                @if (! $user) required @endif
                class="block w-full rounded-md border border-line bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:ring-primary"
            >
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.pengguna.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-midnight transition-colors hover:bg-warm-gray"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            {{ $user ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
        </button>
    </div>
</form>
