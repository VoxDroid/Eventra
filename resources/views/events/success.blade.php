<x-app-layout>
    <div class="max-w-md mx-auto py-20 px-4 text-center">
        <div class="relative inline-block mb-8">
            <div class="w-24 h-24 rounded-full bg-green-500/20 flex items-center justify-center border-4 border-green-500 scale-in-center">
                <svg class="w-12 h-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor font-extrabold">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-green-500 animate-ping opacity-75"></div>
        </div>

        <h1 class="text-4xl font-black text-white mb-4 tracking-tighter uppercase italic">Submission Received!</h1>
        <p class="text-slate-400 mb-10 leading-relaxed font-medium">
            Great news! Your event has been successfully submitted and is now awaiting administrator approval. You'll receive a notification once it's live.
        </p>

        <div class="space-y-4">
            <a href="{{ route('events.index') }}" class="block w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-1 active:translate-y-0 uppercase tracking-widest text-sm">
                Return to Events
            </a>
            <a href="/" class="block w-full text-slate-500 hover:text-white transition-colors text-xs font-black uppercase tracking-widest">
                Go to Homepage
            </a>
        </div>
    </div>
</x-app-layout>
