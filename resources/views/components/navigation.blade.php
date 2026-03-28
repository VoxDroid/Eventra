<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur-xl border-b border-white/5 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tighter text-white font-display">EVENTRA</span>
                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-1">
                        <a href="/calendar" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-900 transition-all {{ request()->is('calendar*') ? 'bg-slate-900 text-white' : '' }}">Calendar</a>
                        <a href="/events" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-900 transition-all {{ request()->is('events*') ? 'bg-slate-900 text-white' : '' }}">Events</a>
                        <a href="/venues" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-900 transition-all {{ request()->is('venues*') ? 'bg-slate-900 text-white' : '' }}">Venues</a>
                        <a href="/organizations" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-900 transition-all {{ request()->is('organizations*') ? 'bg-slate-900 text-white' : '' }}">Organizations</a>
                    </div>
                </div>
            </div>

            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6 gap-3">
                    @auth
                        <livewire:notification-bell />

                        <!-- Profile dropdown -->
                        <div class="relative ml-2" x-data="{ profileOpen: false }" @click.away="profileOpen = false">
                            <button @click="profileOpen = !profileOpen" type="button" class="flex items-center gap-2 rounded-full bg-slate-900 pr-3 pl-1 py-1 text-sm border border-white/5 hover:border-white/20 transition-all focus:outline-none">
                                <img class="h-7 w-7 rounded-full border border-white/10" src="{{ Auth::user()->getAvatarUrl() }}" alt="">
                                <span class="font-medium text-slate-300">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="profileOpen"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-xl bg-slate-900/90 backdrop-blur-xl border border-white/10 py-1 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">

                                <a href="{{ route('profile.show', Auth::user()->username) }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-white/5">Your Profile</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-white/5">Settings</a>

                                <div class="border-t border-white/5 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-rose-400 hover:bg-rose-500/10">Sign out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Sign In</a>
                            <a href="{{ route('register') }}" class="btn-press rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-glow hover:bg-indigo-500 transition-all">Get Started</a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex md:hidden">
                <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-400 hover:bg-slate-800 hover:text-white focus:outline-none">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': open, 'block': !open }" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg :class="{'block': open, 'hidden': !open }" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden border-t border-white/5 bg-slate-950/95 backdrop-blur-xl">
        <div class="space-y-1 px-2 pb-3 pt-2">
            <a href="/calendar" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-white">Calendar</a>
            <a href="/events" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-white">Events</a>
            <a href="/venues" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-white">Venues</a>
            <a href="/organizations" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-300 hover:bg-slate-800 hover:text-white">Organizations</a>
        </div>
        <div class="border-t border-white/5 pb-3 pt-4 px-4">
            @auth
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-10 w-10 rounded-full border border-white/10" src="{{ Auth::user()->getAvatarUrl() }}" alt="">
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                        <div class="text-sm font-medium text-slate-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.show', Auth::user()->username) }}" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-800 hover:text-white">Your Profile</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-800 hover:text-white">Settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left rounded-lg px-3 py-2 text-base font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300">Sign out</button>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-3">
                    <a href="{{ route('login') }}" class="block w-full rounded-lg px-3 py-2 text-center text-base font-medium text-slate-300 border border-white/5 hover:bg-slate-800">Sign In</a>
                    <a href="{{ route('register') }}" class="block w-full rounded-lg bg-indigo-600 px-3 py-2 text-center text-base font-medium text-white shadow-glow">Get Started</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
