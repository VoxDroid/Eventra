<x-app-layout>
    <div x-data="{ editOpen: false }">
        <x-slot name="header">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-2">
                            <li>
                                <a href="{{ route('events.index') }}" class="text-[11px] font-black text-[var(--ev-ink-faint)] hover:text-[var(--ev-accent)] uppercase tracking-widest transition-colors">Events</a>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="h-3 w-3 text-[var(--ev-ink-faint)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                                </svg>
                                <a href="{{ route('events.show', $event->slug) }}" class="text-[11px] font-black text-[var(--ev-ink-faint)] hover:text-[var(--ev-accent)] uppercase tracking-widest transition-colors">Details</a>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-extrabold text-[var(--ev-ink)] tracking-tight flex flex-wrap items-center gap-3">
                        Manage Event: {{ $event->title }}
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-500/10 text-[var(--ev-warning)] dark:text-amber-400 border-amber-500/30',
                                'approved' => 'bg-green-500/10 text-green-700 dark:text-green-400 border-green-500/30',
                                'denied' => 'bg-red-500/10 text-red-700 dark:text-red-400 border-red-500/30',
                                'cancelled' => 'bg-[var(--ev-surface-subtle)] text-[var(--ev-ink-muted)] border-[var(--ev-border)]',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-sm border text-[11px] uppercase font-black tracking-widest leading-none {{ $statusClasses[$event->status] ?? '' }}">
                            {{ $event->status }}
                        </span>
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('events.show', $event->slug) }}" class="px-4 py-2.5 rounded-sm border border-[var(--ev-border)] text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-colors text-xs font-bold uppercase tracking-widest">
                        Public View
                    </a>
                    <a href="{{ route('events.ics', $event->slug) }}" class="px-4 py-2.5 rounded-sm border border-[var(--ev-border)] text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-colors text-xs font-bold uppercase tracking-widest">
                        Download .ICS
                    </a>
                    <a href="{{ route('events.attendees.export', $event->slug) }}" class="px-4 py-2.5 rounded-sm border border-[var(--ev-border)] text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-colors text-xs font-bold uppercase tracking-widest">
                        Export CSV
                    </a>
                    <button type="button" @click="editOpen = true" class="px-4 py-2.5 rounded-sm bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] transition-colors text-xs font-bold uppercase tracking-widest cursor-pointer">
                        Edit Event
                    </button>
                    <form method="POST" action="{{ route('events.destroy', $event->slug) }}" onsubmit="return confirm('Delete this event permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2.5 rounded-sm border border-red-500/40 text-red-700 dark:text-red-400 hover:bg-red-500/10 transition-colors text-xs font-bold uppercase tracking-widest cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </x-slot>

        <div class="space-y-12">
            @if (session('status'))
                <div class="rounded-sm border border-[var(--ev-border-strong)] bg-[var(--ev-surface)] px-4 py-3 text-xs font-semibold text-[var(--ev-ink)]" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Stats Overview --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-[var(--ev-surface)] p-6 rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest mb-1 block">Total Attendees</span>
                    <span class="text-3xl font-bold text-[var(--ev-ink)]">{{ $event->attendees()->count() }}</span>
                    <div class="mt-2 text-xs font-medium text-[var(--ev-ink-muted)]">
                        @if(($event->capacity ?? 0) > 0)
                            {{ round(($event->attendees()->count() / $event->capacity) * 100) }}% target capacity
                        @else
                            Unlimited capacity
                        @endif
                    </div>
                </div>

                <div class="bg-[var(--ev-surface)] p-6 rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest mb-1 block">Status</span>
                    <span class="text-3xl font-bold text-[var(--ev-ink)] uppercase">{{ $event->status }}</span>
                    <div class="mt-2 text-xs font-medium text-[var(--ev-ink-muted)]">
                        Awaiting check-ins
                    </div>
                </div>

                <div class="bg-[var(--ev-surface)] p-6 rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest mb-1 block">Interactions</span>
                    <span class="text-3xl font-bold text-[var(--ev-ink)]">{{ $event->reactions()->count() }}</span>
                    <div class="mt-2 text-xs font-medium text-[var(--ev-ink-muted)]">
                        Reactions received
                    </div>
                </div>

                <div class="bg-[var(--ev-surface)] p-6 rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest mb-1 block">Days Remaining</span>
                    @php
                        $diff = $event->start_date ? (int) now()->diffInDays($event->start_date, false) : 0;
                    @endphp
                    <span class="text-3xl font-bold text-[var(--ev-ink)]">{{ $diff > 0 ? $diff : 0 }}</span>
                    <div class="mt-2 text-xs font-medium text-[var(--ev-ink-muted)]">
                        Until start date
                    </div>
                </div>
            </div>

            {{-- Attendee List --}}
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-[var(--ev-ink)] flex items-center gap-3">
                    <svg class="h-6 w-6 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Attendee Management
                </h2>
                <livewire:event-attendee-list :event="$event" />
            </div>
        </div>

        {{-- Edit Event Drawer --}}
        <div x-show="editOpen" x-cloak class="fixed inset-0 z-[100] flex justify-end bg-black/60" role="dialog" aria-modal="true" aria-labelledby="edit-event-title" @keydown.escape.window="editOpen = false">
            <div @click.away="editOpen = false" class="w-full max-w-lg bg-[var(--ev-surface)] border-l border-[var(--ev-border-strong)] h-full overflow-y-auto p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-[var(--ev-border)] pb-4">
                    <h2 id="edit-event-title" class="text-xl font-bold text-[var(--ev-ink)]">Edit Event</h2>
                    <button type="button" @click="editOpen = false" aria-label="Close edit drawer" class="p-1 text-[var(--ev-ink-faint)] hover:text-[var(--ev-ink)] cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('events.update', $event->slug) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="edit-title" class="block text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-1.5">Title</label>
                        <input id="edit-title" name="title" type="text" value="{{ old('title', $event->title) }}" required
                               class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border-control)] rounded-sm px-3 py-2 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                    </div>

                    <div>
                        <label for="edit-description" class="block text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-1.5">Description</label>
                        <textarea id="edit-description" name="content" rows="5"
                                  class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border-control)] rounded-sm px-3 py-2 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">{{ old('content', $event->content) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-start" class="block text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-1.5">Start Date & Time</label>
                            <input id="edit-start" name="start_date" type="datetime-local" value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}" required
                                   class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border-control)] rounded-sm px-3 py-2 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                        </div>
                        <div>
                            <label for="edit-end" class="block text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-1.5">End Date & Time</label>
                            <input id="edit-end" name="end_date" type="datetime-local" value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}"
                                   class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border-control)] rounded-sm px-3 py-2 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                        </div>
                    </div>

                    <div>
                        <label for="edit-capacity" class="block text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] mb-1.5">Capacity (0 = Unlimited)</label>
                        <input id="edit-capacity" name="capacity" type="number" min="0" value="{{ old('capacity', $event->capacity ?? 0) }}"
                               class="w-full bg-[var(--ev-bg)] border border-[var(--ev-border-control)] rounded-sm px-3 py-2 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[var(--ev-border)]">
                        <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-sm border border-[var(--ev-border)] text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-sm bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] text-xs font-bold uppercase tracking-wider cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
