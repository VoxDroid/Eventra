<x-app-layout>
    <div class="relative min-h-[40vh] bg-[var(--ev-surface)] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 to-transparent z-10"></div>
        <div class="h-full w-full flex items-center justify-end pr-12 ev-hero-canvas bg-[var(--ev-surface-subtle)]"><x-blender-icon name="venues" class="w-24 h-24 opacity-80" :eager="true" /></div>
        <div class="absolute bottom-12 left-0 right-0 z-20 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex mb-4 text-xs font-bold uppercase tracking-widest text-[var(--ev-ink-muted)] gap-2 items-center">
                <a href="/venues" class="hover:text-[var(--ev-ink)] transition-colors">Venues</a>
                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg>
                <span class="text-[var(--ev-accent)]">{{ $venue->name }}</span>
            </nav>
            <h1 class="text-4xl sm:text-6xl font-black text-[var(--ev-ink)] tracking-tighter mb-4 font-display leading-[0.9] shadow-none">
                {{ $venue->name }}
            </h1>
            <div class="flex flex-wrap items-center gap-6 mt-6">
                <div class="flex items-center gap-2 px-4 py-2 bg-[var(--ev-surface-subtle)]  rounded-sm border border-[var(--ev-border)] ">
                    <svg class="w-5 h-5 text-[var(--ev-accent)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="text-sm font-bold text-[var(--ev-ink)] uppercase tracking-wider">Capacity: {{ $venue->capacity }}</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 bg-[var(--ev-surface-subtle)]  rounded-sm border border-[var(--ev-border)] ">
                    <svg class="w-5 h-5 text-[var(--ev-accent)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span class="text-sm font-bold text-[var(--ev-ink)] uppercase tracking-wider">{{ $venue->address }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <section class="mb-16">
                    <h2 class="text-3xl font-bold text-[var(--ev-ink)] mb-8 tracking-tight font-display">About the Venue</h2>
                    <p class="text-[var(--ev-ink-muted)] text-lg leading-relaxed mb-8">
                        {{ $venue->description ?? 'Discover our premium venue, designed to provide the ultimate atmosphere for memorable events. From corporate gatherings to art showcases, this space offers versatility and world-class amenities.' }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-12">
                        <div class="bg-[var(--ev-accent-soft)] rounded-sm p-8 border border-[var(--ev-accent)] hover:bg-[var(--ev-accent-soft)] transition-colors">
                            <h4 class="text-sm font-bold text-[var(--ev-accent)] uppercase tracking-widest mb-4">Contact Information</h4>
                            <p class="text-[var(--ev-ink)] font-medium mb-1">{{ $venue->contact_email ?? 'contact@example.org' }}</p>
                            <p class="text-[var(--ev-ink)] font-medium">{{ $venue->contact_phone ?? 'Not listed' }}</p>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-[var(--ev-ink)] mb-8 tracking-tight font-display">Upcoming Events Here</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($venue->events as $event)
                            <div class="group relative bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm overflow-hidden hover:border-[var(--ev-accent)] transition-all duration-300">
                                <div class="aspect-[16/9] w-full bg-[var(--ev-surface-subtle)] overflow-hidden">
                                    <img src="{{ $event->getBannerUrl() }}" alt="" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-60">
                                </div>
                                <div class="p-6">
                                    <h4 class="text-lg font-bold text-[var(--ev-ink)] mb-2 tracking-tight group-hover:text-[var(--ev-accent)] transition-colors">
                                        <a href="{{ route('events.show', $event->slug) }}">
                                            <span class="absolute inset-0"></span>
                                            {{ $event->title }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-[var(--ev-ink-faint)] font-medium uppercase tracking-widest">{{ $event->start_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center bg-[var(--ev-surface)] rounded-sm border border-dashed border-[var(--ev-border)]">
                                <p class="text-[var(--ev-ink-faint)] italic">No public events scheduled at this time.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-8">
                    <div class="bg-[var(--ev-surface)] shadow-none rounded-sm p-10 border border-[var(--ev-border)]">
                        <h3 class="text-xl font-bold text-[var(--ev-ink)] mb-6 font-display">Quick Info</h3>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center py-4 border-b border-[var(--ev-border)]">
                                <span class="text-[var(--ev-ink-faint)] font-medium uppercase text-[11px] tracking-widest">Type</span>
                                <span class="text-[var(--ev-ink)] font-bold text-sm tracking-tight capitalize">{{ $venue->status }} Venue</span>
                            </div>
                            <div class="flex justify-between items-center py-4 border-b border-[var(--ev-border)]">
                                <span class="text-[var(--ev-ink-faint)] font-medium uppercase text-[11px] tracking-widest">Capacity</span>
                                <span class="text-[var(--ev-ink)] font-bold text-sm tracking-tight">{{ number_format($venue->capacity) }} Guests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
