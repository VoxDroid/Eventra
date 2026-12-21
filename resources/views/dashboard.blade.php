<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <img class="h-12 w-12 rounded-sm border-2 border-[var(--ev-accent-btn)] p-0.5 object-cover" src="{{ Auth::user()->getAvatarUrl() }}" alt="{{ Auth::user()->name }}">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[var(--ev-ink)] font-display">
                        Welcome back, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-sm text-[var(--ev-ink-muted)]">Overview of your submissions, schedule, and alerts.</p>
                </div>
            </div>
            <a href="{{ route('events.create') }}" class="ev-btn-primary uppercase tracking-wider !text-xs">
                Submit Event &rarr;
            </a>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Stats Grid -->
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="ev-card p-6 group">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-2">Pending Events</dt>
                        <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['pending_count'] }}</dd>
                    </div>
                    <x-blender-icon name="pending" class="w-11 h-11 shrink-0" :eager="true" />
                </div>
                <div class="mt-4 text-xs font-semibold text-[var(--ev-warning)]">Awaiting Approval</div>
            </div>

            <div class="ev-card p-6 group">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-2">Approved Events</dt>
                        <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['approved_count'] }}</dd>
                    </div>
                    <x-blender-icon name="approval" class="w-11 h-11 shrink-0" :eager="true" />
                </div>
                <div class="mt-4 text-xs font-semibold text-[var(--ev-success)]">Live & Active</div>
            </div>

            <div class="ev-card p-6 group">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-2">Events Attended</dt>
                        <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['attended_count'] }}</dd>
                    </div>
                    <x-blender-icon name="attendees" class="w-11 h-11 shrink-0" :eager="true" />
                </div>
                <div class="mt-4 text-xs font-semibold text-[var(--ev-accent)]">Registered Since Join</div>
            </div>

            <div class="ev-card p-6 group">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-2">Notifications</dt>
                        <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['unread_notifications'] }}</dd>
                    </div>
                    <x-blender-icon name="bell" class="w-11 h-11 shrink-0" :eager="true" />
                </div>
                <div class="mt-4 text-xs font-semibold text-[var(--ev-accent)]">Unread Updates</div>
            </div>
        </dl>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Pending Events -->
            <section class="ev-card overflow-hidden">
                <div class="p-6 border-b border-[var(--ev-border)] flex items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-[var(--ev-ink)] font-display">My Pending Submissions</h2>
                    <a href="{{ route('events.create') }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-accent)] hover:underline">Submit New &rarr;</a>
                </div>
                <div class="divide-y divide-[var(--ev-border)]">
                    @forelse($pendingEvents as $event)
                        <div class="p-5 flex items-center gap-4 hover:bg-[var(--ev-surface-subtle)] transition-colors">
                            <div class="h-12 w-12 rounded-sm bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)] shrink-0 overflow-hidden">
                                <img src="{{ $event->getBannerUrl('thumb') }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                            </div>
                            <div class="grow min-w-0">
                                <p class="text-sm font-bold text-[var(--ev-ink)] truncate">{{ $event->title }}</p>
                                <p class="text-xs text-[var(--ev-ink-faint)]">{{ $event->created_at->diffForHumans() }} &middot; {{ $event->venue->name }}</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold text-[var(--ev-warning)] border border-[var(--ev-warning)] bg-[var(--ev-surface-subtle)] uppercase tracking-wider">
                                Pending
                            </span>
                        </div>
                    @empty
                        <div class="p-10 text-center space-y-3">
                            <x-blender-icon name="pending" class="w-14 h-14 mx-auto" />
                            <p class="text-sm font-semibold text-[var(--ev-ink)]">No pending submissions</p>
                            <p class="text-xs text-[var(--ev-ink-muted)]">Proposals you submit appear here until approved.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Notifications -->
            <section class="ev-card overflow-hidden">
                <div class="p-6 border-b border-[var(--ev-border)]">
                    <h2 class="text-lg font-bold text-[var(--ev-ink)] font-display">Recent Notifications</h2>
                </div>
                <div class="divide-y divide-[var(--ev-border)]">
                    @forelse($recentNotifications as $notification)
                        <div class="p-5 flex items-start gap-4 hover:bg-[var(--ev-surface-subtle)] transition-colors">
                            <div class="h-10 w-10 rounded-sm bg-[var(--ev-accent-soft)] flex items-center justify-center shrink-0 border border-[var(--ev-accent)]">
                                <x-blender-icon name="bell" class="h-6 w-6" />
                            </div>
                            <div class="grow">
                                <p class="text-sm font-medium text-[var(--ev-ink)] leading-snug">{{ $notification->data['message'] ?? 'New update available.' }}</p>
                                <p class="text-xs text-[var(--ev-ink-faint)] mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-10 text-center space-y-3">
                            <x-blender-icon name="bell" class="w-14 h-14 mx-auto" />
                            <p class="text-sm font-semibold text-[var(--ev-ink)]">All caught up</p>
                            <p class="text-xs text-[var(--ev-ink-muted)]">You have no unread activity notifications.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Upcoming Registrations -->
            <section class="ev-card overflow-hidden lg:col-span-2">
                <div class="p-6 border-b border-[var(--ev-border)] flex items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-[var(--ev-ink)] font-display">Upcoming Events You're Attending</h2>
                    <a href="{{ route('events.index') }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-accent)] hover:underline">Browse Events &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-wider border-b border-[var(--ev-border)]">
                                <th class="px-6 py-3.5">Event</th>
                                <th class="px-6 py-3.5">Category</th>
                                <th class="px-6 py-3.5">Venue</th>
                                <th class="px-6 py-3.5">Date & Time</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--ev-border)]">
                            @forelse($upcomingRegistrations as $registration)
                                <tr class="hover:bg-[var(--ev-surface-subtle)] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-sm bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)] overflow-hidden shrink-0">
                                                <img src="{{ $registration->event->getBannerUrl('thumb') }}" alt="{{ $registration->event->title }}" class="h-full w-full object-cover">
                                            </div>
                                            <span class="text-sm font-bold text-[var(--ev-ink)]">{{ $registration->event->title }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->category->name }}</td>
                                    <td class="px-6 py-4 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->venue->name }}</td>
                                    <td class="px-6 py-4 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->start_date->format('M d, Y · H:i') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('events.show', $registration->event->slug) }}" class="ev-btn-secondary !py-1.5 !px-3 !text-xs">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center">
                                        <x-blender-icon name="calendar" class="w-14 h-14 mx-auto mb-3" />
                                        <p class="text-sm font-semibold text-[var(--ev-ink)]">No upcoming registrations yet</p>
                                        <p class="text-xs text-[var(--ev-ink-muted)] mt-1">Explore the calendar to find upcoming organization events.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
