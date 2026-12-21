<nav aria-label="Primary" class="sticky top-0 z-50 bg-[var(--ev-surface)] border-b border-[var(--ev-border)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="/" class="flex items-center gap-2.5 shrink-0 min-h-[44px]">
                    <img class="h-8 w-8 object-contain" src="{{ asset('logo.png') }}" width="32" height="32" alt="{{ config('app.name', 'Eventra') }}">
                    <span class="text-base font-bold tracking-wider text-[var(--ev-ink)] uppercase">EVENTRA</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('calendar') }}" {{ request()->is('calendar*') ? 'aria-current="page"' : '' }} class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider border transition-colors {{ request()->is('calendar*') ? 'border-[var(--ev-border-strong)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)]' : 'border-transparent text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:border-[var(--ev-border)]' }}"><x-blender-icon name="calendar" class="w-5 h-5" :eager="true" />Calendar</a>
                    <a href="{{ route('events.index') }}" {{ request()->is('events*') ? 'aria-current="page"' : '' }} class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider border transition-colors {{ request()->is('events*') ? 'border-[var(--ev-border-strong)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)]' : 'border-transparent text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:border-[var(--ev-border)]' }}"><x-blender-icon name="events" class="w-5 h-5" :eager="true" />Events</a>
                    <a href="{{ route('venues.index') }}" {{ request()->is('venues*') ? 'aria-current="page"' : '' }} class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider border transition-colors {{ request()->is('venues*') ? 'border-[var(--ev-border-strong)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)]' : 'border-transparent text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:border-[var(--ev-border)]' }}"><x-blender-icon name="venues" class="w-5 h-5" :eager="true" />Venues</a>
                    <a href="{{ route('organizations.index') }}" {{ request()->is('organizations*') ? 'aria-current="page"' : '' }} class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider border transition-colors {{ request()->is('organizations*') ? 'border-[var(--ev-border-strong)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)]' : 'border-transparent text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:border-[var(--ev-border)]' }}"><x-blender-icon name="organizations" class="w-5 h-5" :eager="true" />Organizations</a>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <button type="button" data-theme-toggle aria-label="Toggle light and dark theme" class="px-3 py-2 text-xs font-semibold uppercase tracking-wider border border-[var(--ev-border-control)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] transition-colors cursor-pointer">
                    <span class="dark:hidden">DARK</span>
                    <span class="hidden dark:inline">LIGHT</span>
                </button>

                @auth
                    <a href="{{ route('events.create') }}" class="ev-btn-primary !py-1.5 !px-3.5 !text-xs uppercase tracking-wider">
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-[var(--ev-surface)] border border-white/30">
                            <x-blender-icon name="submit" class="w-4 h-4" :eager="true" />
                        </span>
                        Submit Event
                    </a>
                    <livewire:notification-bell />

                    <div class="relative" x-data="{ profileOpen: false }" @click.away="profileOpen = false">
                        <button @click="profileOpen = !profileOpen" :aria-expanded="profileOpen" aria-haspopup="true" type="button" class="flex items-center gap-2 border border-[var(--ev-border-control)] bg-[var(--ev-surface-subtle)] px-2.5 py-1.5 text-xs font-semibold text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] transition-colors">
                            <img class="h-6 w-6 object-cover border border-[var(--ev-border)]" src="{{ Auth::user()->getAvatarUrl() }}" alt="{{ Auth::user()->name }}">
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-[var(--ev-ink-faint)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="profileOpen"
                             x-cloak
                             class="absolute right-0 z-20 mt-1.5 w-52 bg-[var(--ev-surface)] border border-[var(--ev-border-strong)] py-1">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Dashboard</a>
                            <a href="{{ route('profile.show', Auth::user()->username) }}" class="block px-4 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Your Profile</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Account Settings</a>
                            @if(Auth::user()->hasAnyRole(['super_admin', 'admin']))
                                <a href="/admin" class="block px-4 py-2 text-xs font-semibold text-[var(--ev-accent)] hover:bg-[var(--ev-surface-subtle)]">Admin Panel</a>
                            @endif
                            <div class="border-t border-[var(--ev-border)] my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-xs font-semibold text-[var(--ev-danger)] hover:bg-[var(--ev-surface-subtle)]">Sign Out</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] transition-colors">Sign In</a>
                    <a href="{{ route('register') }}" class="ev-btn-primary !py-2 !px-4 !text-xs uppercase tracking-wider">Get Started</a>
                @endauth
            </div>

            <div class="flex md:hidden items-center gap-2">
                <button type="button" data-theme-toggle aria-label="Toggle color theme" class="min-h-[44px] min-w-[44px] px-3 py-2 text-xs font-semibold uppercase border border-[var(--ev-border-control)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)]">
                    <span class="dark:hidden">DARK</span>
                    <span class="hidden dark:inline">LIGHT</span>
                </button>
                <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="Toggle main menu" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-[var(--ev-border-control)] p-2 text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)]">
                    <svg data-mobile-icon="open" class="block h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg data-mobile-icon="close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-nav-panel" class="hidden md:hidden border-t border-[var(--ev-border)] bg-[var(--ev-surface)]">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('calendar') }}" class="flex items-center gap-2.5 min-h-[44px] px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]"><x-blender-icon name="calendar" class="w-5 h-5" />Calendar</a>
            <a href="{{ route('events.index') }}" class="flex items-center gap-2.5 min-h-[44px] px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]"><x-blender-icon name="events" class="w-5 h-5" />Events</a>
            <a href="{{ route('venues.index') }}" class="flex items-center gap-2.5 min-h-[44px] px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]"><x-blender-icon name="venues" class="w-5 h-5" />Venues</a>
            <a href="{{ route('organizations.index') }}" class="flex items-center gap-2.5 min-h-[44px] px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]"><x-blender-icon name="organizations" class="w-5 h-5" />Organizations</a>
        </div>
        <div class="border-t border-[var(--ev-border)] px-4 py-4">
            @auth
                <div class="flex items-center gap-3 mb-3">
                    <img class="h-9 w-9 border border-[var(--ev-border)] object-cover" src="{{ Auth::user()->getAvatarUrl() }}" alt="{{ Auth::user()->name }}">
                    <div>
                        <div class="text-xs font-bold text-[var(--ev-ink)]">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-[var(--ev-ink-faint)]">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center min-h-[44px] px-3 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Dashboard</a>
                    <a href="{{ route('events.create') }}" class="flex items-center min-h-[44px] px-3 py-2 text-xs font-semibold text-[var(--ev-accent)] hover:bg-[var(--ev-surface-subtle)]">Submit Event</a>
                    <a href="{{ route('profile.show', Auth::user()->username) }}" class="flex items-center min-h-[44px] px-3 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Your Profile</a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center min-h-[44px] px-3 py-2 text-xs font-medium text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)]">Account Settings</a>
                    @if(Auth::user()->hasAnyRole(['super_admin', 'admin']))
                        <a href="/admin" class="flex items-center min-h-[44px] px-3 py-2 text-xs font-semibold text-[var(--ev-accent)] hover:bg-[var(--ev-surface-subtle)]">Admin Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center min-h-[44px] w-full text-left px-3 py-2 text-xs font-semibold text-[var(--ev-danger)] hover:bg-[var(--ev-surface-subtle)]">Sign Out</button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="ev-btn-secondary min-h-[44px] !text-xs uppercase">Sign In</a>
                    <a href="{{ route('register') }}" class="ev-btn-primary min-h-[44px] !text-xs uppercase">Get Started</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
