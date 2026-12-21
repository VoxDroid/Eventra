<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-[var(--ev-accent)]/[0.03] select-none leading-none tracking-tighter">419</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-[var(--ev-accent-soft)] rounded-[2px] flex items-center justify-center border border-[var(--ev-accent)] shadow-none">
                    <svg class="w-12 h-12 text-[var(--ev-accent)] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">Page Expired</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                The page has expired due to inactivity. This usually happens if the form was left open for too long. Please refresh and try again.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <button onclick="window.location.reload()" class="btn-press group relative px-10 py-4 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    <svg class="w-5 h-5 transition-transform group-hover:rotate-180 duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    Refresh Page
                </button>
                <a href="/" class="btn-press px-10 py-4 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-all">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
