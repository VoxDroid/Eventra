<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" wire:poll.30s="refreshNotifications">
    <button type="button"
        :aria-expanded="open"
        aria-haspopup="true"
        aria-controls="notification-dropdown"
        @click="open = !open; if(open) $wire.refreshNotifications()"
        class="relative inline-flex items-center justify-center p-2 border border-[var(--ev-border-control)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] transition-colors cursor-pointer">
        <span class="sr-only">View notifications</span>
        <x-blender-icon name="bell" class="h-5 w-5" :eager="true" />
        @if ($unreadCount > 0)
            <span class="absolute -top-1.5 -right-1.5 inline-flex h-5 min-w-[20px] px-1 bg-[var(--ev-accent-btn)] text-white text-[11px] font-bold items-center justify-center border border-[var(--ev-surface)]">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div id="notification-dropdown"
        x-show="open"
        @click.away="open = false"
        class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-sm bg-[var(--ev-surface)] border border-[var(--ev-border-strong)] overflow-hidden"
        x-cloak>

        <div class="px-4 py-3 border-b border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] flex items-center justify-between">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink)]">Notifications</h2>
            @if ($unreadCount > 0)
                <button type="button" wire:click="markAllAsRead" class="text-[11px] font-bold text-[var(--ev-accent)] hover:underline uppercase tracking-wider cursor-pointer">Mark All Read</button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse ($notifications as $notification)
                <button type="button"
                    wire:click="markAsRead('{{ $notification->id }}')"
                    class="w-full text-left group relative px-4 py-3.5 hover:bg-[var(--ev-surface-subtle)] transition-colors @if(!$notification->read_at) bg-[var(--ev-accent-soft)] @endif border-b border-[var(--ev-border)] last:border-0 cursor-pointer">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 mt-0.5">
                            @php
                                $icon = match($notification->data['type'] ?? 'info') {
                                    'success' => '<svg class="h-5 w-5 text-[var(--ev-success)]" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                                    'warning' => '<svg class="h-5 w-5 text-[var(--ev-warning)]" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.34c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>',
                                    'danger'  => '<svg class="h-5 w-5 text-[var(--ev-danger)]" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
                                    default   => '<svg class="h-5 w-5 text-[var(--ev-accent)]" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12v-.008z" /></svg>',
                                };
                            @endphp
                            {!! $icon !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-[var(--ev-ink)] leading-tight">
                                {{ $notification->data['title'] ?? 'New Notification' }}
                            </p>
                            <p class="text-xs text-[var(--ev-ink-muted)] mt-1 line-clamp-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            <span class="text-[11px] text-[var(--ev-ink-faint)] mt-1.5 block font-medium">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                        @if(!$notification->read_at)
                            <span class="mt-1 h-2 w-2 rounded-full bg-[var(--ev-accent-btn)] shrink-0" aria-hidden="true"></span>
                        @endif
                    </div>
                </button>
            @empty
                <div class="px-4 py-10 text-center">
                    <x-blender-icon name="bell" class="w-12 h-12 mx-auto mb-3" />
                    <p class="text-sm font-semibold text-[var(--ev-ink)]">All caught up</p>
                    <p class="text-xs text-[var(--ev-ink-muted)] mt-1">No unread notifications right now.</p>
                </div>
            @endforelse
        </div>

        <div class="px-4 py-3 border-t border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-center">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-[var(--ev-ink)] hover:text-[var(--ev-accent)] transition-colors uppercase tracking-wider">Go to Dashboard</a>
        </div>
    </div>
</div>
