<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h1 class="text-3xl font-extrabold text-[var(--ev-ink)] tracking-tight">Discover Events</h1>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('events.create') }}" class="group flex items-center gap-2 rounded-sm bg-[var(--ev-accent-btn)] text-white px-5 py-2.5 text-sm font-bold shadow-none  hover:bg-[var(--ev-accent-btn-hover)] transition-all hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="h-5 w-5 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Submit Event
                    </a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="px-4 py-8">
        <livewire:event-search />
    </div>
</x-app-layout>
