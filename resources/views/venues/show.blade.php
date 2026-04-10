<x-app-layout>
    <div class="relative min-h-[40vh] bg-slate-900 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 to-transparent z-10"></div>
        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" alt="{{ $venue->name }}" class="h-full w-full object-cover">
        <div class="absolute bottom-12 left-0 right-0 z-20 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex mb-4 text-xs font-bold uppercase tracking-widest text-slate-400 gap-2 items-center">
                <a href="/venues" class="hover:text-white transition-colors">Venues</a>
                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg>
                <span class="text-indigo-400">{{ $venue->name }}</span>
            </nav>
            <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tighter mb-4 font-display leading-[0.9] drop-shadow-2xl">
                {{ $venue->name }}
            </h1>
            <div class="flex flex-wrap items-center gap-6 mt-6">
                <div class="flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-md rounded-xl border border-white/10 shadow-glow">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="text-sm font-bold text-white uppercase tracking-wider">Capacity: {{ $venue->capacity }}</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-md rounded-xl border border-white/10 shadow-glow">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span class="text-sm font-bold text-white uppercase tracking-wider">{{ $venue->address }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <section class="mb-16">
                    <h2 class="text-3xl font-bold text-white mb-8 tracking-tight font-display">About the Venue</h2>
                    <p class="text-slate-400 text-lg leading-relaxed mb-8">
                        {{ $venue->description ?? 'Discover our premium venue, designed to provide the ultimate atmosphere for memorable events. From corporate gatherings to art showcases, this space offers versatility and world-class amenities.' }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-12">
                        <div class="bg-indigo-600/5 rounded-3xl p-8 border border-indigo-500/10 hover:bg-indigo-600/10 transition-colors">
                            <h4 class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-4">Contact Information</h4>
                            <p class="text-slate-200 font-medium mb-1">{{ $venue->contact_email ?? 'izeno.contact@gmail.com' }}</p>
                            <p class="text-slate-200 font-medium">{{ $venue->contact_phone ?? '+1 (555) 000-0000' }}</p>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-white mb-8 tracking-tight font-display">Upcoming Events Here</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($venue->events as $event)
                            <div class="group relative bg-slate-900 border border-white/5 rounded-2xl overflow-hidden hover:border-indigo-500/50 transition-all duration-300">
                                <div class="aspect-[16/9] w-full bg-slate-800 overflow-hidden">
                                    <img src="{{ $event->getBannerUrl() }}" alt="" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-60">
                                </div>
                                <div class="p-6">
                                    <h4 class="text-lg font-bold text-white mb-2 tracking-tight group-hover:text-indigo-400 transition-colors">
                                        <a href="{{ route('events.show', $event->slug) }}">
                                            <span class="absolute inset-0"></span>
                                            {{ $event->title }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-slate-500 font-medium uppercase tracking-widest">{{ $event->start_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center bg-slate-900/40 rounded-3xl border border-dashed border-white/5">
                                <p class="text-slate-500 italic">No public events scheduled at this time.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-8">
                    <div class="bg-slate-900 shadow-2xl rounded-[2.5rem] p-10 border border-white/5">
                        <h3 class="text-xl font-bold text-white mb-6 font-display">Quick Info</h3>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center py-4 border-b border-white/5">
                                <span class="text-slate-500 font-medium uppercase text-[10px] tracking-widest">Type</span>
                                <span class="text-white font-bold text-sm tracking-tight capitalize">{{ $venue->status }} Venue</span>
                            </div>
                            <div class="flex justify-between items-center py-4 border-b border-white/5">
                                <span class="text-slate-500 font-medium uppercase text-[10px] tracking-widest">Capacity</span>
                                <span class="text-white font-bold text-sm tracking-tight">{{ number_format($venue->capacity) }} Guests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
