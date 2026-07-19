<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/mentionhub-logo.svg') }}">

        <title>{{ config('app.name', 'MentionHub') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Theme: apply saved/preferred mode before paint to avoid flash -->
        <script>
            (function () {
                var saved = localStorage.getItem('theme');
                var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="glass-progress-bar" aria-hidden="true"></div>

        <div class="glass-shell min-h-screen">
            <button type="button" class="theme-toggle fixed top-4 right-4 sm:top-6 sm:right-6 z-10" aria-label="Ganti mode gelap/terang">
                <svg class="icon-sun w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m8.25-9H21M3 12h1.5m12.02-6.02 1.06-1.06M6.42 17.58l-1.06 1.06m0-13.28 1.06 1.06M17.58 17.58l1.06 1.06M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                </svg>
                <svg class="icon-moon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>

            <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
                <a href="/" wire:navigate class="flex items-center gap-2 mb-6">
                    <img src="{{ asset('images/mentionhub-logo.svg') }}" alt="MentionHub" class="w-12 h-12 rounded-2xl">
                    <span class="font-semibold text-xl" style="color: var(--text-primary);">MentionHub</span>
                </a>

                <div class="glass-panel--strong w-full sm:max-w-md px-6 py-6 overflow-hidden" style="border-radius: 1.75rem;">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
