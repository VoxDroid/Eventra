<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Eventra') }} — Authentication</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <script>
        (function () {
            try {
                const saved = localStorage.getItem('eventra-theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col justify-center bg-[var(--ev-bg)] text-[var(--ev-ink)] font-sans antialiased ev-grid-bg">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[var(--ev-accent-btn)] focus:text-white focus:text-xs focus:font-bold">Skip to content</a>
    <main id="main-content" class="mx-auto w-full max-w-md px-6 py-12">
        <div class="mb-6 flex items-center justify-between">
            <a href="/" class="inline-flex items-center gap-3 group">
                <img class="h-9 w-9 object-contain" src="{{ asset('logo.png') }}" alt="{{ config('app.name', 'Eventra') }}">
                <span class="text-lg font-bold tracking-tight text-[var(--ev-ink)] uppercase">EVENTRA</span>
            </a>
            <button type="button" data-theme-toggle aria-label="Toggle color theme" class="min-h-[44px] px-3 py-2 text-xs font-semibold uppercase tracking-wider border border-[var(--ev-border-control)] bg-[var(--ev-surface)] text-[var(--ev-ink-muted)] hover:border-[var(--ev-border-strong)] hover:text-[var(--ev-ink)] transition-colors cursor-pointer">
                <span class="dark:hidden">DARK</span>
                <span class="hidden dark:inline">LIGHT</span>
            </button>
        </div>

        <div class="bg-[var(--ev-surface)] border border-[var(--ev-border-strong)] p-8">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-[var(--ev-ink-faint)]">
            <a href="/" class="hover:text-[var(--ev-accent)] transition-colors">&larr; Back to Eventra</a>
        </p>
    </main>
</body>
</html>
