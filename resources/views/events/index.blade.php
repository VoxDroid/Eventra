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

    <div class="px-4 py-8">
        <livewire:event-search />
    </div>
</x-app-layout>
