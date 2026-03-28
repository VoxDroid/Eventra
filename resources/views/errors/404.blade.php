<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[12rem] sm:text-[16rem] font-black text-rose-500/[0.03] select-none leading-none tracking-tighter">404</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-rose-500/10 rounded-full flex items-center justify-center border border-rose-500/20 shadow-[0_0_50px_-12px_rgba(244,63,94,0.3)]">
                    <svg class="w-12 h-12 text-rose-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 tracking-tight font-display">Page Not Found</h1>
            <p class="text-slate-400 max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                The page you're looking for was moved, renamed, or perhaps it never existed at all in this dimension.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="/" class="btn-press group relative px-10 py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold transition-all shadow-glow flex items-center gap-2">
                    Return to Home
                </a>
                <button onclick="window.history.back()" class="btn-press px-10 py-4 rounded-2xl font-bold text-slate-400 border border-white/10 hover:bg-white/5 hover:text-white transition-all">
                    Previous Page
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
