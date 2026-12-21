<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-amber-500/[0.03] select-none leading-none tracking-tighter">503</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-amber-500/10 rounded-full flex items-center justify-center border border-amber-500/20 shadow-none -12px_rgba(245,158,11,0.3)]">
                    <svg class="w-12 h-12 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">Under Maintenance</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                We're currently performing some server maintenance to improve your experience. We'll be back online very shortly. Thanks for your patience.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <button onclick="window.location.reload()" class="btn-press group relative px-10 py-4 bg-amber-600 hover:bg-amber-500 text-[var(--ev-ink)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    Check Status
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
