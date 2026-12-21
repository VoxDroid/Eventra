<div class="space-y-6">
    @if(session()->has('registration-status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             dusk="registration-status"
             class="p-4 rounded-sm bg-[var(--ev-accent-soft)] border border-[var(--ev-accent)] text-[var(--ev-accent)] text-xs font-bold text-center shadow-lg ">
            {{ session('registration-status') }}
        </div>
    @endif

    @if ($isRegistered)
        <div class="space-y-4">
            <div class="p-6 rounded-sm bg-emerald-500/10 border border-emerald-500/20 shadow-xl shadow-emerald-500/5" dusk="registration-confirmed">
                <div class="flex items-center justify-center gap-3 text-[var(--ev-success)]">
                    <div class="p-2 rounded-full bg-emerald-500/20">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="text-lg font-black uppercase tracking-[0.2em]">Registration Confirmed</span>
                </div>
                <p class="text-[10px] text-center text-emerald-500/60 uppercase font-bold tracking-widest mt-4">See you at the event!</p>
            </div>

            <button wire:click="cancel" wire:confirm="Are you sure you want to cancel your registration? This action cannot be undone."
                dusk="cancel-button"
                class="w-full group flex items-center justify-center gap-2 py-3 text-[10px] font-black text-[var(--ev-ink-faint)] hover:text-[var(--ev-danger)] transition-all uppercase tracking-[0.3em]">
                <svg class="w-4 h-4 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
                Cancel Registration
            </button>
        </div>
    @else
        <div class="space-y-4">
            @if ($event->capacity > 0 && $event->attendees()->count() >= $event->capacity)
                <div class="p-8 rounded-sm bg-rose-500/10 border border-rose-500/20 text-center space-y-2">
                    <div class="text-[var(--ev-danger)] font-black uppercase tracking-[0.3em] text-lg">Event Fully Booked</div>
                    <p class="text-xs text-[var(--ev-danger)]/60 italic font-medium tracking-tight">Join the waitlist or check back later for cancellations.</p>
                </div>
            @else
                <button wire:click="register" dusk="register-button"
                    class="relative w-full group overflow-hidden bg-[var(--ev-accent)] text-white hover:bg-[var(--ev-accent-hover)] font-black py-5 px-8 rounded-sm shadow-[0_20px_40px_rgba(79,70,229,0.3)] hover:shadow-[0_25px_50px_rgba(79,70,229,0.5)] transition-all hover:-translate-y-1 active:scale-[0.98] uppercase tracking-[0.3em] text-sm">
                    <div class="relative z-10 flex items-center justify-center gap-3">
                        Register for Event
                        <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </div>
                </button>

                <div class="flex items-center justify-between px-4 py-2 bg-[var(--ev-surface-subtle)] rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[10px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">Available Spots</span>
                    <span class="text-xs font-black {{ $event->capacity > 0 ? 'text-[var(--ev-accent)]' : 'text-[var(--ev-success)]' }} tracking-tighter">
                        {{ $event->capacity > 0 ? ($event->capacity - $event->attendees()->count()) . " Left" : "Open Entry" }}
                    </span>
                </div>
            @endif
        </div>
    @endif
</div>
