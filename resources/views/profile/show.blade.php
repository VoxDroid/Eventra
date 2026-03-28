<x-layouts-app>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight text-white font-display">
            {{ $user->name }}'s Profile
        </h2>
    </x-slot>

    <div class="space-y-12">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-white font-display">Detailed Profile</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">Basic information about the member.</p>
                
                <div class="mt-6 flex items-center gap-x-4">
                    <img src="{{ $user->getAvatarUrl() }}" alt="" class="h-24 w-24 rounded-full bg-slate-800 object-cover ring-2 ring-indigo-500/50 p-0.5">
                    <div>
                        <h3 class="text-lg font-bold text-white tracking-tight">@ {{ $user->username }}</h3>
                        <p class="text-sm text-slate-400">Member since {{ $user->created_at->format('M Y') }}</p>
                    </div>
                </div>

                <div class="mt-8 space-y-4">
                    <div class="bg-slate-900/50 backdrop-blur-sm border border-white/5 rounded-xl p-6 shadow-xl">
                        <p class="text-sm font-medium text-slate-400 uppercase tracking-wider mb-2">Biography</p>
                        <p class="text-slate-200 leading-relaxed italic text-sm">
                            {{ $user->bio ?? 'No bio shared yet.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="col-span-full">
                        <h2 class="text-base font-semibold leading-7 text-white font-display">Submitted Events</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-400">Latest events organized by {{ $user->name }}.</p>
                    </div>

                    <div class="col-span-full grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($user->events as $event)
                            <div class="group relative bg-slate-900 border border-white/5 rounded-2xl overflow-hidden hover:border-indigo-500/50 transition-all duration-300">
                                <div class="aspect-[16/9] w-full bg-slate-800 overflow-hidden">
                                    <img src="{{ $event->getBannerUrl() }}" alt="" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="p-5">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="inline-flex items-center rounded-md bg-indigo-400/10 px-2 py-1 text-xs font-medium text-indigo-400 ring-1 ring-inset ring-indigo-400/30">
                                            {{ $event->category->name }}
                                        </span>
                                        <span class="text-xs text-slate-500">{{ $event->start_date->format('M d, Y') }}</span>
                                    </div>
                                    <h4 class="text-lg font-bold text-white leading-snug tracking-tight mb-2">
                                        <a href="{{ route('profile.show', $user->username) }}">
                                            <span class="absolute inset-0"></span>
                                            {{ $event->title }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        {{ $event->venue->name }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full flex flex-col items-center justify-center py-12 bg-slate-900/40 rounded-3xl border border-dashed border-white/10">
                                <svg class="mx-auto h-12 w-12 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                                </svg>
                                <h3 class="mt-4 text-sm font-semibold text-slate-300">No events yet</h3>
                                <p class="mt-1 text-sm text-slate-500">This user hasn't organized any events.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts-app>
