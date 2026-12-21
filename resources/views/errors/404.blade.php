<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[7rem] sm:text-[12rem] lg:text-[16rem] font-black text-[var(--ev-danger)]/[0.03] select-none leading-none tracking-tighter">404</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-rose-500/10 rounded-[2px] flex items-center justify-center border border-rose-500/20 shadow-none">
                    <svg class="w-12 h-12 text-[var(--ev-danger)] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[var(--ev-ink)] mb-6 tracking-tight font-display">Page Not Found</h1>
            <p class="text-[var(--ev-ink-muted)] max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                The page you're looking for was moved, renamed, or perhaps it never existed at all in this dimension.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="/" class="btn-press group relative px-10 py-4 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] rounded-sm font-bold transition-all  flex items-center gap-2">
                    Return to Home
                </a>
                <button onclick="window.history.back()" class="btn-press px-10 py-4 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)] transition-all">
                    Previous Page
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
