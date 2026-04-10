<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-white font-display">
                    Event Organizations
                </h2>
                <p class="text-slate-400 mt-2">Connecting communities with the world's leading event creators.</p>
            </div>
            @auth
                <a href="{{ route('organizations.request') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    Request Organization
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:bg-white/5 transition-colors">
                    Sign in to request an organization
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        @if(session('status'))
            <div class="mb-8 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid w-full grid-cols-[repeat(auto-fit,minmax(280px,360px))] justify-center gap-8">
            @forelse($organizations as $org)
                <div class="group bg-slate-900/50 backdrop-blur-md border border-white/5 rounded-3xl overflow-hidden hover:border-indigo-500/50 transition-all duration-500 shadow-xl">
                    <div class="aspect-[16/9] bg-slate-800 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent z-10"></div>
                        <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="{{ $org->name }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span class="px-3 py-1 bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-lg shadow-glow">
                                {{ $org->status }}
                            </span>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-indigo-400 transition-colors">{{ $org->name }}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6 line-clamp-2">
                            {{ $org->description ?? 'A world-class organization dedicated to bringing people together through unforgettable experiences.' }}
                        </p>
                        <div class="flex items-center justify-between mt-auto pt-6 border-t border-white/5">
                            <div class="flex items-center gap-2 text-slate-500 text-xs text-xs font-bold uppercase tracking-widest">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                                <span>{{ $org->website ?? 'voxdroid.vercel.app' }}</span>
                            </div>
                            <a href="{{ route('organizations.show', $org->slug) }}" class="text-indigo-400 font-bold text-xs uppercase tracking-widest hover:text-indigo-300 transition-colors">Profile →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 bg-slate-900/40 rounded-[3rem] border border-dashed border-white/10">
                    <svg class="h-16 w-16 text-slate-700 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <h3 class="text-xl font-bold text-white mb-2">No organizations established yet</h3>
                    <p class="text-slate-500 max-w-sm text-center">We're currently onboarding the world's best event creators. Explore the events listing in the meantime!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $organizations->links() }}
        </div>
    </div>
</x-app-layout>
