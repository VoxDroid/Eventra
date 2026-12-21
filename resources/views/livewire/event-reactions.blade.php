<div class="flex flex-wrap items-center gap-4" x-data="{ animating: null }">
    @php
        $types = [
            'like' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 10h4.708c.954 0 1.815.422 2.396 1.1a3 3 0 01.3 3.654l-2.004 3.016A3 3 0 0116.904 19H8V10l3.172-3.172A4 4 0 0114 5.658V10zM8 10H4v9h4"></path></svg>',
                'label' => 'Like',
                'color' => 'indigo',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--indigo-500-rgb),0.1)]'
            ],
            'love' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>',
                'label' => 'Love',
                'color' => 'rose',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--rose-500-rgb),0.1)]'
            ],
            'heart' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12.001 4.529c2.349-2.109 5.979-1.962 8.152.343 2.266 2.406 2.2 6.214-.2 8.54l-7.952 7.652-7.952-7.652c-2.4-2.326-2.466-6.134-.2-8.54 2.173-2.305 5.803-2.452 8.152-.343z"></path></svg>',
                'label' => 'Heart',
                'color' => 'pink',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--pink-500-rgb),0.1)]'
            ],
            'fire' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.99 7.99 0 0120 13a7.99 7.99 0 01-2.343 5.657z"></path></svg>',
                'label' => 'Fire',
                'color' => 'amber',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--amber-500-rgb),0.1)]'
            ],
            'celebrate' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 19.5h15M7.5 16.5V19.5m9-3v3M8.25 9l1.5-1.5M15.75 9l-1.5-1.5M12 8.25V5.25M6.75 13.5h10.5l-1.5-3.75h-7.5l-1.5 3.75z"></path></svg>',
                'label' => 'Celebrate',
                'color' => 'sky',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--sky-500-rgb),0.1)]'
            ],
            'clap' => [
                'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.121 15.536c-1.171 1.952-3.07 1.952-4.242 0-1.172-1.953-1.172-5.119 0-7.072 1.171-1.952 3.07-1.952 4.242 0M8 10.5h4m-4 3h4m9-1.5a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'label' => 'Clap',
                'color' => 'emerald',
                'shadow' => 'shadow-[0_0_20px_rgba(var(--emerald-500-rgb),0.1)]'
            ],
        ];
    @endphp

    @foreach($types as $type => $data)
        <button wire:click="toggleReaction('{{ $type }}')"
            @click="animating = '{{ $type }}'; setTimeout(() => animating = null, 500)"
            dusk="reaction-{{ $type }}"
            class="group relative flex items-center gap-2.5 px-5 py-2.5 rounded-sm border-2 transition-all duration-300
                {{ in_array($type, $userReactions)
                    ? 'bg-'.$data['color'].'-500/20 border-'.$data['color'].'-500/50 text-'.$data['color'].'-400 ' . $data['shadow']
                    : 'bg-[var(--ev-bg)] border-[var(--ev-border)] text-[var(--ev-ink-faint)] hover:border-[var(--ev-border-strong)] hover:text-[var(--ev-ink)] hover:bg-[var(--ev-surface)]' }}">

            <div :class="animating === '{{ $type }}' ? 'animate-bounce' : ''" class="transition-transform group-hover:scale-110">
                {!! $data['icon'] !!}
            </div>

            @if(isset($reactions[$type]) && $reactions[$type] > 0)
                <span class="text-sm font-black tracking-tight" dusk="reaction-count-{{ $type }}">{{ $reactions[$type] }}</span>
            @endif

            <span class="absolute -top-10 left-1/2 -translate-x-1/2 px-2 py-1 bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)] rounded-lg text-[10px] font-black text-[var(--ev-ink)] opacity-0 group-hover:opacity-100 transition-all pointer-events-none uppercase tracking-widest whitespace-nowrap shadow-2xl">
                {{ $data['label'] }}
            </span>
        </button>
    @endforeach

    <div class="h-8 w-px bg-[var(--ev-surface-subtle)] mx-2"></div>

    <div class="flex items-center gap-2 text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] bg-[var(--ev-surface-subtle)] px-4 py-2 rounded-sm border border-[var(--ev-border)]">
        <span class="w-1.5 h-1.5 rounded-full bg-[var(--ev-accent)] animate-pulse"></span>
        {{ array_sum($reactions) }} Total Interactions
    </div>

    <button
        type="button"
        dusk="share-event-button"
        x-data="{ copied: false }"
        @click="
            const url = window.location.href;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url);
            } else {
                const temp = document.createElement('textarea');
                temp.value = url;
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild(temp);
                temp.focus();
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }
            copied = true;
            setTimeout(() => copied = false, 2000);
        "
        class="group relative flex items-center gap-2.5 px-5 py-2.5 rounded-sm border-2 border-[var(--ev-border)] text-[var(--ev-ink-faint)] bg-[var(--ev-bg)] hover:border-[var(--ev-accent)] hover:text-[var(--ev-ink)] hover:bg-[var(--ev-accent-hover)]/10 transition-all duration-300"
    >
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7.217 10.907a2.25 2.25 0 100-2.814m0 2.814l8.566 4.286m0 0a2.25 2.25 0 11-1.566 2.127m1.566-2.127a2.25 2.25 0 10-.686-4.378m-8.88 2.251a2.25 2.25 0 11.686-4.378" />
        </svg>
        <span x-show="!copied">Share</span>
        <span x-show="copied" dusk="share-feedback">Link Copied</span>
    </button>
</div>
