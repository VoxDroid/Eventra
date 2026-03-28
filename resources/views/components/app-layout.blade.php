<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Eventra') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/splash.js'])
</head>
<body class="h-full font-sans antialiased text-slate-200 selection:bg-indigo-500/30 selection:text-indigo-200 min-h-screen flex flex-col overflow-x-hidden">
    <!-- Splash Screen -->
    <div id="splash-overlay" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950">
        <div id="splash-logo" class="opacity-0 scale-50">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-glow">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-4xl font-black tracking-tighter text-white font-display">EVENTRA</span>
            </div>
        </div>
    </div>
    @impersonating
        <div class="bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white shadow-md relative z-[60]">
            <span>You are currently impersonating <strong>{{ Auth::user()->name }}</strong>.</span>
            <a href="{{ route('impersonate.leave') }}" class="ml-4 underline hover:text-indigo-100 transition-colors" data-turbo="false">Stop Impersonating</a>
        </div>
    @endImpersonating

    <div class="flex-grow flex flex-col">
        <x-navigation />

        @if (isset($header))
            <header class="bg-slate-950/50 border-b border-white/5 backdrop-blur-sm">
                <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <div class="fade-in-up">
                        {{ $header }}
                    </div>
                </div>
            </header>
        @endif

        <main class="flex-grow">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="page-content">
                    {{ $slot }}
                </div>
            </div>
        </main>

        <x-footer />
    </div>

    @stack('scripts')
</body>
</html>
