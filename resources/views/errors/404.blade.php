<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[60vh] text-center px-4">
        <div class="relative mb-8">
            <span class="text-[12rem] font-black text-white/5 select-none leading-none">404</span>
            <div class="absolute inset-0 flex items-center justify-center translate-y-8">
                <div class="w-20 h-20 bg-rose-500/20 rounded-full flex items-center justify-center animate-pulse">
                    <svg class="w-10 h-10 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>
        <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">The event was not found</h1>
        <p class="text-slate-400 max-w-md mx-auto mb-10 text-lg">
            The page you're looking for was moved, renamed, or perhaps it never existed at all in this dimension.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="/" class="btn-press bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-4 rounded-2xl font-bold shadow-glow transition-all">
                Return to Home
            </a>
            <button onclick="window.history.back()" class="px-8 py-4 rounded-2xl font-bold text-slate-300 border border-white/5 hover:bg-white/5 transition-all">
                Previous Page
            </button>
        </div>
    </div>
</x-app-layout>
