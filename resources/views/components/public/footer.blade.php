@props(['siteSetting' => null, 'systemLinks' => []])

@php
    $systemLinks = collect($systemLinks);

    $quickLinks = [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil', 'url' => route('profil')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index')],
        ['label' => 'Berita', 'url' => route('news.index')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index')],
        ['label' => 'Kontak', 'url' => route('contact.index')],
    ];

    $institutionName = $siteSetting?->institution_name ?? config('app.name');
@endphp

<footer class="bg-midnight text-white/75">
    <div class="container-page py-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img
                        src="{{ $siteSetting?->logoUrl() ?? asset('images/placeholder/logo.svg') }}"
                        alt="Logo {{ $institutionName }}"
                        class="h-12 w-12 object-contain"
                    >
                    <span class="font-display text-lg font-bold leading-tight text-white">{{ $institutionName }}</span>
                </a>

                @if ($siteSetting?->footer_text)
                    <p class="mt-5 text-sm leading-6 text-white/60">{{ $siteSetting->footer_text }}</p>
                @endif

                @if ($siteSetting?->address)
                    <p class="mt-4 flex items-start gap-2 text-sm leading-6 text-white/60">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $siteSetting->address }}</span>
                    </p>
                @endif
            </div>

            <div>
                <h2 class="font-display text-sm font-bold uppercase tracking-[0.14em] text-gold">Tautan Cepat</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="inline-flex items-center gap-2 text-white/65 transition-colors duration-150 ease-out hover:text-gold">
                                <span class="h-1 w-1 rounded-full bg-gold/70" aria-hidden="true"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="font-display text-sm font-bold uppercase tracking-[0.14em] text-gold">Sistem Informasi</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @forelse ($systemLinks as $link)
                        <li>
                            <a
                                href="{{ $link->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group inline-flex items-center gap-2 text-white/65 transition-colors duration-150 ease-out hover:text-gold"
                            >
                                {{ $link->name }}
                                <svg class="h-3.5 w-3.5 opacity-50 transition-opacity duration-150 ease-out group-hover:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8" />
                                </svg>
                            </a>
                        </li>
                    @empty
                        <li class="text-white/45">Belum ada tautan sistem informasi.</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h2 class="font-display text-sm font-bold uppercase tracking-[0.14em] text-gold">Kontak</h2>

                <ul class="mt-5 space-y-3 text-sm">
                    @if ($siteSetting?->phone)
                        <li>
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSetting->phone) }}"
                                class="inline-flex items-center gap-2 text-white/65 transition-colors duration-150 ease-out hover:text-gold"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293a1.125 1.125 0 0 1-1.21.38 12.035 12.035 0 0 1-7.143-7.143 1.125 1.125 0 0 1 .38-1.21l1.293-.97c.348-.261.529-.688.438-1.107L6.81 3.402A1.125 1.125 0 0 0 5.719 2.55H4.5A2.25 2.25 0 0 0 2.25 4.8v1.95Z" />
                                </svg>
                                <span>{{ $siteSetting->phone }}</span>
                            </a>
                        </li>
                    @endif

                    @if ($siteSetting?->email)
                        <li>
                            <a
                                href="mailto:{{ $siteSetting->email }}"
                                class="inline-flex items-center gap-2 text-white/65 transition-colors duration-150 ease-out hover:text-gold"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                <span>{{ $siteSetting->email }}</span>
                            </a>
                        </li>
                    @endif

                    @if ($siteSetting?->service_hours)
                        <li class="flex items-start gap-2 text-white/60">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>{{ $siteSetting->service_hours }}</span>
                        </li>
                    @endif
                </ul>

                <div class="mt-6">
                    <x-public.social-links :site-setting="$siteSetting" variant="footer" />
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page py-5">
            <p class="text-center text-xs text-white/50">
                &copy; {{ now()->year }} {{ $institutionName }}. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>
