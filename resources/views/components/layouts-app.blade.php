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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-200 selection:bg-indigo-500 selection:text-white">
    <div class="min-h-full">
        @impersonating($guard = null)
        <div class="bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white shadow-md relative z-[60]">
            <span>You are currently impersonating <strong>{{ Auth::user()->name }}</strong>.</span>
            <a href="{{ route('impersonate.leave') }}" class="ml-4 underline hover:text-indigo-100 transition-colors">Stop Impersonating</a>
        </div>
        @endimpersonating

        <!-- Navigation -->
        <nav class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/5">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <a href="/" class="flex items-center gap-2 group">
                                <img class="h-8 w-auto transition-transform group-hover:scale-105" src="{{ asset('images/logo.png') }}" alt="Eventra">
                                <span class="text-xl font-bold tracking-tight text-white font-display">Eventra</span>
                            </a>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <a href="/events" class="rounded-md px-3 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-all">Events</a>
                                <a href="/venues" class="rounded-md px-3 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-all">Venues</a>
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6">
                            @auth
                                <livewire:notification-bell />

                                <!-- Profile dropdown -->
                                <div class="relative ml-3 group">
                                    <button type="button" class="flex max-w-xs items-center rounded-full bg-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-800">
                                        <img class="h-8 w-8 rounded-full" src="{{ Auth::user()->getAvatarUrl() }}" alt="">
                                    </button>
                                    <div class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-slate-900 py-1 shadow-lg ring-1 ring-white/10 focus:outline-none opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                        <a href="{{ route('profile.show', Auth::user()->username) }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Your Profile</a>
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Settings</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Sign out</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-white">Sign In</a>
                                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all">Get Started</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <header class="bg-slate-950 shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @if (isset($header))
                    {{ $header }}
                @endif
            </div>
        </header>

        <main class="page-transition">
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
             if (window.gsap) {
                gsap.from(".page-transition", {
                    duration: 0.8,
                    y: 10,
                    opacity: 0,
                    ease: "power2.out"
                });
            }
        });
    </script>
</body>
</html>
