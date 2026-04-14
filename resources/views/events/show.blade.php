<x-app-layout>
    <div class="max-w-7xl mx-auto">
        {{-- Banner & Header --}}
        <div dusk="event-banner" class="relative h-[400px] md:h-[500px] rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
            @if($event->hasMedia('banner'))
                <img src="{{ $event->getFirstMediaUrl('banner') }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-slate-900 flex items-center justify-center text-slate-800 text-9xl font-black uppercase">
                    {{ Str::limit($event->title, 2, '') }}
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

            <div class="absolute bottom-8 left-8 right-8">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-4 py-1.5 rounded-full bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest shadow-lg">
                        {{ $event->category->name }}
                    </span>
                    <span class="px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest border border-white/5">
                        {{ $event->venue->name }}
                    </span>
                </div>
                <h1 dusk="event-title" class="text-4xl md:text-6xl font-extrabold text-white tracking-tight drop-shadow-2xl">{{ $event->title }}</h1>
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-12">
                <section class="prose prose-invert prose-indigo max-w-none">
                    <h2 class="text-2xl font-bold text-white mb-6 border-l-4 border-indigo-500 pl-4">About the Event</h2>
                    {!! Str::markdown($event->content ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                </section>

                {{-- Livewire Components Placeholders --}}
                <div class="bg-slate-900/50 rounded-3xl border border-slate-800 p-8 space-y-8">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-8 shadow-xl space-y-6 sticky top-24">
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-2xl bg-indigo-500/10 text-indigo-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div dusk="event-date-time">
                                <h3 class="text-sm font-black text-slate-500 uppercase tracking-widest">Date & Time</h3>
                                <p class="text-white font-semibold">{{ $event->start_date->format('M d, Y') }}</p>
                                <p class="text-slate-400 text-xs">{{ $event->start_date->format('h:ia') }} - {{ $event->end_date->format('h:ia') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-2xl bg-indigo-500/10 text-indigo-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div dusk="event-venue">
                                <h3 class="text-sm font-black text-slate-500 uppercase tracking-widest">Location</h3>
                                <p class="text-white font-semibold">{{ $event->venue->name }}</p>
                                <p class="text-slate-400 text-xs">{{ $event->venue->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 rounded-2xl bg-indigo-500/10 text-indigo-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-slate-500 uppercase tracking-widest">Attendance</h3>
                                <p class="text-white font-semibold">{{ $event->attendees()->count() }} Registered</p>
                                @if($event->capacity > 0)
                                    <p class="text-slate-400 text-xs">{{ $event->capacity - $event->attendees()->count() }} spots left (Max: {{ $event->capacity }})</p>
                                @else
                                    <p class="text-slate-400 text-xs">Unlimited capacity</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-800">
                        <div class="flex items-center gap-4 mb-6">
                            <img src="{{ $event->organizer->getAvatarUrl() }}" class="w-12 h-12 rounded-2xl border border-slate-700 shadow-md" alt="">
                            <div dusk="event-organizer">
                                <h3 class="text-sm font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Organizer</h3>
                                <p class="text-white font-bold">{{ $event->organizer->name }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-indigo-500/20 bg-indigo-500/10 p-5 text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.25em] text-indigo-300">Attendance</p>
                            <p class="mt-2 text-sm font-semibold text-white">Attendance is coordinated by event organizers.</p>
                            <p class="mt-1 text-xs text-slate-300">Self-registration is no longer available on this page.</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Similar Events Section --}}
        @if($similarEvents->isNotEmpty())
            <div class="mt-20 py-12 border-t border-slate-800">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-3xl font-black text-white">More in <span class="text-indigo-500">{{ $event->category->name }}</span></h2>
                    <a href="{{ route('events.index', ['category' => $event->category_id]) }}" class="text-sm font-bold text-slate-400 hover:text-white transition-colors flex items-center gap-2 group">
                        View All
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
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
