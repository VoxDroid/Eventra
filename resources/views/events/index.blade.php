<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Discover Events</h1>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('events.create') }}" class="group flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-500 transition-all hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="h-5 w-5 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Submit Event
                    </a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filters --}}
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="sticky top-24 bg-slate-900 rounded-2xl border border-slate-800 p-6 shadow-xl space-y-8">
                <div>
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Search</h3>
                    <form action="{{ route('events.index') }}" method="GET">
                        <div class="relative group">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Find an event..." 
                                class="w-full bg-slate-800 border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            <svg class="absolute left-3 top-3 h-4 w-4 text-slate-500 group-focus-within:text-indigo-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </form>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Category</h3>
                    <div class="space-y-2">
                        <a href="{{ route('events.index', request()->except('category')) }}" class="flex items-center px-3 py-2 rounded-lg text-sm {{ !request('category') ? 'bg-indigo-500/10 text-indigo-400 font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                            All Categories
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('events.index', array_merge(request()->query(), ['category' => $category->id])) }}" 
                                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ request('category') == $category->id ? 'bg-indigo-500/10 text-indigo-400 font-bold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $category->color_code }}"></span>
                                    {{ $category->name }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Date Range</h3>
                    <form action="{{ route('events.index') }}" method="GET" class="space-y-4">
                        @foreach(request()->except(['start_date', 'end_date']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <div>
                            <label class="text-[10px] text-slate-500 uppercase font-black mb-1 block">From</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-slate-800 border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-500 uppercase font-black mb-1 block">To</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-slate-800 border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                        </div>
                        <button type="submit" class="w-full mt-2 bg-slate-800 text-white py-2 rounded-xl text-xs font-bold hover:bg-slate-700 transition-colors">Apply Range</button>
                    </form>
                </div>

                @if(request()->anyFilled(['search', 'category', 'venue', 'start_date', 'end_date']))
                    <div class="pt-4 border-t border-slate-800 text-center">
                        <a href="{{ route('events.index') }}" class="text-xs text-red-500 hover:text-red-400 font-bold uppercase tracking-widest">Clear All Filters</a>
                    </div>
                @endif
            </div>
        </aside>

        {{-- Event Grid --}}
        <div class="flex-1">
            @if($events->isEmpty())
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-16 text-center shadow-xl">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-800 mb-6 font-bold text-3xl text-slate-600">?</div>
                    <h3 class="text-xl font-bold text-white mb-2">No events found</h3>
                    <p class="text-slate-400 max-w-sm mx-auto">Try adjusting your filters or search terms to find what you're looking for.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($events as $event)
                        <div class="group bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-lg hover:shadow-indigo-500/10 hover:border-indigo-500/30 transition-all flex flex-col hover:-translate-y-1 duration-300">
                            {{-- Banner --}}
                            <div class="relative h-48 overflow-hidden bg-slate-800">
                                @if($event->hasMedia('banner'))
                                    <img src="{{ $event->getFirstMediaUrl('banner') }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform group-hover:scale-110 duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-700 text-4xl font-extrabold uppercase">
                                        {{ Str::limit($event->title, 2, '') }}
                                    </div>
                                @endif
                                <div class="absolute top-4 right-4 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all delay-100">
                                     <span class="rounded-lg bg-slate-950/80 backdrop-blur-md px-3 py-1.5 text-[10px] font-black text-white uppercase tracking-tighter shadow-xl border border-white/5">
                                        {{ $event->category->name }}
                                     </span>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $event->category->color_code }}"></div>
                                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $event->category->name }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-white mb-2 line-clamp-1 group-hover:text-indigo-400 transition-colors">
                                        <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                                    </h3>
                                    <div class="space-y-2">
                                        <div class="flex items-center text-slate-400 text-xs gap-2">
                                            <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $event->start_date->format('M d, Y • h:ia') }}
                                        </div>
                                        <div class="flex items-center text-slate-400 text-xs gap-2">
                                            <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ $event->venue->name }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $event->organizer->getAvatarUrl() }}" class="w-6 h-6 rounded-full border border-slate-700" alt="">
                                        <span class="text-[10px] font-medium text-slate-500 uppercase">{{ $event->organizer->name }}</span>
                                    </div>
                                    <a href="{{ route('events.show', $event->slug) }}" class="text-xs font-black text-indigo-400 hover:text-indigo-300 transition-colors group/link">
                                        DETAILS
                                        <svg class="inline-block h-3 w-3 transition-transform group-hover/link:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
