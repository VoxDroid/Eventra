<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-[var(--ev-danger)]/[0.03] select-none leading-none tracking-tighter">403</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-rose-500/10 rounded-[2px] flex items-center justify-center border border-rose-500/20 shadow-none">
                    <svg class="w-12 h-12 text-[var(--ev-danger)] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">Access Forbidden</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                You do not have the required permissions to view this content. If you believe this is an error, please contact your administrator.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="/" class="btn-press group relative px-10 py-4 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Return to Home
                </a>
                <button onclick="window.history.back()" class="btn-press px-10 py-4 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-all">
                    Go Back
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
