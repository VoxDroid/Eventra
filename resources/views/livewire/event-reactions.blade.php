<div class="flex flex-wrap items-center gap-3">
    @php
        $types = [
            'like' => ['icon' => '👍', 'label' => 'Like', 'color' => 'indigo'],
            'love' => ['icon' => '❤️', 'label' => 'Love', 'color' => 'red'],
            'laugh' => ['icon' => '😂', 'label' => 'Laugh', 'color' => 'amber'],
            'sad' => ['icon' => '😢', 'label' => 'Sad', 'color' => 'blue'],
            'angry' => ['icon' => '😡', 'label' => 'Angry', 'color' => 'orange']
        ];
    @endphp

    @foreach($types as $type => $data)
        <button wire:click="toggleReaction('{{ $type }}')" 
            class="group flex items-center gap-2 px-4 py-2 rounded-2xl border-2 transition-all duration-300 {{ in_array($type, $userReactions) ? 'bg-'.$data['color'].'-500/20 border-'.$data['color'].'-500 text-'.$data['color'].'-400 shadow-lg shadow-'.$data['color'].'-500/10' : 'bg-slate-800 border-slate-700 text-slate-400 hover:border-slate-500 hover:text-slate-200 hover:-translate-y-0.5 active:translate-y-0' }}">
            <span class="text-lg transition-transform group-hover:scale-125 duration-300">{{ $data['icon'] }}</span>
            @if(isset($reactions[$type]) && $reactions[$type] > 0)
                <span class="text-xs font-black tracking-tighter">{{ $reactions[$type] }}</span>
            @endif
            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 bg-slate-900 border border-slate-700 rounded-lg text-[10px] font-bold text-white opacity-0 group-hover:opacity-100 transition-all pointer-events-none uppercase tracking-widest whitespace-nowrap">
                {{ $data['label'] }}
            </span>
        </button>
    @endforeach

    <div class="ml-auto flex items-center gap-1.5 text-xs font-black text-slate-500 uppercase tracking-widest bg-slate-800/50 px-4 py-2 rounded-xl border border-slate-700/50">
        <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
        </svg>
        <span>Total Interactions: {{ array_sum($reactions) }}</span>
    </div>
</div>
