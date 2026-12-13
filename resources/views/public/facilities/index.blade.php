@extends('layouts.public')

@section('title', 'Fasilitas')
@section('description', 'Sarana dan prasarana yang mendukung kegiatan akademik, penelitian, dan kemahasiswaan.')

@section('content')
    <section class="bg-midnight py-12 lg:py-16" aria-labelledby="judul-halaman-fasilitas">
        <div class="container-page">
            <x-public.breadcrumb :items="[['label' => 'Fasilitas']]" />

            <h1 id="judul-halaman-fasilitas" class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.1]">
                Fasilitas Kampus
            </h1>

            <p class="mt-4 max-w-2xl text-[15px] leading-7 text-white/70 sm:text-base">
                Sarana dan prasarana yang mendukung kegiatan akademik, penelitian, dan kemahasiswaan.
            </p>
        </div>
    </section>

    <section class="bg-warm-gray py-12 lg:py-16" aria-labelledby="galeri-fasilitas">
        <div class="container-page">
            <h2 id="galeri-fasilitas" class="sr-only">Galeri fasilitas</h2>

            @if ($facilities->isEmpty())
                <div class="rounded-lg border border-dashed border-line bg-surface p-10 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-warm-gray text-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                        </svg>
                    </span>

                    <h3 class="mt-4 font-display text-lg font-semibold text-midnight">
                        Belum ada fasilitas
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                        Data fasilitas kampus belum tersedia saat ini.
                    </p>
                </div>
            @else
                <div
                    x-data="{
                        open: false,
                        image: '',
                        name: '',
                        description: '',
                        showFacility(detail) {
                            this.image = detail.image;
                            this.name = detail.name;
                            this.description = detail.description;
                            this.open = true;
                        },
                        close() {
                            this.open = false;
                        }
                    }"
                    @open-facility.window="showFacility($event.detail)"
                    @keydown.escape.window="close()"
                >
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($facilities as $facility)
                            <x-public.facility-card :facility="$facility" />
                        @endforeach
                    </div>

                    <div
                        x-cloak
                        x-show="open"
                        class="fixed inset-0 z-[70] flex items-end justify-center p-4 sm:items-center"
                        role="dialog"
                        aria-modal="true"
                        :aria-label="name"
                    >
                        <div
                            x-show="open"
                            x-transition.opacity.duration.200ms
                            class="absolute inset-0 bg-midnight/80"
                            @click="close()"
                            aria-hidden="true"
                        ></div>

                        <div
                            x-show="open"
                            x-transition.duration.200ms
                            class="relative w-full max-w-2xl overflow-hidden rounded-lg bg-surface shadow-modal"
                        >
                            <button
                                type="button"
                                @click="close()"
                                class="absolute right-3 top-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-md bg-midnight/70 text-white transition-colors duration-150 ease-out hover:bg-midnight focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                                aria-label="Tutup detail fasilitas"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <img
                                :src="image"
                                :alt="name"
                                loading="lazy"
                                decoding="async"
                                class="aspect-[16/9] w-full bg-warm-gray object-cover"
                            >

                            <div class="p-6 sm:p-8">
                                <h2 class="break-words font-display text-xl font-bold leading-7 text-midnight sm:text-2xl" x-text="name"></h2>
                                <p class="mt-3 break-words text-[15px] leading-7 text-muted sm:text-base sm:leading-8" x-text="description || 'Deskripsi fasilitas belum tersedia.'"></p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
