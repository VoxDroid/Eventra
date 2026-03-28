<div class="relative" x-data="{ open: false }" wire:poll.30s="refreshNotifications">
    <button @click="open = !open; if(open) $wire.refreshNotifications()" 
        class="relative p-2 rounded-full text-slate-400 hover:text-white hover:bg-slate-800 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <span class="sr-only">View notifications</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7c0-2.485-2.099-4.5-4.688-4.5-(axllent/mailpit/releases)1.218 0-2.383.479-3.2 1.34s-1.312 1.956-1.312 3.16v.7c0 1.591-.424 3.126-1.233 4.46a23.848 23.848 0 005.454 1.31M8.967 17.082a23.84 23.84 0 006.066 0M8.967 17.082c.053.604.317 1.134.75 1.432M15.033 17.082c-.053.604-.317 1.134-.75 1.432" />
        </svg>
        @if ($unreadCount > 0)
            <span class="absolute top-1.5 right-1.5 flex h-4 w-4 transform translate-x-1/2 -translate-y-1/2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-indigo-600 text-[10px] font-bold text-white items-center justify-center border-2 border-slate-950">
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
        class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-xl bg-slate-900 border border-white/10 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden" 
        style="display: none;">
        
        <div class="px-4 py-3 border-b border-white/5 bg-slate-800/50 flex items-center justify-between">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Notifications</h3>
            @if ($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-[10px] font-medium text-indigo-400 hover:text-indigo-300 transition-colors uppercase tracking-widest">Mark All Read</button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto custom-scrollbar">
            @forelse ($notifications as $notification)
                <div class="group relative px-4 py-4 hover:bg-white/5 transition-all @if(!$notification->read_at) bg-indigo-500/5 @endif border-b border-white/5 last:border-0"
                     wire:click="markAsRead('{{ $notification->id }}')">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-1">
                            @php
                                $icon = match($notification->data['type'] ?? 'info') {
                                    'success' => '<svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                                    'warning' => '<svg class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.34c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>',
                                    'danger'  => '<svg class="h-5 w-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
                                    default   => '<svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12v-.008z" /></svg>',
                                };
                            @endphp
                            {!! $icon !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white leading-tight">
                                {{ $notification->data['title'] ?? 'New Notification' }}
                            </p>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            <span class="text-[10px] text-slate-500 mt-2 block font-medium">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                        @if(!$notification->read_at)
                            <div class="absolute top-4 right-4 h-2 w-2 rounded-full bg-indigo-500 ring-4 ring-indigo-500/10 shadow-[0_0_10px_rgba(99,102,241,0.5)]"></div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-12 text-center">
                    <div class="inline-flex items-center justify-center p-3 mb-4 rounded-full bg-slate-800 text-slate-500 border border-white/5">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7c0-2.485-2.099-4.5-4.688-4.5-2.588 0-4.688 2.015-4.688 4.5v.7c0 1.591-.424 3.126-1.233 4.46a23.848 23.848 0 005.454 1.31M8.967 17.082a23.84 23.84 0 006.066 0M8.967 17.082c.053.604.317 1.134.75 1.432M15.033 17.082c-.053.604-.317 1.134-.75 1.432" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-400">All caught up!</p>
                    <p class="text-xs text-slate-500 mt-1">No unread notifications for now.</p>
                </div>
            @endforelse
        </div>

        <div class="px-4 py-3 border-t border-white/5 bg-slate-800/30 text-center">
            <a href="#" class="text-xs font-semibold text-white hover:text-indigo-400 transition-colors uppercase tracking-widest">View All Activity</a>
        </div>
    </div>
</div>
