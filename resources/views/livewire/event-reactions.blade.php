<div class="flex flex-wrap items-center gap-2.5" x-data="{ animating: null }">
    @php
        $types = [
            'like' => [
                'icon' => '<svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.708c.954 0 1.815.422 2.396 1.1a3 3 0 01.3 3.654l-2.004 3.016A3 3 0 0116.904 19H8V10l3.172-3.172A4 4 0 0114 5.658V10zM8 10H4v9h4"></path></svg>',
                'label' => 'Like',
            ],
            'love' => [
                'icon' => '<svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>',
                'label' => 'Love',
            ],
            'fire' => [
                'icon' => '<svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.99 7.99 0 0120 13a7.99 7.99 0 01-2.343 5.657z"></path></svg>',
                'label' => 'Fire',
            ],
            'celebrate' => [
                'icon' => '<svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 19.5h15M7.5 16.5V19.5m9-3v3M8.25 9l1.5-1.5M15.75 9l-1.5-1.5M12 8.25V5.25M6.75 13.5h10.5l-1.5-3.75h-7.5l-1.5 3.75z"></path></svg>',
                'label' => 'Celebrate',
            ],
            'clap' => [
                'icon' => '<svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 15.536c-1.171 1.952-3.07 1.952-4.242 0-1.172-1.953-1.172-5.119 0-7.072 1.171-1.952 3.07-1.952 4.242 0M8 10.5h4m-4 3h4m9-1.5a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'label' => 'Clap',
            ],
        ];
    @endphp

    @foreach($types as $type => $data)
        @php $active = in_array($type, $userReactions, true); @endphp
        <button type="button"
            wire:click="toggleReaction('{{ $type }}')"
            @click="animating = '{{ $type }}'; setTimeout(() => animating = null, 400)"
            dusk="reaction-{{ $type }}"
            aria-label="{{ $data['label'] }}"
            aria-pressed="{{ $active ? 'true' : 'false' }}"
            class="group relative inline-flex items-center gap-2 px-3.5 py-2 rounded-sm border text-xs font-semibold transition-all cursor-pointer
                {{ $active
                    ? 'bg-[var(--ev-accent-soft)] border-[var(--ev-accent)] text-[var(--ev-accent)]'
                    : 'bg-[var(--ev-bg)] border-[var(--ev-border-control)] text-[var(--ev-ink-muted)] hover:border-[var(--ev-border-strong)] hover:text-[var(--ev-ink)] hover:bg-[var(--ev-surface)]' }}">

            <span :class="animating === '{{ $type }}' ? 'scale-125' : ''" class="transition-transform group-hover:scale-110">
                {!! $data['icon'] !!}
            </span>
            <span class="hidden sm:inline">{{ $data['label'] }}</span>

            @if(isset($reactions[$type]) && $reactions[$type] > 0)
                <span class="text-xs font-bold tracking-tight" dusk="reaction-count-{{ $type }}">{{ $reactions[$type] }}</span>
            @endif
        </button>
    @endforeach

    <div class="hidden sm:block h-6 w-px bg-[var(--ev-border)] mx-1" aria-hidden="true"></div>

    <div class="inline-flex items-center gap-2 text-xs font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider bg-[var(--ev-surface-subtle)] px-3 py-2 rounded-sm border border-[var(--ev-border)]">
        <span class="ev-live-dot" aria-hidden="true"></span>
        {{ array_sum($reactions) }} Total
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
        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-sm border border-[var(--ev-border-control)] text-xs font-semibold text-[var(--ev-ink)] bg-[var(--ev-bg)] hover:border-[var(--ev-border-strong)] hover:bg-[var(--ev-surface-subtle)] transition-colors cursor-pointer"
    >
        <svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.217 10.907a2.25 2.25 0 100-2.814m0 2.814l8.566 4.286m0 0a2.25 2.25 0 11-1.566 2.127m1.566-2.127a2.25 2.25 0 10-.686-4.378m-8.88 2.251a2.25 2.25 0 11.686-4.378" />
        </svg>
        <span x-show="!copied">Share</span>
        <span x-show="copied" x-cloak dusk="share-feedback">Link Copied</span>
    </button>
</div>
