<div class="flex flex-col md:flex-row gap-8">
    {{-- Sidebar Filters --}}
    <aside class="w-full md:w-72 shrink-0">
        <div class="sticky top-24 bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-6 shadow-none space-y-8">
            {{-- Search Input --}}
            <div>
                <h3 class="text-sm font-semibold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Search</h3>
                <div class="relative group">
                    <input type="text" aria-label="Search events" wire:model.live.debounce.300ms="search" placeholder="Find an event..." dusk="search-input"
                        class="w-full bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm pl-10 pr-4 py-2.5 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all placeholder:text-[var(--ev-ink-faint)]">
                    <svg class="absolute left-3 top-3 h-4 w-4 text-[var(--ev-ink-faint)] group-focus-within:text-[var(--ev-accent)] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            {{-- Category Filter --}}
            <div>
                <h3 class="text-sm font-semibold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Category</h3>
                <div class="space-y-2">
                    <button wire:click="$set('categoryId', null)" dusk="all-categories-filter"
                        class="w-full text-left flex items-center px-3 py-2 rounded-lg text-sm {{ is_null($categoryId) ? 'bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] font-bold' : 'text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)]' }} transition-all">
                        All Categories
                    </button>
                    @foreach($categories as $category)
                        <button wire:click="$set('categoryId', {{ $category->id }})" dusk="category-filter-{{ $category->id }}"
                            class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ $categoryId == $category->id ? 'bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] font-bold' : 'text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)]' }} transition-all group">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $category->color_code }}"></span>
                                {{ $category->name }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Venue Filter --}}
            <div>
                <h3 class="text-sm font-semibold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Venue</h3>
                <select aria-label="Filter by venue" wire:model.live="venueId" dusk="venue-filter" class="w-full bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm px-3 py-2.5 text-sm text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all">
                    <option value="">All Venues</option>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Date Filters --}}
            <div>
                <h3 class="text-sm font-semibold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Date Range</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-[11px] text-[var(--ev-ink-faint)] uppercase font-black mb-1 block">From</label>
                        <input type="date" aria-label="Start date from" wire:model.live="dateFrom" class="w-full bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm px-3 py-2 text-xs text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                    </div>
                    <div>
                        <label class="text-[11px] text-[var(--ev-ink-faint)] uppercase font-black mb-1 block">To</label>
                        <input type="date" aria-label="Start date to" wire:model.live="dateTo" class="w-full bg-[var(--ev-surface-subtle)] border-[var(--ev-border)] rounded-sm px-3 py-2 text-xs text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)]">
                    </div>
                </div>
            </div>

            {{-- Sort Options --}}
            <div>
                <h3 class="text-sm font-semibold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Sort By</h3>
                <div class="space-y-2">
                    @foreach(['newest' => 'Newest First', 'oldest' => 'Oldest First', 'upcoming' => 'Upcoming First', 'popular' => 'Most Popular'] as $value => $label)
                        <button wire:click="$set('sort', '{{ $value }}')"
                            class="w-full text-left px-3 py-2 rounded-lg text-sm {{ $sort === $value ? 'bg-[var(--ev-accent-soft)] text-[var(--ev-accent)] font-bold' : 'text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] hover:text-[var(--ev-ink)]' }} transition-all">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Reset Button --}}
            @if($search || $categoryId || $venueId || $dateFrom || $dateTo || $sort !== 'newest')
                <div class="pt-4 border-t border-[var(--ev-border)] text-center">
                    <button wire:click="clearFilters" class="text-xs text-[var(--ev-danger)] hover:text-red-400 font-bold uppercase tracking-widest inline-flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Clear Filters
                    </button>
                </div>
            @endif
        </div>
    </aside>

    {{-- Results Grid --}}
    <div class="flex-1">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-[var(--ev-ink)]">
                @if($search)
                    Results for "{{ $search }}"
                @else
                    All Events
                @endif
                <span class="ml-2 text-sm font-normal text-[var(--ev-ink-faint)]">({{ $events->total() }} found)</span>
            </h2>

            {{-- Mobile Filter Trigger (Could be added here later) --}}
        </div>

        <div wire:loading.delay.class="opacity-50" class="transition-opacity">
            @if($events->isEmpty())
                <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-16 text-center shadow-none">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-[var(--ev-surface-subtle)] mb-6 font-bold text-3xl text-[var(--ev-ink-faint)]">?</div>
                    <h3 class="text-xl font-bold text-[var(--ev-ink)] mb-2">No events found</h3>
                    <p class="text-[var(--ev-ink-muted)] max-w-sm mx-auto">Try adjusting your filters or search terms to find what you're looking for.</p>
                    <button wire:click="clearFilters" class="mt-6 text-[var(--ev-accent)] font-bold hover:underline">Clear all filters</button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($events as $event)
                        <x-event-card :event="$event" wire:key="event-{{ $event->id }}" />
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                <div class="mt-12">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
