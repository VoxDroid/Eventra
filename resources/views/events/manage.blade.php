<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('events.index') }}" class="text-[10px] font-black text-slate-500 hover:text-indigo-400 uppercase tracking-widest transition-colors">Events</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="h-3 w-3 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('events.show', $event->slug) }}" class="text-[10px] font-black text-slate-500 hover:text-indigo-400 uppercase tracking-widest transition-colors">Details</a>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-extrabold text-white tracking-tight flex items-center gap-3">
                    Manage Event: {{ $event->title }}
                    @php
                        $statusClasses = [
                            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                            'approved' => 'bg-green-500/10 text-green-400 border-green-500/20',
                            'denied' => 'bg-red-500/10 text-red-400 border-red-500/20',
                            'cancelled' => 'bg-slate-800 text-slate-400 border-slate-700',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-lg border text-[10px] uppercase font-black tracking-widest leading-none {{ $statusClasses[$event->status] ?? '' }}">
                        {{ $event->status }}
                    </span>
                </h1>
            </div>
            
            <div class="flex items-center gap-3">
                 <a href="{{ route('events.show', $event->slug) }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white transition-all text-xs font-bold uppercase tracking-widest active:scale-95">
                    Public View
                 </a>
                 <button class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 transition-all text-xs font-bold uppercase tracking-widest shadow-lg shadow-indigo-500/20 active:scale-95">
                    Edit Event
                 </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-12">
        {{-- Stats Overview --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1 block">Total Attendees</span>
                <span class="text-3xl font-bold text-white">{{ $event->attendees()->count() }}</span>
                <div class="mt-2 text-xs font-medium text-slate-400">
                    @if($event->capacity > 0)
                        {{ round(($event->attendees()->count() / $event->capacity) * 100) }}% target capacity
                    @else
                        Unlimited capacity
                    @endif
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1 block">Status</span>
                <span class="text-3xl font-bold text-white uppercase">{{ $event->status }}</span>
                <div class="mt-2 text-xs font-medium text-slate-400">
                    Awaiting check-ins
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1 block">Interactions</span>
                <span class="text-3xl font-bold text-white">{{ $event->reactions()->count() }}</span>
                <div class="mt-2 text-xs font-medium text-slate-400">
                    Reactions received
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <span class="text-[10px) font-black text-slate-500 uppercase tracking-widest mb-1 block">Days Remaining</span>
                @php
                    $diff = now()->diffInDays($event->start_date, false);
                @endphp
                <span class="text-3xl font-bold text-white">{{ $diff > 0 ? $diff : 0 }}</span>
                <div class="mt-2 text-xs font-medium text-slate-400">
                    Until start date
                </div>
            </div>
        </div>

        {{-- Attendee List --}}
        <div class="space-y-6">
            <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Attendee Management
            </h2>
            <livewire:event-attendee-list :event="$event" />
        </div>
    </div>
</x-app-layout>
