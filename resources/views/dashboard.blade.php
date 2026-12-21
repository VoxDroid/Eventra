<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <img class="h-12 w-12 rounded-full border-2 border-[var(--ev-accent)] p-0.5" src="{{ Auth::user()->getAvatarUrl() }}" alt="">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-[var(--ev-ink)] font-display">
                    Welcome back, {{ Auth::user()->name }}
                </h2>
                <p class="text-sm text-[var(--ev-ink-muted)]">Here's what's happening with your events and community.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm p-6 shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 text-[var(--ev-accent)]/10 group-hover:text-[var(--ev-accent)]/20 transition-colors">
                    <svg class="h-32 w-32" fill="currentColor" viewBox="0 0 24 24"><path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/></svg>
                </div>
                <dt class="text-sm font-medium text-[var(--ev-ink-muted)] mb-1">Pending Events</dt>
                <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['pending_count'] }}</dd>
                <div class="mt-4 flex items-center text-xs font-semibold text-[var(--ev-warning)]">
                    <span>Awaiting Approval</span>
                </div>
            </div>

            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm p-6 shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 text-emerald-500/10 group-hover:text-emerald-500/20 transition-colors">
                    <svg class="h-32 w-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <dt class="text-sm font-medium text-[var(--ev-ink-muted)] mb-1">Approved Events</dt>
                <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['approved_count'] }}</dd>
                <div class="mt-4 flex items-center text-xs font-semibold text-[var(--ev-success)]">
                    <span>Live & Active</span>
                </div>
            </div>

            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm p-6 shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 text-[var(--ev-accent)]/10 group-hover:text-[var(--ev-accent)]/20 transition-colors">
                    <svg class="h-32 w-32" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5s-3 1.34-3 3 1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                </div>
                <dt class="text-sm font-medium text-[var(--ev-ink-muted)] mb-1">Registered Since Join</dt>
                <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['attended_count'] }}</dd>
                <div class="mt-4 flex items-center text-xs font-semibold text-[var(--ev-accent)]">
                    <span>Events Participated</span>
                </div>
            </div>

            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm p-6 shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 text-[var(--ev-accent)]/10 group-hover:text-[var(--ev-accent)]/20 transition-colors">
                    <svg class="h-32 w-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
                </div>
                <dt class="text-sm font-medium text-[var(--ev-ink-muted)] mb-1">Notifications</dt>
                <dd class="text-3xl font-bold text-[var(--ev-ink)] font-display">{{ $stats['unread_notifications'] }}</dd>
                <div class="mt-4 flex items-center text-xs font-semibold text-[var(--ev-accent)]">
                    <span>Unread Updates</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            <!-- Pending Events -->
            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm overflow-hidden shadow-2xl">
                <div class="p-8 border-b border-[var(--ev-border)] flex items-center justify-between">
                    <h3 class="text-xl font-bold text-[var(--ev-ink)] font-display">My Pending Submissions</h3>
                    <a href="{{ route('events.create') }}" class="text-xs font-bold text-[var(--ev-accent)] hover:text-[var(--ev-accent)]">Submit New &rarr;</a>
                </div>
                <div class="divide-y divide-[var(--ev-border)]">
                    @forelse($pendingEvents as $event)
                        <div class="p-6 flex items-center gap-4 hover:bg-white/[0.02] transition-colors">
                            <div class="h-12 w-12 rounded-sm bg-[var(--ev-surface-subtle)] shrink-0 overflow-hidden">
                                <img src="{{ $event->getBannerUrl('thumb') }}" alt="" class="h-full w-full object-cover">
                            </div>
                            <div class="grow min-w-0">
                                <p class="text-sm font-bold text-[var(--ev-ink)] truncate">{{ $event->title }}</p>
                                <p class="text-xs text-[var(--ev-ink-faint)]">{{ $event->created_at->diffForHumans() }} • {{ $event->venue->name }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-amber-400/10 px-2 py-0.5 text-xs font-medium text-[var(--ev-warning)] ring-1 ring-inset ring-amber-400/20 uppercase tracking-widest">
                                Pending
                            </span>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="mt-4 text-sm text-[var(--ev-ink-faint)] font-medium">No pending submissions.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Notifications -->
            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm overflow-hidden shadow-2xl">
                <div class="p-8 border-b border-[var(--ev-border)]">
                    <h3 class="text-xl font-bold text-[var(--ev-ink)] font-display">Recent Notifications</h3>
                </div>
                <div class="divide-y divide-[var(--ev-border)]">
                    @forelse($recentNotifications as $notification)
                        <div class="p-6 flex items-start gap-4 hover:bg-white/[0.02] transition-colors">
                            <div class="h-10 w-10 rounded-full bg-[var(--ev-accent-soft)] flex items-center justify-center shrink-0 border border-[var(--ev-accent)]">
                                <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="grow">
                                <p class="text-sm font-medium text-[var(--ev-ink)] leading-snug">{{ $notification->data['message'] ?? 'New update available.' }}</p>
                                <p class="text-xs text-[var(--ev-ink-faint)] mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-sm text-[var(--ev-ink-faint)] font-medium italic">You're all caught up!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Registrations -->
            <div class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm overflow-hidden shadow-2xl lg:col-span-2">
                <div class="p-8 border-b border-[var(--ev-border)]">
                    <h3 class="text-xl font-bold text-[var(--ev-ink)] font-display">Upcoming Events You're Attending</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-widest border-b border-[var(--ev-border)]">
                                <th class="px-8 py-4">Event</th>
                                <th class="px-8 py-4">Category</th>
                                <th class="px-8 py-4">Venue</th>
                                <th class="px-8 py-4">Date & Time</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--ev-border)]">
                            @forelse($upcomingRegistrations as $registration)
                                <tr class="hover:bg-white/[0.01] transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded bg-[var(--ev-surface-subtle)] overflow-hidden">
                                                <img src="{{ $registration->event->getBannerUrl('thumb') }}" alt="" class="h-full w-full object-cover">
                                            </div>
                                            <span class="text-sm font-bold text-[var(--ev-ink)]">{{ $registration->event->title }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->category->name }}</td>
                                    <td class="px-8 py-5 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->venue->name }}</td>
                                    <td class="px-8 py-5 text-sm text-[var(--ev-ink-muted)]">{{ $registration->event->start_date->format('M d, Y • H:i') }}</td>
                                    <td class="px-8 py-5 text-right">
                                        <a href="{{ route('events.show', $registration->event->slug) }}" class="text-xs font-bold bg-[var(--ev-surface-subtle)] px-3 py-1.5 rounded-lg text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)] transition-colors">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center text-sm text-[var(--ev-ink-faint)] font-medium">
                                        You haven't registered for any upcoming events yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
