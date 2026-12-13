@props(['siteSetting' => null])

<div class="bg-midnight text-white/70">
    <div class="container-page flex flex-col gap-2 py-2.5 text-xs sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
            @if ($siteSetting?->phone)
                <a
                    href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSetting->phone) }}"
                    class="inline-flex items-center gap-2 transition-colors duration-150 ease-out hover:text-gold"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293a1.125 1.125 0 0 1-1.21.38 12.035 12.035 0 0 1-7.143-7.143 1.125 1.125 0 0 1 .38-1.21l1.293-.97c.348-.261.529-.688.438-1.107L6.81 3.402A1.125 1.125 0 0 0 5.719 2.55H4.5A2.25 2.25 0 0 0 2.25 4.8v1.95Z" />
                    </svg>
                    <span>{{ $siteSetting->phone }}</span>
                </a>
            @endif

            @if ($siteSetting?->email)
                <a
                    href="mailto:{{ $siteSetting->email }}"
                    class="inline-flex items-center gap-2 transition-colors duration-150 ease-out hover:text-gold"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    <span>{{ $siteSetting->email }}</span>
                </a>
            @endif
        </div>

        <x-public.social-links :site-setting="$siteSetting" variant="topbar" />
    </div>
</div>
