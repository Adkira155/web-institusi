<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('description', e($siteSetting?->tagline ?? $siteSetting?->footer_text ?? ''))">

        <title>@yield('title', 'Beranda') &mdash; {{ $siteSetting?->institution_name ?? config('app.name') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @php
            $primaryColor = $siteSetting?->primary_color;
            $accentColor = $siteSetting?->accent_color;
            $isValidHex = fn ($value) => is_string($value) && preg_match('/^#[0-9A-Fa-f]{6}$/', $value) === 1;
        @endphp

        @if (($primaryColor && $isValidHex($primaryColor)) || ($accentColor && $isValidHex($accentColor)))
            <style>
                :root {
                    @if ($primaryColor && $isValidHex($primaryColor))
                        --color-primary: {{ $primaryColor }};
                    @endif
                    @if ($accentColor && $isValidHex($accentColor))
                        --color-gold: {{ $accentColor }};
                        --color-gold-hover: color-mix(in srgb, {{ $accentColor }} 85%, #000);
                    @endif
                }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-surface font-sans text-ink antialiased">
        <div class="flex min-h-screen flex-col">
            <x-public.topbar :site-setting="$siteSetting" />
            <x-public.navbar :site-setting="$siteSetting" />

            <main class="flex-1">
                @if (session('success') || session('error') || session('status'))
                    <div class="container-page pt-6">
                        <x-flash-messages />
                    </div>
                @endif

                @yield('content')
            </main>

            <x-public.footer :site-setting="$siteSetting" :system-links="$systemLinks" />
        </div>
    </body>
</html>
