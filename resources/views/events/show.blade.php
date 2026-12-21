<x-app-layout>
    <div class="max-w-7xl mx-auto">
        {{-- Banner & Header --}}
        <div dusk="event-banner" class="relative h-[400px] md:h-[500px] rounded-sm overflow-hidden shadow-2xl border border-[var(--ev-border)]">
            @if($event->hasMedia('banner'))
                <img src="{{ $event->getFirstMediaUrl('banner') }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-[var(--ev-surface)] flex items-center justify-center text-slate-800 text-9xl font-black uppercase">
                    {{ Str::limit($event->title, 2, '') }}
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

            <div class="absolute bottom-8 left-8 right-8">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-4 py-1.5 rounded-full bg-[var(--ev-accent)] text-white text-[10px] font-black uppercase tracking-widest shadow-lg">
                        {{ $event->category->name }}
                    </span>
                    <span class="px-4 py-1.5 rounded-full bg-slate-950/75 text-white text-[10px] font-black uppercase tracking-widest border border-white/25">
                        {{ $event->venue->name }}
                    </span>
                </div>
                <h1 dusk="event-title" class="text-3xl md:text-5xl font-bold text-white tracking-tight">{{ $event->title }}</h1>
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-12">
                <section class="prose dark:prose-invert max-w-none">
                    <h2 class="text-2xl font-bold text-[var(--ev-ink)] mb-6 border-l-4 border-[var(--ev-accent)] pl-4">About the Event</h2>
                    {!! Str::markdown($event->content ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                </section>

                {{-- Livewire Components Placeholders --}}
                <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-8 space-y-8">
                    <h2 class="text-2xl font-bold text-[var(--ev-ink)] flex items-center gap-3">
                        <svg class="h-6 w-6 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        Discussion
                    </h2>

                    {{-- Reaction Component --}}
                    <livewire:event-reactions :event="$event" />

                    {{-- Comment Component --}}
                    <livewire:event-comments :event="$event" />
                </div>
            </div>

            {{-- Sidebar Info --}}
            <aside class="space-y-8">
                <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-8 shadow-xl space-y-6 sticky top-24">
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-sm bg-[var(--ev-accent-soft)] text-[var(--ev-accent)]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div dusk="event-date-time">
                                <h3 class="text-sm font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">Date & Time</h3>
                                <p class="text-[var(--ev-ink)] font-semibold">{{ $event->start_date->format('M d, Y') }}</p>
                                <p class="text-[var(--ev-ink-muted)] text-xs">{{ $event->start_date->format('h:ia') }}{{ $event->end_date ? ' - ' . $event->end_date->format('h:ia') : '' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-sm bg-[var(--ev-accent-soft)] text-[var(--ev-accent)]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div dusk="event-venue">
                                <h3 class="text-sm font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">Location</h3>
                                <p class="text-[var(--ev-ink)] font-semibold">{{ $event->venue->name }}</p>
                                <p class="text-[var(--ev-ink-muted)] text-xs">{{ $event->venue->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-sm bg-[var(--ev-accent-soft)] text-[var(--ev-accent)]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">Attendance</h3>
                                <p class="text-[var(--ev-ink)] font-semibold">{{ $event->attendees()->count() }} Registered</p>
                                @if(($event->capacity ?? 0) > 0)
                                    <p class="text-[var(--ev-ink-muted)] text-xs">{{ max(0, $event->capacity - $event->attendees()->count()) }} spots left (Max: {{ $event->capacity }})</p>
                                @else
                                    <p class="text-[var(--ev-ink-muted)] text-xs">Unlimited capacity</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-[var(--ev-border)]">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="{{ $event->organizer->getAvatarUrl() }}" class="w-12 h-12 rounded-sm border border-[var(--ev-border)] object-cover" alt="{{ $event->organizer->name }}">
                            <div dusk="event-organizer">
                                <h3 class="text-sm font-black text-[var(--ev-ink-faint)] uppercase tracking-widest leading-none mb-1">Organizer</h3>
                                <p class="text-[var(--ev-ink)] font-bold">{{ $event->organizer->name }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6" x-data="{ copied: false }">
                            <a href="{{ route('events.ics', $event->slug) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-sm bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] transition-colors text-xs font-bold uppercase tracking-wider">
                                Add to Calendar (.ICS)
                            </a>
                            <button type="button"
                                    @click="navigator.clipboard?.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-sm border border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] transition-colors text-xs font-bold uppercase tracking-wider cursor-pointer">
                                <span x-show="!copied">Copy Event Link</span>
                                <span x-show="copied" x-cloak>Link Copied</span>
                            </button>
                        </div>

                        <div class="rounded-sm border border-[var(--ev-accent)] bg-[var(--ev-accent-soft)] p-5 text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[var(--ev-accent)]">Attendance</p>
                            <p class="mt-2 text-sm font-semibold text-[var(--ev-ink)]">Attendance is coordinated by event organizers.</p>
                            <p class="mt-1 text-xs text-[var(--ev-ink-muted)]">Self-registration is no longer available on this page.</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Similar Events Section --}}
        @if($similarEvents->isNotEmpty())
            <div class="mt-20 py-12 border-t border-[var(--ev-border)]">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-3xl font-black text-[var(--ev-ink)]">More in <span class="text-[var(--ev-accent)]">{{ $event->category->name }}</span></h2>
                    <a href="{{ route('events.index', ['category' => $event->category_id]) }}" class="text-sm font-bold text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] transition-colors flex items-center gap-2 group">
                        View All
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($similarEvents as $similar)
                        <x-event-card :event="$similar" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
