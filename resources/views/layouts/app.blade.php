<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! SEOTools::generate() !!}

    <title>{{ config('app.name', 'Eventra') }}</title>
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
<body class="min-h-screen flex flex-col bg-[var(--ev-bg)] text-[var(--ev-ink)] font-sans antialiased overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[var(--ev-accent-btn)] focus:text-white focus:text-xs focus:font-bold">
        Skip to content
    </a>

    @impersonating
        <div class="bg-[var(--ev-accent)] px-4 py-2 text-center text-xs font-semibold text-white border-b border-[var(--ev-border-strong)] relative z-[60]">
            <span>IMPERSONATING: <strong>{{ Auth::user()->name }}</strong></span>
            <a href="{{ route('impersonate.leave') }}" class="ml-4 underline hover:opacity-80" data-turbo="false">Stop Impersonating</a>
        </div>
    @endImpersonating

    <x-navigation />

    @if (isset($header))
        <header class="border-b border-[var(--ev-border)] bg-[var(--ev-surface)]">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <main id="main-content" class="grow">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
