<x-app-layout>
    <div class="relative min-h-[40vh] bg-[var(--ev-surface)] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 to-transparent z-10"></div>
        <div class="h-full w-full flex items-center justify-end pr-12 ev-hero-canvas bg-[var(--ev-surface-subtle)]"><x-blender-icon name="organizations" class="w-24 h-24 opacity-80" :eager="true" /></div>
        <div class="absolute bottom-12 left-0 right-0 z-20 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex mb-4 text-xs font-bold uppercase tracking-widest text-[var(--ev-ink-muted)] gap-2 items-center">
                <a href="/organizations" class="hover:text-[var(--ev-ink)] transition-colors">Organizations</a>
                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg>
                <span class="text-[var(--ev-accent)]">{{ $organization->name }}</span>
            </nav>
            <h1 class="text-4xl sm:text-6xl font-black text-[var(--ev-ink)] tracking-tighter mb-4 font-display leading-[0.9] shadow-none">
                {{ $organization->name }}
            </h1>
            <div class="flex flex-wrap items-center gap-6 mt-6">
                <div class="flex items-center gap-2 px-4 py-2 bg-[var(--ev-surface-subtle)]  rounded-sm border border-[var(--ev-border)] ">
                    <svg class="w-5 h-5 text-[var(--ev-accent)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                    <span class="text-sm font-bold text-[var(--ev-ink)] uppercase tracking-wider">{{ $organization->website ?? 'example.org' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <section class="mb-16">
                    <h2 class="text-3xl font-bold text-[var(--ev-ink)] mb-8 tracking-tight font-display">About the Organization</h2>
                    <p class="text-[var(--ev-ink-muted)] text-lg leading-relaxed mb-8">
                        {{ $organization->description ?? 'We are a premier organization dedicated to creating exceptional event experiences. Our mission is to foster community engagement and deliver world-class programming across a wide array of interests.' }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-12">
                        <div class="bg-[var(--ev-accent-soft)] rounded-sm p-8 border border-[var(--ev-accent)] hover:bg-[var(--ev-accent-soft)] transition-colors">
                            <h4 class="text-sm font-bold text-[var(--ev-accent)] uppercase tracking-widest mb-4">Official Contact</h4>
                            <p class="text-[var(--ev-ink)] font-medium mb-1">{{ $organization->email ?? 'contact@example.org' }}</p>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-[var(--ev-ink)] mb-8 tracking-tight font-display">Hosted Events</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($organization->events as $event)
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
                                <p class="text-[var(--ev-ink-faint)] italic">This organization hasn't published any events yet.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-8">
                    <div class="bg-[var(--ev-surface)] shadow-none rounded-sm p-10 border border-[var(--ev-border)]">
                        <h3 class="text-xl font-bold text-[var(--ev-ink)] mb-6 font-display">Statistics</h3>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center py-4 border-b border-[var(--ev-border)]">
                                <span class="text-[var(--ev-ink-faint)] font-medium uppercase text-[11px] tracking-widest">Global Status</span>
                                <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-500 font-bold text-[11px] uppercase tracking-wider rounded-md">{{ $organization->status }}</span>
                            </div>
                            <div class="flex justify-between items-center py-4 border-b border-[var(--ev-border)]">
                                <span class="text-[var(--ev-ink-faint)] font-medium uppercase text-[11px] tracking-widest">Total Events</span>
                                <span class="text-[var(--ev-ink)] font-bold text-sm tracking-tight">{{ $organization->events->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
