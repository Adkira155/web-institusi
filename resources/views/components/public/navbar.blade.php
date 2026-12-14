@props(['siteSetting' => null])

@php
    $navigation = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profil'), 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index'), 'active' => request()->is('program-studi*')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->is('berita*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->is('pengumuman*')],
        ['label' => 'Agenda', 'url' => route('agendas.index'), 'active' => request()->is('agenda*')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->is('fasilitas*')],
        ['label' => 'Kontak', 'url' => route('contact.index'), 'active' => request()->is('kontak*')],
    ];

    $institutionName = $siteSetting?->institution_name ?? config('app.name');
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-line bg-surface shadow-nav">
    <nav class="container-page flex h-20 items-center justify-between gap-6" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <img
                src="{{ $siteSetting?->logoUrl() ?? asset('images/placeholder/logo.svg') }}"
                alt="Logo {{ $institutionName }}"
                class="h-12 w-12 shrink-0 object-contain"
            >
            <span class="min-w-0">
                <span class="block truncate font-display text-[17px] font-bold leading-tight tracking-tight text-midnight">
                    {{ $institutionName }}
                </span>
                @if ($siteSetting?->tagline)
                    <span class="mt-0.5 hidden max-w-[26rem] truncate text-[11px] leading-4 text-muted xl:block">
                        {{ $siteSetting->tagline }}
                    </span>
                @endif
            </span>
        </a>

        <div class="hidden items-center gap-1 lg:flex">
            @foreach ($navigation as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="rounded-md px-3 py-2 text-sm font-semibold transition-colors duration-150 ease-out {{ $item['active'] ? 'bg-primary/10 text-primary' : 'text-midnight hover:bg-primary/5 hover:text-primary' }}"
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <a
                href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                class="hidden items-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 lg:inline-flex"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
                {{ auth()->check() ? 'Dasbor' : 'Login' }}
            </a>

            <button
                type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-md text-midnight transition-colors duration-150 ease-out hover:bg-primary/10 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                aria-label="Buka menu navigasi"
                aria-controls="menu-utama-mobile"
                x-bind:aria-expanded="open"
                @click="open = !open"
            >
                <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
                <svg x-cloak x-show="open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>

    <div id="menu-utama-mobile" x-cloak x-show="open" x-transition class="border-t border-line bg-surface lg:hidden">
        <div class="container-page space-y-1 py-4">
            @foreach ($navigation as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="block rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-150 ease-out {{ $item['active'] ? 'bg-primary/10 text-primary' : 'text-midnight hover:bg-primary/5 hover:text-primary' }}"
                    @if ($item['active']) aria-current="page" @endif
                    @click="open = false"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <a
                href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                class="mt-2 flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-semibold text-white transition-colors duration-150 ease-out hover:bg-primary/90"
                @click="open = false"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
                {{ auth()->check() ? 'Dasbor' : 'Login' }}
            </a>
        </div>
    </div>
</header>
