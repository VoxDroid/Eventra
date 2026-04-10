<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Eventra') }} - Authentication</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-white selection:bg-indigo-500 selection:text-white">
    <!-- Dynamic Gradient Background -->
    <div id="bg-canvas" class="fixed inset-0 pointer-events-none -z-10 opacity-60 blur-3xl overflow-hidden">
        <div class="gradient-dot absolute w-[600px] h-[600px] bg-indigo-600 rounded-full mix-blend-screen animate-pulse" style="top: -10%; left: -10%;"></div>
        <div class="gradient-dot absolute w-[500px] h-[500px] bg-violet-700 rounded-full mix-blend-screen opacity-50" style="bottom: 0%; right: 0%;"></div>
        <div class="gradient-dot absolute w-[400px] h-[400px] bg-cyan-500 rounded-full mix-blend-screen opacity-40" style="top: 50%; left: 40%;"></div>
    </div>

    <main class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 relative z-0">
        <div class="sm:mx-auto sm:w-full sm:max-w-md auth-card-entrance">
            <div class="flex justify-center mb-8">
                <a href="/" class="flex items-center gap-3 group">
                    <img class="h-16 w-auto transition-transform group-hover:scale-105 duration-500" src="{{ asset('logo.png') }}" alt="{{ config('app.name') }}">
                </a>
            </div>

            <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 shadow-2xl rounded-2xl ring-1 ring-white/10 sm:p-10">
                {{ $slot }}
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.gsap) {
                // Background animation
                gsap.to(".gradient-dot", {
                    duration: 20,
                    x: "random(-100, 100)",
                    y: "random(-100, 100)",
                    repeat: -1,
                    yoyo: true,
                    ease: "sine.inOut",
                    stagger: {
                        amount: 5,
                        from: "random"
                    }
                });

                // Entrance animation
                gsap.from(".auth-card-entrance", {
                    duration: 1.2,
                    y: 30,
                    opacity: 0,
                    ease: "power3.out",
                    delay: 0.2
                });
            }
        });
    </script>
</body>
</html>
