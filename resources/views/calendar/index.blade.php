<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-white leading-tight font-display">
            Event Calendar
        </h2>
        <p class="text-slate-400 mt-2">Browse upcoming events and manage your schedule visually.</p>
    </x-slot>

    <div class="py-2"
            x-data="{ selectedEvent: null, allowPreview: @js(auth()->check()) }"
            @calendar-event-click.window="if (allowPreview) { selectedEvent = $event.detail }">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar: Legend & Info -->
            <div class="lg:col-span-1 space-y-6 order-2 lg:order-1">
                <div class="bg-slate-900/50 rounded-2xl p-6 border border-white/5 backdrop-blur-sm sticky top-24">
                    <h3 class="text-sm font-bold text-white uppercase tracking-widest mb-6">Legend</h3>
                    <div class="space-y-4">
                        @foreach ($categories as $category)
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full shadow-glow" style="background-color: {{ $category->color_code ?? '#6366f1' }}"></span>
                                <span class="text-sm text-slate-300 font-medium">{{ $category->name }}</span>
                            </div>
                        @endforeach
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-slate-400"></span>
                            <span class="text-sm text-slate-400 font-medium">Pending (Organizational)</span>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-white/5">
                        @auth
                            <p class="text-xs text-slate-500 leading-relaxed italic">
                                Click on any event in the calendar to view quick details and follow the link to the full event page.
                            </p>
                        @else
                            <p class="text-xs text-slate-500 leading-relaxed italic">
                                As a guest, clicking an event opens its full details page directly.
                            </p>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Main Calendar -->
            <div class="lg:col-span-3 order-1 lg:order-2">
                <div class="bg-slate-900/50 rounded-3xl p-6 border border-white/5 backdrop-blur-sm shadow-xl min-h-[700px]">
                    <div
                        id="calendar"
                        class="calendar-container"
                        data-events-url="{{ route('calendar.events') }}"
                        data-preview-mode="{{ auth()->check() ? 'modal' : 'redirect' }}"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Event Preview Modal (Alpine.js) -->
        @auth
        <div x-show="allowPreview && selectedEvent"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="selectedEvent = null">

            <div @click.away="selectedEvent = null"
                 class="bg-slate-900 w-full max-w-lg rounded-3xl border border-white/10 shadow-2xl overflow-hidden"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                              :style="{ backgroundColor: selectedEvent?.backgroundColor + '20', color: selectedEvent?.backgroundColor }"
                              x-text="selectedEvent?.extendedProps?.category"></span>
                        <button @click="selectedEvent = null" class="text-slate-500 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" x-text="selectedEvent?.title"></h3>
                    <div class="flex items-center gap-2 text-slate-400 text-sm mb-6">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <span x-text="selectedEvent?.extendedProps?.venue"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <span class="text-[10px] text-slate-500 uppercase font-bold block mb-1">Start Time</span>
                            <span class="text-sm font-medium text-white" x-text="selectedEvent ? new Date(selectedEvent.start).toLocaleString() : ''"></span>
                        </div>
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <span class="text-[10px] text-slate-500 uppercase font-bold block mb-1">Organizer</span>
                            <span class="text-sm font-medium text-white" x-text="selectedEvent?.extendedProps?.organizer"></span>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a :href="selectedEvent?.url" class="flex-grow btn-press bg-indigo-600 hover:bg-indigo-500 text-white text-center py-3 rounded-xl font-bold transition-all shadow-glow">
                            View Full Details
                        </a>
                        <button @click="selectedEvent = null" class="px-6 py-3 rounded-xl font-bold text-slate-300 border border-white/5 hover:bg-white/5 transition-all text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endauth
    </div>

    @push('scripts')
        @vite(['resources/js/calendar.js'])
    @endpush

    <style>
        .calendar-container {
            --fc-border-color: rgba(255, 255, 255, 0.05);
            --fc-page-bg-color: transparent;
            --fc-today-bg-color: rgba(99, 102, 241, 0.1);
            --fc-event-border-color: transparent;
            --fc-list-event-hover-bg-color: rgba(255, 255, 255, 0.05);
            --fc-button-bg-color: rgba(255, 255, 255, 0.05);
            --fc-button-border-color: rgba(255, 255, 255, 0.1);
            --fc-button-hover-bg-color: rgba(99, 102, 241, 0.8);
            --fc-button-hover-border-color: #6366f1;
            --fc-button-active-bg-color: #6366f1;
            --fc-button-active-border-color: #6366f1;
        }

        .fc-theme-standard td, .fc-theme-standard th {
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .fc .fc-toolbar-title {
            @apply text-xl font-bold text-white font-display;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
             @apply bg-indigo-600 border-indigo-600;
        }

        .fc .fc-event {
            @apply rounded-md px-1 py-0.5 text-xs font-semibold cursor-pointer border-none shadow-sm transition-transform hover:scale-[1.02];
        }

        .fc .fc-col-header-cell-cushion {
            @apply text-slate-400 text-sm font-medium py-3;
        }

        .fc .fc-daygrid-day-number {
            @apply text-slate-500 text-xs p-2;
        }

        .fc-day-today .fc-daygrid-day-number {
            @apply text-indigo-400 font-bold;
        }

        .fc .fc-list-day-text, .fc .fc-list-day-side-text {
            @apply text-white font-bold;
        }

        .fc .fc-list-event-title a {
            @apply text-slate-300;
        }
    </style>
</x-app-layout>
