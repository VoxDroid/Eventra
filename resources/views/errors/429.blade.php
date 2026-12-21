<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-amber-500/[0.03] select-none leading-none tracking-tighter">429</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-amber-500/10 rounded-full flex items-center justify-center border border-amber-500/20 shadow-none -12px_rgba(245,158,11,0.3)]">
                    <svg class="w-12 h-12 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">Too Many Requests</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                You're moving a bit too fast for the system. Please take a short break and try again in a few minutes.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <button onclick="window.location.reload()" class="btn-press group relative px-10 py-4 bg-[var(--ev-accent)] text-white hover:bg-[var(--ev-accent-hover)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    Try Again
                </button>
                <a href="/" class="btn-press px-10 py-4 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-all">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
