<div class="space-y-4">
    @if(session()->has('registration-status'))
        <div class="p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-bold text-center">
            {{ session('registration-status') }}
        </div>
    @endif

    @if ($isRegistered)
        @if ($status === 'registered')
            <div class="p-4 rounded-2xl bg-green-500/10 border border-green-500/20 text-green-400 text-sm font-black text-center flex items-center justify-center gap-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                REGISTERED
            </div>
            <button wire:click="cancel" wire:confirm="Are you sure you want to cancel your registration?" class="w-full mt-2 text-[10px] font-black text-red-500 hover:text-red-400 transition-all uppercase tracking-widest">
                Cancel Registration
            </button>
        @else
            <div class="p-4 rounded-2xl bg-slate-800 border border-slate-700 text-slate-400 text-sm font-black text-center uppercase tracking-widest">
                Status: {{ $status }}
            </div>
        @endif
    @else
        @if ($event->capacity > 0 && $event->attendees()->count() >= $event->capacity)
            <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-black text-center uppercase tracking-widest">
                EVENT FULL
            </div>
        @else
            <button wire:click="register" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold py-4 px-8 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-1 active:translate-y-0 active:shadow-none uppercase tracking-[0.2em] text-sm group">
                Reserve My Spot
                <svg class="h-5 w-5 ml-2 inline-block transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </button>
            <p class="text-[10px] text-center text-slate-500 uppercase font-bold tracking-widest mt-4">
                {{ $event->capacity > 0 ? ($event->capacity - $event->attendees()->count()) . " spots available" : "Free registration" }}
            </p>
        @endif
    @endif
</div>
