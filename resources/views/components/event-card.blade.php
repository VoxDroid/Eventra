@props(['event'])

<article {{ $attributes->merge(['class' => 'ev-card flex flex-col overflow-hidden group']) }}>
    <div class="relative h-44 overflow-hidden bg-[var(--ev-surface-subtle)] border-b border-[var(--ev-border)]">
        @if($event->hasMedia('banner'))
            <img src="{{ $event->getFirstMediaUrl('banner', 'thumb') }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center ev-grid-bg text-[var(--ev-ink-faint)]">
                <span class="text-2xl font-bold tracking-widest uppercase text-[var(--ev-ink)]">{{ Str::limit($event->title, 2, '') }}</span>
                <span class="mt-1 text-[10px] uppercase tracking-widest">{{ $event->category->name ?? 'EVENT' }}</span>
            </div>
        @endif

        @if($event->category)
            <div class="absolute top-3 left-3">
                <span class="inline-flex items-center gap-1.5 bg-[var(--ev-surface)] border border-[var(--ev-border-strong)] px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-[var(--ev-ink)]">
                    <span class="w-2 h-2 inline-block" style="background-color: {{ $event->category->color_code }}"></span>
                    {{ $event->category->name }}
                </span>
            </div>
        @endif
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-[var(--ev-ink)] leading-snug mb-3 line-clamp-2 group-hover:text-[var(--ev-accent)] transition-colors">
                <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
            </h3>

            <dl class="space-y-1.5 text-xs text-[var(--ev-ink-muted)]">
                <div class="flex items-center gap-2">
                    <dt class="sr-only">Date</dt>
                    <svg class="h-3.5 w-3.5 text-[var(--ev-accent)] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <dd>{{ $event->start_date->format('M d, Y · H:i') }}</dd>
                </div>
                @if($event->venue)
                    <div class="flex items-center gap-2">
                        <dt class="sr-only">Venue</dt>
                        <svg class="h-3.5 w-3.5 text-[var(--ev-accent)] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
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
