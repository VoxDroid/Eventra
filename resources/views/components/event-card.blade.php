@props(['event'])

<div {{ $attributes->merge(['class' => 'group bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-lg hover:shadow-indigo-500/10 hover:border-indigo-500/30 transition-all flex flex-col hover:-translate-y-1 duration-300']) }}>
    {{-- Banner --}}
    <div class="relative h-48 overflow-hidden bg-slate-800">
        @if($event->hasMedia('banner'))
            <img src="{{ $event->getFirstMediaUrl('banner', 'thumb') }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform group-hover:scale-110 duration-500">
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
