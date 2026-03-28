<x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 overflow-hidden">
        <div class="relative mb-12 animate-error-fade">
            <span class="text-[12rem] sm:text-[16rem] font-black text-indigo-500/[0.03] select-none leading-none tracking-tighter">419</span>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 bg-indigo-500/10 rounded-full flex items-center justify-center border border-indigo-500/20 shadow-[0_0_50px_-12px_rgba(79,70,229,0.3)]">
                    <svg class="w-12 h-12 text-indigo-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="animate-error-slide">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 tracking-tight font-display">Page Expired</h1>
            <p class="text-slate-400 max-w-lg mx-auto mb-12 text-lg leading-relaxed">
                The page has expired due to inactivity. This usually happens if the form was left open for too long. Please refresh and try again.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <button onclick="window.location.reload()" class="btn-press group relative px-10 py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold transition-all shadow-glow flex items-center gap-2">
                    <svg class="w-5 h-5 transition-transform group-hover:rotate-180 duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    Refresh Page
                </button>
                <a href="/" class="btn-press px-10 py-4 rounded-2xl font-bold text-slate-400 border border-white/10 hover:bg-white/5 hover:text-white transition-all">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
