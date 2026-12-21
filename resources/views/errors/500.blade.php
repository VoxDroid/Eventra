<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-rose-600/[0.03] select-none leading-none tracking-tighter">500</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-rose-500/10 rounded-[2px] flex items-center justify-center border border-rose-500/20 shadow-none">
                    <svg class="w-12 h-12 text-[var(--ev-danger)] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">System Error</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                Something went wrong on our end. Our technical team has been notified and we're working on a fix. Please try again later.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="/" class="btn-press group relative px-10 py-4 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    Back to Home
                </a>
                <a href="mailto:contact@example.org" class="btn-press px-10 py-4 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-all">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
