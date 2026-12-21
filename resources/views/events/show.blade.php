@php
    $catName = strtolower($event->category->name ?? '');
    $heroIcon = match (true) {
        str_contains($catName, 'tech'), str_contains($catName, 'workshop') => 'submit',
        str_contains($catName, 'business'), str_contains($catName, 'communit'), str_contains($catName, 'social') => 'organizations',
        str_contains($catName, 'art'), str_contains($catName, 'conference'), str_contains($catName, 'summit') => 'venues',
        str_contains($catName, 'sport'), str_contains($catName, 'culture') => 'attendees',
        str_contains($catName, 'governance'), str_contains($catName, 'review'), str_contains($catName, 'townhall') => 'approval',
        str_contains($catName, 'hackathon'), str_contains($catName, 'calendar') => 'calendar',
        default => 'events',
    };
@endphp
<x-app-layout>
    <div class="max-w-7xl mx-auto">
        {{-- Banner & Header --}}
        @if($event->hasMedia('banner'))
            <div dusk="event-banner" class="relative h-[360px] md:h-[460px] rounded-sm overflow-hidden border border-[var(--ev-border-strong)]">
                <img src="{{ $event->getFirstMediaUrl('banner') }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 md:bottom-8 md:left-8 md:right-8">
                    <div class="flex flex-wrap items-center gap-2.5 mb-4">
                        <span class="px-3 py-1 bg-[var(--ev-accent-btn)] text-white text-xs font-bold uppercase tracking-wider border border-white/20">
                            {{ $event->category->name }}
                        </span>
                        <span class="px-3 py-1 bg-slate-950/85 text-white text-xs font-bold uppercase tracking-wider border border-white/25">
                            {{ $event->venue->name }}
                        </span>
                    </div>
                    <h1 dusk="event-title" class="text-3xl md:text-5xl font-bold text-white tracking-tight text-balance">{{ $event->title }}</h1>
                </div>
            </div>
        @else
            <div dusk="event-banner" class="relative rounded-sm overflow-hidden border border-[var(--ev-border-strong)] bg-[var(--ev-surface)] ev-hero-canvas">
                <div class="h-1.5 w-full" style="background-color: {{ $event->category->color_code ?? 'var(--ev-accent-btn)' }}"></div>
                <div class="p-6 sm:p-10 md:p-12 flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="space-y-4 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[var(--ev-accent-btn)] text-white text-xs font-bold uppercase tracking-wider">
                                {{ $event->category->name }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[var(--ev-surface)] text-[var(--ev-ink)] text-xs font-bold uppercase tracking-wider border border-[var(--ev-border-strong)]">
                                <span class="ev-live-dot" aria-hidden="true"></span>
                                {{ $event->venue->name }}
                            </span>
                            <span class="px-3 py-1 bg-[var(--ev-surface-subtle)] text-[var(--ev-ink-muted)] text-xs font-semibold uppercase tracking-wider border border-[var(--ev-border)]">
                                {{ $event->start_date->format('M d, Y') }}
                            </span>
                        </div>
                        <h1 dusk="event-title" class="text-3xl md:text-5xl font-bold text-[var(--ev-ink)] tracking-tight leading-tight text-balance">{{ $event->title }}</h1>
                        <p class="text-sm text-[var(--ev-ink-muted)]">
                            Organized by <span class="font-bold text-[var(--ev-ink)]">{{ $event->organizer->name }}</span>
                            &middot; {{ $event->start_date->format('h:ia') }}{{ $event->end_date ? ' – ' . $event->end_date->format('h:ia') : '' }}
                        </p>
                    </div>
                    <div class="shrink-0 self-start md:self-center p-5 bg-[var(--ev-surface)] border border-[var(--ev-border-strong)]">
                        <x-blender-icon :name="$heroIcon" class="w-20 h-20 md:w-24 md:h-24" :eager="true" />
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-10">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-10">
                <section class="prose dark:prose-invert max-w-none bg-[var(--ev-surface)] border border-[var(--ev-border)] p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-[var(--ev-ink)] mb-5 border-l-4 border-[var(--ev-accent-btn)] pl-4 mt-0">About the Event</h2>
                    {!! Str::markdown($event->content ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                </section>

                {{-- Livewire Discussion --}}
                <section class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-6 sm:p-8 space-y-8">
                    <h2 class="text-2xl font-bold text-[var(--ev-ink)] flex items-center gap-3">
                        <svg class="h-6 w-6 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l2.5-3H19a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 002 2h.5L4 20z"/></svg>
                        Discussion
                    </h2>

                    <livewire:event-reactions :event="$event" />
                    <livewire:event-comments :event="$event" />
                </section>
            </div>

            {{-- Sidebar Info --}}
            <aside class="space-y-8">
                <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border-strong)] p-6 sm:p-8 space-y-6 sticky top-24">
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-sm bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)]">
                                <x-blender-icon name="calendar" class="h-8 w-8" />
                            </div>
                            <div dusk="event-date-time">
                                <h2 class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-wider">Date & Time</h2>
                                <p class="text-[var(--ev-ink)] font-semibold">{{ $event->start_date->format('M d, Y') }}</p>
                                <p class="text-[var(--ev-ink-muted)] text-xs">{{ $event->start_date->format('h:ia') }}{{ $event->end_date ? ' - ' . $event->end_date->format('h:ia') : '' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-sm bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)]">
                                <x-blender-icon name="venues" class="h-8 w-8" />
                            </div>
                            <div dusk="event-venue">
                                <h2 class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-wider">Location</h2>
                                <p class="text-[var(--ev-ink)] font-semibold">{{ $event->venue->name }}</p>
                                <p class="text-[var(--ev-ink-muted)] text-xs">{{ $event->venue->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-sm bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)]">
                                <x-blender-icon name="attendees" class="h-8 w-8" />
                            </div>
                            <div>
                                <h2 class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-wider">Attendance</h2>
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
                                <h2 class="text-xs font-bold text-[var(--ev-ink-faint)] uppercase tracking-wider leading-none mb-1">Organizer</h2>
                                <p class="text-[var(--ev-ink)] font-bold">{{ $event->organizer->name }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6" x-data="{ copied: false }">
                            <a href="{{ route('events.ics', $event->slug) }}" class="ev-btn-primary w-full uppercase tracking-wider !text-xs">
                                <span class="inline-flex items-center justify-center w-6 h-6 bg-[#FAF8F3] border border-[#1A1D21]/15">
                                    <x-blender-icon name="export" class="w-4 h-4" />
                                </span>
                                Add to Calendar (.ICS)
                            </a>
                            <button type="button"
                                    @click="navigator.clipboard?.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                                    class="ev-btn-secondary w-full uppercase tracking-wider !text-xs cursor-pointer">
                                <span x-show="!copied">Copy Event Link</span>
                                <span x-show="copied" x-cloak>Link Copied</span>
                            </button>
                        </div>

                        <div class="rounded-sm border border-[var(--ev-accent)] bg-[var(--ev-accent-soft)] p-5 text-center">
                            <p class="text-xs font-bold uppercase tracking-wider text-[var(--ev-accent)]">Attendance</p>
                            <p class="mt-2 text-sm font-semibold text-[var(--ev-ink)]">Attendance is coordinated by event organizers.</p>
                            <p class="mt-1 text-xs text-[var(--ev-ink-muted)]">Self-registration is no longer available on this page.</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Similar Events Section --}}
        @if($similarEvents->isNotEmpty())
            <div class="mt-16 py-12 border-t border-[var(--ev-border)]">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[var(--ev-ink)]">More in <span class="text-[var(--ev-accent)]">{{ $event->category->name }}</span></h2>
                    <a href="{{ route('events.index', ['category' => $event->category_id]) }}" class="text-xs font-bold uppercase tracking-wider text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] transition-colors flex items-center gap-2 group">
                        View All
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($similarEvents as $similar)
                        <x-event-card :event="$similar" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
