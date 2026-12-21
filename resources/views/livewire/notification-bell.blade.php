<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" wire:poll.30s="refreshNotifications">
    <button type="button" :aria-expanded="open" aria-haspopup="true" @click="open = !open; if(open) $wire.refreshNotifications()"
        class="relative p-2 rounded-full text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] hover:bg-[var(--ev-surface-subtle)] transition-all focus:outline-none focus:ring-2 focus:ring-[var(--ev-accent)]">
        <span class="sr-only">View notifications</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7c0-2.485-2.099-4.5-4.688-4.5-2.588 0-4.688 2.015-4.688 4.5v.7c0 1.591-.424 3.126-1.233 4.46a23.848 23.848 0 005.454 1.31M8.967 17.082a23.84 23.84 0 006.066 0M8.967 17.082c.053.604.317 1.134.75 1.432M15.033 17.082c-.053.604-.317 1.134-.75 1.432" />
        </svg>
        @if ($unreadCount > 0)
            <span class="absolute top-1.5 right-1.5 flex h-4 w-4 transform translate-x-1/2 -translate-y-1/2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--ev-accent)] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-[var(--ev-accent)] text-white text-[10px] font-bold items-center justify-center border-2 border-[var(--ev-surface)]">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            </span>
        @endif
    </button>

    <div x-show="open"
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-sm bg-[var(--ev-surface)] border border-[var(--ev-border)] shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden"
        x-cloak>

        <div class="px-4 py-3 border-b border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] flex items-center justify-between">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--ev-ink-muted)]">Notifications</h3>
            @if ($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-[10px] font-medium text-[var(--ev-accent)] hover:text-[var(--ev-accent)] transition-colors uppercase tracking-widest">Mark All Read</button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto custom-scrollbar">
            @forelse ($notifications as $notification)
                <div class="group relative px-4 py-4 hover:bg-[var(--ev-surface-subtle)] transition-all @if(!$notification->read_at) bg-[var(--ev-accent-soft)] @endif border-b border-[var(--ev-border)] last:border-0"
                     wire:click="markAsRead('{{ $notification->id }}')">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 mt-1">
                            @php
                                $icon = match($notification->data['type'] ?? 'info') {
                                    'success' => '<svg class="h-5 w-5 text-[var(--ev-success)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                                    'warning' => '<svg class="h-5 w-5 text-[var(--ev-warning)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.34c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>',
                                    'danger'  => '<svg class="h-5 w-5 text-[var(--ev-danger)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
                                    default   => '<svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12v-.008z" /></svg>',
                                };
                            @endphp
                            {!! $icon !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-[var(--ev-ink)] leading-tight">
                                {{ $notification->data['title'] ?? 'New Notification' }}
                            </p>
                            <p class="text-xs text-[var(--ev-ink-muted)] mt-1 line-clamp-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            <span class="text-[10px] text-[var(--ev-ink-faint)] mt-2 block font-medium">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                        @if(!$notification->read_at)
                            <div class="absolute top-4 right-4 h-2 w-2 rounded-full bg-[var(--ev-accent)] ring-4 ring-transparent "></div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-12 text-center">
                    <div class="inline-flex items-center justify-center p-3 mb-4 rounded-full bg-[var(--ev-surface-subtle)] text-[var(--ev-ink-faint)] border border-[var(--ev-border)]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7c0-2.485-2.099-4.5-4.688-4.5-2.588 0-4.688 2.015-4.688 4.5v.7c0 1.591-.424 3.126-1.233 4.46a23.848 23.848 0 005.454 1.31M8.967 17.082a23.84 23.84 0 006.066 0M8.967 17.082c.053.604.317 1.134.75 1.432M15.033 17.082c-.053.604-.317 1.134-.75 1.432" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-[var(--ev-ink-muted)]">All caught up!</p>
                    <p class="text-xs text-[var(--ev-ink-faint)] mt-1">No unread notifications for now.</p>
                </div>
            @endforelse
        </div>

        <div class="px-4 py-3 border-t border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-center">
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-[var(--ev-ink)] hover:text-[var(--ev-accent)] transition-colors uppercase tracking-widest">Go to Dashboard</a>
        </div>
    </div>
</div>
