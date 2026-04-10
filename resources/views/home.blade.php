<x-app-layout>
    <!-- Hero Section -->
    <div class="relative isolate overflow-hidden">
        <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
            <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
        </div>

        <div class="mx-auto max-w-7xl px-6 pb-24 pt-10 sm:pb-32 lg:flex lg:px-8 lg:py-40">
            <div class="mx-auto max-w-2xl flex-shrink-0 lg:mx-0 lg:max-w-xl lg:pt-8">
                <div class="mt-24 sm:mt-32 lg:mt-16">
                    <a href="#" class="inline-flex space-x-6">
                        <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-sm font-semibold leading-6 text-indigo-400 ring-1 ring-inset ring-indigo-500/20">What's new</span>
                        <span class="inline-flex items-center space-x-2 text-sm font-medium leading-6 text-slate-300">
                            <span>Just shipped v1.0</span>
                            <svg class="h-5 w-5 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </a>
                </div>
                <h1 class="mt-10 text-4xl font-bold tracking-tight text-white sm:text-6xl font-display">
                    Connect, Explore, <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Experience</span>
                </h1>
                <p class="mt-6 text-lg leading-8 text-slate-300">
                    Discover local events, from tech meetups to art galleries. Eventra makes it easy to find and organize unforgettable experiences in your city.
                </p>
                <div class="mt-10 flex items-center gap-x-6">
                    <a href="{{ route('events.index') }}" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all hover:scale-105">
                        Browse Events
                    </a>
                    <a href="{{ route('events.create') }}" class="text-sm font-semibold leading-6 text-white hover:text-indigo-400 transition-colors">
                        Submit Event <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="mx-auto mt-16 flex max-w-2xl sm:mt-24 lg:ml-10 lg:mr-0 lg:mt-0 lg:max-w-none lg:flex-none xl:ml-32">
                <div class="max-w-3xl flex-none sm:max-w-5xl lg:max-w-none">
                    <div class="-m-2 rounded-xl bg-slate-900/50 p-2 ring-1 ring-inset ring-white/10 lg:-m-4 lg:rounded-2xl lg:p-4 backdrop-blur-sm">
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" alt="App screenshot" width="2432" height="1442" class="w-[76rem] rounded-md shadow-2xl ring-1 ring-white/10">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="bg-slate-900/30 border-y border-white/5 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-10 text-center lg:grid-cols-3">
                <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                    <dt class="text-base leading-7 text-slate-400 uppercase tracking-widest font-semibold">Events Hosted</dt>
                    <dd class="order-first text-3xl font-bold tracking-tight text-white font-display sm:text-5xl">{{ number_format($stats['events_count']) }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                    <dt class="text-base leading-7 text-slate-400 uppercase tracking-widest font-semibold">Active Users</dt>
                    <dd class="order-first text-3xl font-bold tracking-tight text-white font-display sm:text-5xl">{{ number_format($stats['users_count']) }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                    <dt class="text-base leading-7 text-slate-400 uppercase tracking-widest font-semibold">Verified Venues</dt>
                    <dd class="order-first text-3xl font-bold tracking-tight text-white font-display sm:text-5xl">{{ number_format($stats['venues_count']) }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Featured Events Section -->
    <div class="py-24 sm:py-32 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl lg:mx-0">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl font-display">Editor's Picks</h2>
                <p class="mt-2 text-lg leading-8 text-slate-400">Hand-picked experiences you shouldn't miss.</p>
            </div>

            @if($featuredEvents->isNotEmpty())
                <div class="mx-auto mt-16 grid w-full max-w-6xl grid-cols-[repeat(auto-fit,minmax(280px,360px))] justify-center gap-x-8 gap-y-20">
                    @foreach($featuredEvents as $event)
                    <article class="flex flex-col items-start group relative">
                        <div class="relative w-full aspect-[16/9] overflow-hidden rounded-2xl bg-slate-800">
                            <img src="{{ $event->getBannerUrl() }}" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-110 opacity-80 group-hover:opacity-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/20 to-transparent"></div>

                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center rounded-md bg-indigo-500/20 px-2.5 py-0.5 text-xs font-semibold text-indigo-400 ring-1 ring-inset ring-indigo-500/30 backdrop-blur-md">
                                    {{ $event->category->name }}
                                </span>
                            </div>
                        </div>

                        <div class="max-w-xl mt-6">
                            <div class="flex items-center gap-x-4 text-xs">
                                <time datetime="{{ $event->start_date }}" class="text-slate-500 font-semibold">{{ $event->start_date->format('M d, Y') }}</time>
                                <span class="text-slate-600">•</span>
                                <span class="text-slate-400 font-medium">{{ $event->venue->name }}</span>
                            </div>
                            <div class="group relative">
                                <h3 class="mt-3 text-xl font-bold leading-6 text-white group-hover:text-indigo-400 transition-colors tracking-tight">
                                    <a href="{{ route('events.show', $event->slug) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $event->title }}
                                    </a>
                                </h3>
                                <p class="mt-3 line-clamp-2 text-sm leading-6 text-slate-400">
                                    {{ Str::limit(strip_tags($event->content), 120) }}
                                </p>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            @else
                <div class="mt-16 rounded-3xl border border-white/10 bg-slate-900/50 p-10 text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Editor's Picks</p>
                    <h3 class="mt-3 text-2xl font-bold text-white">No featured events yet</h3>
                    <p class="mt-3 text-slate-400">Once organizers publish highlighted events, they will appear here.</p>
                    <div class="mt-6 flex items-center justify-center gap-4">
                        <a href="{{ route('events.index') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition-colors">
                            Browse all events
                        </a>
                        <a href="{{ route('events.create') }}" class="text-sm font-semibold text-slate-200 hover:text-indigo-300 transition-colors">
                            Submit the first featured event
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-slate-950 py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl font-display mb-12">Search by Category</h2>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(170px,210px))] justify-center gap-4">
                @forelse($categories as $category)
                    <a href="{{ route('events.index', ['category' => $category->id]) }}"
                       class="flex flex-col items-center justify-center p-6 rounded-2xl bg-slate-900 border border-white/5 hover:border-indigo-500/50 hover:bg-slate-800/50 transition-all group">
                        <div class="p-3 rounded-xl bg-slate-800 mb-4 group-hover:bg-indigo-500/20 transition-colors">
                            <svg class="h-6 w-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-white tracking-tight">{{ $category->name }}</span>
                        <span class="text-xs text-slate-500 mt-1">{{ $category->events_count }} Events</span>
                    </a>
                @empty
                    <div class="col-span-full rounded-3xl border border-white/10 bg-slate-900/60 p-8 text-center">
                        <h3 class="text-xl font-bold text-white">No categories available yet</h3>
                        <p class="mt-2 text-slate-400">Categories will appear here after setup or first content seeding.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Upcoming Events Grid -->
    <div class="py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex items-center justify-between mb-16">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl font-display">Upcoming Nearby</h2>
                    <p class="mt-2 text-lg text-slate-400">Check out what's happening soon.</p>
                </div>
                <a href="{{ route('events.index') }}" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition-colors">View all events &rarr;</a>
            </div>

            <div class="grid w-full grid-cols-[repeat(auto-fit,minmax(280px,360px))] justify-center gap-x-8 gap-y-12">
                @forelse($upcomingEvents as $event)
                    <div class="group relative bg-slate-900/40 rounded-3xl p-4 border border-white/5 hover:bg-slate-900 transition-all hover:scale-[1.02] duration-300">
                        <div class="aspect-[4/3] w-full relative rounded-2xl overflow-hidden mb-6">
                            <img src="{{ $event->getBannerUrl('thumb') }}" alt="" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between">
                                <span class="text-xs font-bold text-white px-2 py-1 rounded bg-slate-950/60 backdrop-blur-md border border-white/10 uppercase tracking-widest">
                                    {{ $event->category->name }}
                                </span>
                                <div class="flex -space-x-2">
                                    @foreach($event->attendees->take(3) as $attendee)
                                        <img class="h-6 w-6 rounded-full border-2 border-slate-900 bg-slate-800" src="{{ $attendee->user->getAvatarUrl() }}" alt="">
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="px-2">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="h-4 w-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-xs font-semibold text-slate-400">{{ $event->start_date->format('l, F d • H:i') }}</span>
                            </div>
                            <h4 class="text-lg font-bold text-white tracking-tight mb-2 group-hover:text-indigo-400 transition-colors">
                                <a href="{{ route('events.show', $event->slug) }}">
                                    <span class="absolute inset-0"></span>
                                    {{ $event->title }}
                                </a>
                            </h4>
                            <div class="flex items-center justify-between mt-6">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $event->venue->name }}
                                </div>
                                <span class="text-xs font-bold text-slate-300">{{ $event->attendees->count() }} registered</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl border border-white/10 bg-slate-900/60 p-10 text-center">
                        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Upcoming Nearby</p>
                        <h3 class="mt-3 text-2xl font-bold text-white">No upcoming events scheduled</h3>
                        <p class="mt-3 text-slate-400">Be the first to publish an event and bring this section to life.</p>
                        <div class="mt-6">
                            <a href="{{ route('events.create') }}" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition-colors">
                                Create an event
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative isolate mt-32 px-6 py-32 sm:mt-56 sm:py-40 lg:px-8 mb-24">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl font-display">Ready to organize your own event?</h2>
            <p class="mx-auto mt-6 max-w-xl text-lg leading-8 text-slate-300">
                Join our community of organizers and start creating memorable experiences for everyone.
            </p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
                <a href="{{ route('events.create') }}" class="rounded-xl bg-white px-8 py-4 text-sm font-bold text-slate-950 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-all hover:scale-105">
                    Start Organizing
                </a>
                <a href="{{ route('register') }}" class="text-sm font-bold leading-6 text-white hover:text-indigo-400 transition-colors">Create account <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
</x-app-layout>
