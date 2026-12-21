<footer class="mt-auto border-t border-[var(--ev-border)] bg-[var(--ev-surface)]">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-[var(--ev-border)]">
            <div class="md:col-span-2">
                <a href="/" class="inline-flex items-center gap-2.5 mb-4">
                    <img class="h-8 w-8 object-contain" src="{{ asset('logo.png') }}" alt="{{ config('app.name', 'Eventra') }}">
                    <span class="text-base font-bold tracking-wider text-[var(--ev-ink)] uppercase">EVENTRA</span>
                </a>
                <p class="text-xs leading-relaxed text-[var(--ev-ink-muted)] max-w-md">
                    Open-source, organization-focused event scheduling, venue management, and multi-stage approval workflows built with Laravel, Filament, Livewire, and FullCalendar.
                </p>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-ink)] mb-4">Directory</h3>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('calendar') }}" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Schedule Calendar</a></li>
                    <li><a href="{{ route('events.index') }}" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Upcoming Events</a></li>
                    <li><a href="{{ route('venues.index') }}" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Venue Directory</a></li>
                    <li><a href="{{ route('organizations.index') }}" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Organizations</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-ink)] mb-4">Project</h3>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="https://github.com/VoxDroid/Eventra" target="_blank" rel="noopener noreferrer" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Source Repository</a></li>
                    <li><a href="https://voxdroid.github.io/Eventra/" target="_blank" rel="noopener noreferrer" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Documentation</a></li>
                    <li><a href="https://github.com/VoxDroid/Eventra/issues" target="_blank" rel="noopener noreferrer" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)] transition-colors">Issue Tracker</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-[11px] text-[var(--ev-ink-faint)]">
            <p>&copy; {{ date('Y') }} Eventra &middot; Licensed under GPL-3.0 &middot; Maintained by VoxDroid.</p>
            <p class="uppercase tracking-wider">LARAVEL 13 &middot; FILAMENT 5 &middot; LIVEWIRE 4</p>
        </div>
    </div>
</footer>
