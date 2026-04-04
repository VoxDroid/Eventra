<div class="flex flex-col md:flex-row gap-8">
    {{-- Sidebar Filters --}}
    <aside class="w-full md:w-72 flex-shrink-0">
        <div class="sticky top-24 bg-slate-900 rounded-2xl border border-slate-800 p-6 shadow-xl space-y-8">
            {{-- Search Input --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Search</h3>
                <div class="relative group">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Find an event..." dusk="search-input"
                        class="w-full bg-slate-800 border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder:text-slate-600">
                    <svg class="absolute left-3 top-3 h-4 w-4 text-slate-500 group-focus-within:text-indigo-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            {{-- Category Filter --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Category</h3>
                <div class="space-y-2">
                    <button wire:click="$set('categoryId', null)" dusk="all-categories-filter"
                        class="w-full text-left flex items-center px-3 py-2 rounded-lg text-sm {{ is_null($categoryId) ? 'bg-indigo-500/10 text-indigo-400 font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                        All Categories
                    </button>
                    @foreach($categories as $category)
                        <button wire:click="$set('categoryId', {{ $category->id }})" dusk="category-filter-{{ $category->id }}"
                            class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ $categoryId == $category->id ? 'bg-indigo-500/10 text-indigo-400 font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all group">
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
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Venue</h3>
                <select wire:model.live="venueId" dusk="venue-filter" class="w-full bg-slate-800 border-slate-700 rounded-xl px-3 py-2.5 text-sm text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    <option value="">All Venues</option>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Date Filters --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Date Range</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-[10px] text-slate-500 uppercase font-black mb-1 block">From</label>
                        <input type="date" wire:model.live="dateFrom" class="w-full bg-slate-800 border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500 uppercase font-black mb-1 block">To</label>
                        <input type="date" wire:model.live="dateTo" class="w-full bg-slate-800 border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            {{-- Sort Options --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Sort By</h3>
                <div class="space-y-2">
                    @foreach(['newest' => 'Newest First', 'oldest' => 'Oldest First', 'upcoming' => 'Upcoming First'] as $value => $label)
                        <button wire:click="$set('sort', '{{ $value }}')"
                            class="w-full text-left px-3 py-2 rounded-lg text-sm {{ $sort === $value ? 'bg-indigo-500/10 text-indigo-400 font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Reset Button --}}
            @if($search || $categoryId || $venueId || $dateFrom || $dateTo || $sort !== 'newest')
                <div class="pt-4 border-t border-slate-800 text-center">
                    <button wire:click="clearFilters" class="text-xs text-red-500 hover:text-red-400 font-bold uppercase tracking-widest inline-flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Clear Filters
                    </button>
                </div>
            @endif
        </div>
    </aside>

    {{-- Results Grid --}}
    <main class="flex-1">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">
                @if($search)
                    Results for "{{ $search }}"
                @else
                    All Events
                @endif
                <span class="ml-2 text-sm font-normal text-slate-500">({{ $events->total() }} found)</span>
            </h2>

            {{-- Mobile Filter Trigger (Could be added here later) --}}
        </div>

        <div wire:loading.delay.class="opacity-50" class="transition-opacity">
            @if($events->isEmpty())
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-16 text-center shadow-xl">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-800 mb-6 font-bold text-3xl text-slate-600">?</div>
                    <h3 class="text-xl font-bold text-white mb-2">No events found</h3>
                    <p class="text-slate-400 max-w-sm mx-auto">Try adjusting your filters or search terms to find what you're looking for.</p>
                    <button wire:click="clearFilters" class="mt-6 text-indigo-400 font-bold hover:underline">Clear all filters</button>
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
    </main>
</div>
