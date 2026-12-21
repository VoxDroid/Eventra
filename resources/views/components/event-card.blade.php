@props(['event'])
@php
    $catName = strtolower($event->category->name ?? '');
    $cardIcon = match (true) {
        str_contains($catName, 'tech'), str_contains($catName, 'workshop') => 'submit',
        str_contains($catName, 'business'), str_contains($catName, 'communit'), str_contains($catName, 'social') => 'organizations',
        str_contains($catName, 'art'), str_contains($catName, 'conference'), str_contains($catName, 'summit') => 'venues',
        str_contains($catName, 'sport'), str_contains($catName, 'culture') => 'attendees',
        str_contains($catName, 'governance'), str_contains($catName, 'review'), str_contains($catName, 'townhall') => 'approval',
        str_contains($catName, 'hackathon'), str_contains($catName, 'calendar') => 'calendar',
        default => 'events',
    };
@endphp

<article {{ $attributes->merge(['class' => 'ev-card flex flex-col overflow-hidden group']) }}>
    <div class="h-1 w-full" style="background-color: {{ $event->category->color_code ?? 'var(--ev-accent-btn)' }}"></div>
    <div class="relative h-44 overflow-hidden bg-[var(--ev-surface-subtle)] border-b border-[var(--ev-border)]">
        @if($event->hasMedia('banner'))
            <img src="{{ $event->getFirstMediaUrl('banner', 'thumb') }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center ev-hero-canvas text-[var(--ev-ink-faint)] p-4">
                <x-blender-icon :name="$cardIcon" class="w-16 h-16 mb-2" />
                <span class="text-[11px] font-bold uppercase tracking-wider text-[var(--ev-ink-muted)]">{{ $event->category->name ?? 'EVENT' }}</span>
            </div>
        @endif

        @if($event->category)
            <div class="absolute top-3 left-3">
                <span class="inline-flex items-center gap-1.5 bg-[var(--ev-surface)] border border-[var(--ev-border-strong)] px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-[var(--ev-ink)]">
                    <span class="w-2 h-2 inline-block" style="background-color: {{ $event->category->color_code }}" aria-hidden="true"></span>
                    {{ $event->category->name }}
                </span>
            </div>
        @endif
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div>
            <h3 class="text-[0.9375rem] font-bold text-[var(--ev-ink)] leading-snug mb-3 line-clamp-3 group-hover:text-[var(--ev-accent)] transition-colors">
                <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
            </h3>

            <dl class="space-y-2 text-xs text-[var(--ev-ink-muted)]">
                <div class="flex items-center gap-2">
                    <dt class="sr-only">Date</dt>
                    <x-blender-icon name="calendar" class="w-5 h-5" />
                    <dd>{{ $event->start_date->format('M d, Y · H:i') }}</dd>
                </div>
                @if($event->venue)
                    <div class="flex items-center gap-2">
                        <dt class="sr-only">Venue</dt>
                        <x-blender-icon name="venues" class="w-5 h-5" />
                        <dd class="truncate">{{ $event->venue->name }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="pt-4 border-t border-[var(--ev-border)] flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                @if($event->organizer)
                    <img src="{{ $event->organizer->getAvatarUrl() }}" class="w-5 h-5 border border-[var(--ev-border)] object-cover shrink-0" alt="{{ $event->organizer->name }}">
                    <span class="text-[11px] font-medium text-[var(--ev-ink-faint)] truncate">{{ $event->organizer->name }}</span>
                @endif
            </div>
            <a href="{{ route('events.show', $event->slug) }}" class="text-[11px] font-bold uppercase tracking-wider text-[var(--ev-accent)] hover:text-[var(--ev-accent-hover)] shrink-0">
                Inspect &rarr;
            </a>
        </div>
    </div>
</article>
