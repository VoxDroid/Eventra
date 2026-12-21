<x-app-layout>
    {{-- Architectural Hero Ledger --}}
    <section class="border border-[var(--ev-border-strong)] bg-[var(--ev-surface)] mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-8 p-8 sm:p-12 border-b lg:border-b-0 lg:border-r border-[var(--ev-border)]">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[var(--ev-accent)] text-white text-[11px] font-bold uppercase tracking-widest mb-6">
                    Organization Event Ledger
                </div>

                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-[var(--ev-ink)] leading-[1.1] mb-6">
                    Schedule events, coordinate venues, and govern approvals in one place.
                </h1>

                <p class="text-sm sm:text-base leading-relaxed text-[var(--ev-ink-muted)] max-w-2xl mb-8">
                    Eventra unifies organization event submissions, conflict-checked venue bookings, attendee registration, and role-based moderation without visual clutter.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('events.index') }}" class="ev-btn-primary uppercase tracking-wider">
                        Browse Events
                    </a>
                    <a href="{{ route('calendar') }}" class="ev-btn-secondary uppercase tracking-wider">
                        Open Calendar
                    </a>
                    <a href="{{ route('events.create') }}" class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[var(--ev-accent)] hover:underline">
                        Submit Event &rarr;
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 bg-[var(--ev-surface-subtle)] p-8 flex flex-col justify-between">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-ink-faint)] pb-3 border-b border-[var(--ev-border)] mb-6">
                        Live System Metrics
                    </div>
                    <dl class="space-y-6">
                        <div class="flex items-baseline justify-between border-b border-[var(--ev-border)] pb-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink-muted)]">Approved Events</dt>
                            <dd class="text-3xl font-bold text-[var(--ev-ink)]">{{ number_format($stats['events_count']) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between border-b border-[var(--ev-border)] pb-4">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink-muted)]">Active Members</dt>
                            <dd class="text-3xl font-bold text-[var(--ev-ink)]">{{ number_format($stats['users_count']) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between pb-2">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink-muted)]">Verified Venues</dt>
                            <dd class="text-3xl font-bold text-[var(--ev-ink)]">{{ number_format($stats['venues_count']) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-8 pt-4 border-t border-[var(--ev-border)] flex items-center justify-between text-[11px] text-[var(--ev-ink-faint)]">
                    <span>VOXDROID / EVENTRA</span>
                    <span class="font-bold text-[var(--ev-accent)]">GPL-3.0</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 01 / Featured Events --}}
    <section class="mb-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 mb-8 border-b border-[var(--ev-border-strong)]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-1">01 / Curated</p>
                <h2 class="text-2xl font-bold text-[var(--ev-ink)]">Featured Events</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)]">
                View All Events &rarr;
            </a>
        </div>

        @if($featuredEvents->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        @else
            <div class="ev-card p-10 text-center">
                <p class="text-sm font-semibold text-[var(--ev-ink)] mb-2">No featured events yet.</p>
                <p class="text-xs text-[var(--ev-ink-muted)] mb-5">Submit an organization event to populate the schedule.</p>
                <a href="{{ route('events.create') }}" class="ev-btn-primary uppercase text-xs">Submit Event</a>
            </div>
        @endif
    </section>

    {{-- 02 / Event Categories --}}
    <section class="mb-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 mb-8 border-b border-[var(--ev-border-strong)]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-1">02 / Taxonomy</p>
                <h2 class="text-2xl font-bold text-[var(--ev-ink)]">Browse by Category</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)]">
                Filter Directory &rarr;
            </a>
        </div>

        @if(isset($categories) && $categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('events.index', ['category' => $category->id]) }}" class="ev-card p-4 flex items-center justify-between gap-3 group">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-3 h-3 shrink-0 border border-[var(--ev-border-strong)]" style="background-color: {{ $category->color_code }}"></span>
                            <span class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink)] group-hover:text-[var(--ev-accent)] truncate">{{ $category->name }}</span>
                        </div>
                        <span class="text-[11px] font-semibold text-[var(--ev-ink-faint)]">{{ $category->events_count ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="ev-card p-8 text-center">
                <p class="text-sm font-semibold text-[var(--ev-ink)]">No categories available yet.</p>
            </div>
        @endif
    </section>

    {{-- 03 / Upcoming Schedule --}}
    <section class="mb-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 mb-8 border-b border-[var(--ev-border-strong)]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-1">03 / Chronological</p>
                <h2 class="text-2xl font-bold text-[var(--ev-ink)]">Upcoming Schedule</h2>
            </div>
            <a href="{{ route('calendar') }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:text-[var(--ev-accent)]">
                Full Calendar &rarr;
            </a>
        </div>

        @if(isset($upcomingEvents) && $upcomingEvents->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($upcomingEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        @else
            <div class="ev-card p-8 text-center">
                <p class="text-sm font-semibold text-[var(--ev-ink)]">No upcoming events scheduled.</p>
            </div>
        @endif
    </section>

    {{-- Quick Directory Modules --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('venues.index') }}" class="ev-card p-6 group">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-2">Directory / 01</p>
            <h3 class="text-lg font-bold text-[var(--ev-ink)] group-hover:text-[var(--ev-accent)] mb-2">Venues &amp; Capacity</h3>
            <p class="text-xs leading-relaxed text-[var(--ev-ink-muted)]">Inspect auditoriums, rooms, seating limits, and conflict-checked booking availability.</p>
        </a>
        <a href="{{ route('organizations.index') }}" class="ev-card p-6 group">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-2">Directory / 02</p>
            <h3 class="text-lg font-bold text-[var(--ev-ink)] group-hover:text-[var(--ev-accent)] mb-2">Organizations</h3>
            <p class="text-xs leading-relaxed text-[var(--ev-ink-muted)]">Explore registered student, department, and partner organizations hosting campus events.</p>
        </a>
        <a href="{{ route('calendar') }}" class="ev-card p-6 group">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[var(--ev-accent)] mb-2">Directory / 03</p>
            <h3 class="text-lg font-bold text-[var(--ev-ink)] group-hover:text-[var(--ev-accent)] mb-2">Master Calendar</h3>
            <p class="text-xs leading-relaxed text-[var(--ev-ink-muted)]">Filter approved events by month, week, or agenda list with live JSON feed synchronization.</p>
        </a>
    </section>
</x-app-layout>
