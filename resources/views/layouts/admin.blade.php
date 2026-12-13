@php
    $roleLabels = [
        'super_admin' => 'Super Admin',
        'admin_konten' => 'Admin Konten',
        'editor' => 'Editor',
    ];

    $roleKey = auth()->user()?->getRoleNames()->first();
    $roleLabel = $roleLabels[$roleKey] ?? 'Pengguna';
    $initial = mb_strtoupper(mb_substr(auth()->user()->name, 0, 1));
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>@yield('title', 'Dasbor') &mdash; Admin {{ $siteSetting?->institution_name ?? config('app.name') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-warm-gray font-sans text-ink antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-40 bg-midnight/60 lg:hidden"
                aria-hidden="true"
                @click="sidebarOpen = false"
            ></div>

            <x-admin.sidebar :site-setting="$siteSetting" />

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-30 flex h-20 items-center gap-4 border-b border-line bg-surface/95 px-4 shadow-nav backdrop-blur sm:px-6 lg:px-8">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-midnight transition-colors hover:bg-primary/10 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                        aria-label="Buka menu admin"
                        aria-controls="sidebar-admin"
                        @click="sidebarOpen = true"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">Panel Admin</p>
                        <h1 class="truncate font-display text-lg font-bold text-midnight">@yield('title', 'Dasbor')</h1>
                    </div>

                    <div class="ml-auto flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold text-midnight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-muted">{{ $roleLabel }}</p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">
                            {{ $initial }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-md border border-line bg-surface px-3 py-2 text-sm font-semibold text-midnight transition-colors hover:border-crimson/30 hover:bg-crimson/5 hover:text-crimson focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-crimson"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                </svg>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    @if (session('success') || session('error') || session('status'))
                        <div class="mb-6">
                            <x-flash-messages />
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
