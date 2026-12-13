@props(['slides'])

<section
    class="relative isolate overflow-hidden bg-midnight"
    aria-label="Sorotan beranda"
    x-data="{
        active: 0,
        total: {{ $slides->count() }},
        timer: null,
        init() {
            this.start();
        },
        start() {
            if (this.total < 2) {
                return;
            }

            this.stop();
            this.timer = setInterval(() => this.next(), 6000);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        go(index) {
            this.active = index;
        },
        next() {
            this.active = (this.active + 1) % this.total;
        },
        prev() {
            this.active = (this.active - 1 + this.total) % this.total;
        }
    }"
    @mouseenter="stop()"
    @mouseleave="start()"
>
    <div class="absolute inset-0">
        @foreach ($slides as $index => $slide)
            <div x-cloak x-show="active === {{ $index }}" x-transition.opacity.duration.700ms class="absolute inset-0">
                <img
                    src="{{ $slide->imageUrl() }}"
                    alt="{{ $slide->title }}"
                    class="h-full w-full object-cover"
                >
            </div>
        @endforeach

        <div class="absolute inset-0 bg-gradient-to-r from-midnight/95 via-midnight/80 to-midnight/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-midnight/70 via-midnight/10 to-transparent"></div>
    </div>

    <div class="container-page relative flex min-h-[560px] items-center pb-40 pt-24 sm:pb-44 lg:min-h-[640px] lg:pb-48">
        <div class="max-w-3xl">
            @foreach ($slides as $index => $slide)
                <div x-cloak x-show="active === {{ $index }}" x-transition.opacity.duration.500ms>
                    <h1 class="font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-[3.5rem] lg:leading-[1.08]">
                        {{ $slide->title }}
                    </h1>

                    @if ($slide->subtitle)
                        <p class="mt-6 max-w-2xl text-base leading-7 text-white/80 sm:text-lg sm:leading-8">
                            {{ $slide->subtitle }}
                        </p>
                    @endif

                    @if ($slide->button_text && $slide->button_link)
                        @php
                            $buttonUrl = str_starts_with($slide->button_link, 'http://') || str_starts_with($slide->button_link, 'https://')
                                ? $slide->button_link
                                : url($slide->button_link);
                        @endphp

                        <div class="mt-10">
                            <a
                                href="{{ $buttonUrl }}"
                                class="inline-flex items-center gap-2 rounded-md bg-gold px-7 py-3.5 text-[15px] font-semibold text-midnight transition-colors duration-150 ease-out hover:bg-gold-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-midnight"
                            >
                                {{ $slide->button_text }}
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="absolute inset-x-0 bottom-6 z-20">
        <div class="container-page flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                @foreach ($slides as $index => $slide)
                    <button
                        type="button"
                        @click="go({{ $index }}); start()"
                        :class="active === {{ $index }} ? 'w-10 bg-gold' : 'w-3 bg-white/50 hover:bg-white/80'"
                        class="h-1.5 rounded-full transition-all duration-150 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="Tampilkan slide {{ $index + 1 }}"
                    ></button>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <span class="mr-2 hidden text-xs font-semibold uppercase tracking-[0.18em] text-white/60 sm:block" x-text="String(active + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0')"></span>

                <button
                    type="button"
                    @click="prev(); start()"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-white/35 text-white transition-colors duration-150 ease-out hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    aria-label="Slide sebelumnya"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>

                <button
                    type="button"
                    @click="next(); start()"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-white/35 text-white transition-colors duration-150 ease-out hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    aria-label="Slide berikutnya"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>
