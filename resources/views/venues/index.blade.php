<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight text-[var(--ev-ink)] font-display">
            Event Venues
        </h2>
        <p class="text-[var(--ev-ink-muted)] mt-2">Discover the perfect places host and attend events.</p>
    </x-slot>

    <div class="py-12">
        <div class="grid w-full grid-cols-[repeat(auto-fit,minmax(280px,360px))] justify-center gap-8">
            @forelse($venues as $venue)
                <div class="group bg-[var(--ev-surface)]  border border-[var(--ev-border)] rounded-sm overflow-hidden hover:border-[var(--ev-accent)] transition-all duration-500 shadow-xl">
                    <div class="aspect-[16/9] bg-[var(--ev-surface-subtle)] relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent z-10"></div>
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="{{ $venue->name }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span class="px-3 py-1 bg-[var(--ev-accent)] text-white text-[10px] font-bold uppercase tracking-wider rounded-lg ">
                                Capacity: {{ $venue->capacity }}
                            </span>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-[var(--ev-ink)] mb-3 group-hover:text-[var(--ev-accent)] transition-colors">{{ $venue->name }}</h3>
                        <p class="text-[var(--ev-ink-muted)] text-sm leading-relaxed mb-6 line-clamp-2">
                            {{ $venue->description ?? 'A world-class venue hosting diverse events in a premium atmosphere.' }}
                        </p>
                        <div class="flex items-center justify-between mt-auto pt-6 border-t border-[var(--ev-border)]">
                            <div class="flex items-center gap-2 text-[var(--ev-ink-faint)] text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span>{{ Str::limit($venue->address, 20) }}</span>
                            </div>
                            <a href="{{ route('venues.show', $venue->slug) }}" class="text-[var(--ev-accent)] font-bold text-xs uppercase tracking-widest hover:text-[var(--ev-accent)] transition-colors">Details →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 bg-[var(--ev-surface)] rounded-[3rem] border border-dashed border-[var(--ev-border)]">
                    <svg class="h-16 w-16 text-slate-700 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <h3 class="text-xl font-bold text-[var(--ev-ink)] mb-2">No venues discovered yet</h3>
                    <p class="text-[var(--ev-ink-faint)] max-w-sm text-center">We're currently scouting for the best locations to host our events. Check back soon!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $venues->links() }}
        </div>
    </div>
</x-app-layout>
