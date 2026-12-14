@props(['siteSetting' => null])

@php
    $institutionName = $siteSetting?->institution_name ?? config('app.name');

    $contentNavigation = [
        [
            'label' => 'Berita',
            'route' => 'admin.berita.index',
            'permission' => 'berita.lihat',
            'icon' => 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z',
        ],
        [
            'label' => 'Pengumuman',
            'route' => 'admin.pengumuman.index',
            'permission' => 'pengumuman.lihat',
            'icon' => 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46',
        ],
        [
            'label' => 'Agenda',
            'route' => 'admin.agenda.index',
            'permission' => 'agenda.lihat',
            'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        ],
        [
            'label' => 'Hero',
            'route' => 'admin.hero.index',
            'permission' => 'hero.lihat',
            'icon' => 'm2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
        ],
        [
            'label' => 'Sambutan',
            'route' => 'admin.sambutan.edit',
            'permission' => 'sambutan.lihat',
            'icon' => 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z',
        ],
        [
            'label' => 'Visi & Misi',
            'route' => 'admin.visimisi.index',
            'permission' => 'visimisi.lihat',
            'icon' => 'M3 3h18v12H6l-3 3V3Z',
        ],
        [
            'label' => 'Program Studi',
            'route' => 'admin.prodi.index',
            'permission' => 'prodi.lihat',
            'icon' => 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
        ],
        [
            'label' => 'Fasilitas',
            'route' => 'admin.fasilitas.index',
            'permission' => 'fasilitas.lihat',
            'icon' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z',
        ],
        [
            'label' => 'Testimoni',
            'route' => 'admin.testimoni.index',
            'permission' => 'testimoni.lihat',
            'icon' => 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z',
        ],
        [
            'label' => 'Tautan Sistem',
            'route' => 'admin.tautansistem.index',
            'permission' => 'tautansistem.lihat',
            'icon' => 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244',
        ],
    ];

    $adminNavigation = [
        [
            'label' => 'Pengguna',
            'route' => 'admin.pengguna.index',
            'permission' => 'pengguna.lihat',
            'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
        [
            'label' => 'Role',
            'route' => 'admin.role.index',
            'permission' => 'role.lihat',
            'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        ],
        [
            'label' => 'Pengaturan',
            'route' => 'admin.pengaturan.edit',
            'permission' => 'pengaturan.lihat',
            'icon' => 'M12 6.75a5.25 5.25 0 1 0 0 10.5 5.25 5.25 0 0 0 0-10.5ZM12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364-6.364-1.06 1.06M6.696 17.304l-1.06 1.06m12.728 0-1.06-1.06M6.696 6.696l-1.06-1.06',
        ],
    ];
@endphp

<aside
    id="sidebar-admin"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-midnight text-white transition-transform duration-200 ease-out lg:static lg:z-auto"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-5">
        <img
            src="{{ $siteSetting?->logoUrl() ?? asset('images/placeholder/logo.svg') }}"
            alt="Logo {{ $institutionName }}"
            class="h-11 w-11 shrink-0 object-contain"
        >
        <div class="min-w-0">
            <p class="truncate font-display text-sm font-bold leading-tight">{{ $institutionName }}</p>
            <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-gold">Panel Admin</p>
        </div>
        <button
            type="button"
            class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-md text-white/70 transition-colors hover:bg-white/10 hover:text-white lg:hidden"
            aria-label="Tutup menu admin"
            @click="sidebarOpen = false"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6" aria-label="Navigasi admin">
        <div class="space-y-1">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/40">Utama</p>
            <x-admin.nav-link
                :href="route('admin.dashboard')"
                :active="request()->routeIs('admin.dashboard')"
                icon="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 6A2.25 2.25 0 0 1 15.75 3.75H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 8.25 20.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"
            >
                Dasbor
            </x-admin.nav-link>
        </div>

        <div class="space-y-1">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/40">Konten</p>

            @foreach ($contentNavigation as $item)
                @can($item['permission'])
                    <x-admin.nav-link
                        :href="route($item['route'])"
                        :active="request()->routeIs($item['route'])"
                        :icon="$item['icon']"
                    >
                        {{ $item['label'] }}
                    </x-admin.nav-link>
                @endcan
            @endforeach
        </div>

        @canany(['pengguna.lihat', 'role.lihat', 'pengaturan.lihat'])
            <div class="space-y-1">
                <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/40">Administrasi</p>

                @foreach ($adminNavigation as $item)
                    @can($item['permission'])
                        <x-admin.nav-link
                            :href="route($item['route'])"
                            :active="request()->routeIs($item['route'])"
                            :icon="$item['icon']"
                        >
                            {{ $item['label'] }}
                        </x-admin.nav-link>
                    @endcan
                @endforeach
            </div>
        @endcanany
    </nav>

    <div class="border-t border-white/10 p-4">
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-midnight-muted transition-colors hover:bg-white/5 hover:text-white"
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
            Lihat Situs
        </a>
    </div>
</aside>
