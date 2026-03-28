<div class="relative ml-3" x-data="{ open: false }">
    <div>
        <button @click="open = !open" type="button" class="relative rounded-full bg-slate-900 p-1 text-slate-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-800">
            <span class="sr-only">View notifications</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.449 23.449 0 005.517-2.346m-6.579-2.941a22.312 22.312 0 011.233-12.791M6.763 6.63a11.033 11.033 0 002.324 4.143m1.858 1.83a5.05 5.05 0 01-1.683 1.202" />
            </svg>
            @if($unreadCount > 0)
                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-slate-900"></span>
            @endif
        </button>
    </div>

    <div x-show="open" 
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-80 origin-top-right rounded-md bg-slate-900 py-1 shadow-lg ring-1 ring-white/10 focus:outline-none" 
        role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
        
        <div class="px-4 py-2 border-b border-white/5 flex justify-between items-center">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Notifications</span>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-indigo-400 hover:text-indigo-300">Mark all as read</button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notification)
                <div class="px-4 py-3 hover:bg-slate-800 transition-colors cursor-pointer border-l-2 {{ $notification->read_at === null ? 'border-indigo-500 bg-indigo-500/5' : 'border-transparent' }}"
                    wire:click="markAsRead('{{ $notification->id }}')">
                    <div class="flex items-start gap-3">
                        <div class="mt-1 flex-shrink-0 w-2 h-2 rounded-full {{ ($notification->data['type'] ?? '') === 'success' ? 'bg-indigo-500' : (($notification->data['type'] ?? '') === 'danger' ? 'bg-red-500' : 'bg-slate-500') }}"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-white">{{ $notification->data['title'] ?? 'Notification' }}</p>
                            <p class="text-xs text-slate-400 mt-0.5 line-clamp-2">{{ $notification->data['message'] ?? '' }}</p>
                            <p class="text-[10px] text-slate-500 mt-1 uppercase">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <p class="text-sm text-slate-500 italic">No notifications yet.</p>
                </div>
            @endforelse
        </div>

        <div class="px-4 py-2 border-t border-white/5 text-center">
            <a href="#" class="text-xs text-slate-400 hover:text-white">View all notifications</a>
        </div>
    </div>
</div>
