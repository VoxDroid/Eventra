<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h1 class="text-3xl font-extrabold text-[var(--ev-ink)] tracking-tight">Event Calendar</h1>
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-4 px-4 py-2 bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)]">
                    <span class="text-[11px] font-black text-[var(--ev-ink-faint)] uppercase tracking-widest">Legend:</span>
                    @foreach($categories as $category)
                        <div class="flex items-center gap-1.5">
                            <div class="w-2.5 h-2.5 rounded-[2px]" style="background-color: {{ $category->color_code }}"></div>
                            <span class="text-[11px] font-bold text-[var(--ev-ink-muted)] uppercase">{{ $category->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4" x-data="{
        selectedEvent: null,
        showModal: false,
        previousFocus: null,
        openEventModal(event) {
            this.previousFocus = document.activeElement;
            this.selectedEvent = event;
            this.showModal = true;
            this.$nextTick(() => this.$refs.calendarModalClose?.focus());
        },
        closeEventModal() {
            this.showModal = false;
            const prev = this.previousFocus;
            this.previousFocus = null;
            this.$nextTick(() => prev?.focus?.());
        },
        trapFocus(e) {
            const focusables = [...this.$refs.calendarModalPanel.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex=\'-1\'])')];
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }">
        <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] p-6 shadow-none overflow-hidden calendar-container">
            <div id="calendar" class="text-[var(--ev-ink)]"></div>
        </div>

        {{-- Event Preview Modal (Alpine.js) --}}
        <div x-show="showModal"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[var(--ev-bg)] "
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             role="dialog" aria-modal="true" aria-labelledby="calendar-modal-title"
             @keydown.escape.window="if (showModal) closeEventModal()" @keydown.tab="if (showModal) trapFocus($event)"
             style="display: none;">

            <div x-ref="calendarModalPanel" @click.away="closeEventModal()"
                 class="bg-[var(--ev-surface)] border border-[var(--ev-border)] rounded-sm w-full max-w-lg overflow-hidden shadow-none transform transition-all"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100">

                <template x-if="selectedEvent">
                    <div>
                        {{-- Modal Header/Banner --}}
                        <div class="h-48 bg-[var(--ev-surface-subtle)] relative flex items-center justify-center overflow-hidden">
                            <img :src="selectedEvent.extendedProps.banner || '/images/icons/calendar.png'"
                                :alt="selectedEvent.title || 'Event preview'"
                                :class="selectedEvent.extendedProps.banner ? 'w-full h-full object-cover' : 'ev-icon-2d w-20 h-20 object-contain'">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-[2px] bg-[var(--ev-accent-btn)] text-white text-[11px] font-black uppercase" x-text="selectedEvent.extendedProps.category"></span>
                            </div>
                            <button type="button" x-ref="calendarModalClose" aria-label="Close event preview" @click="closeEventModal()" class="absolute top-4 right-4 p-2 bg-[var(--ev-bg)] hover:bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)] rounded-sm text-[var(--ev-ink)] transition-colors cursor-pointer">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        {{-- Modal Content --}}
                        <div class="p-8">
                            <h3 id="calendar-modal-title" class="text-2xl font-black text-[var(--ev-ink)] mb-4" x-text="selectedEvent.title"></h3>

                            <div class="space-y-3 mb-8">
                                <div class="flex items-center gap-3 text-[var(--ev-ink-muted)] text-sm">
                                    <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span x-text="new Date(selectedEvent.start).toLocaleString()"></span>
                                </div>
                                <div class="flex items-center gap-3 text-[var(--ev-ink-muted)] text-sm">
                                    <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span x-text="selectedEvent.extendedProps.venue"></span>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <a :href="selectedEvent.url" class="flex-1 bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] font-bold py-3 rounded-sm text-center transition-all">
                                    View Details
                                </a>
                                <button type="button" @click="closeEventModal()" class="px-6 py-3 bg-[var(--ev-surface-subtle)] hover:bg-[var(--ev-border)] text-[var(--ev-ink)] font-bold rounded-sm transition-all cursor-pointer">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('styles')
        
    @endpush

    @push('scripts')
        @vite(['resources/js/calendar.js'])
    @endpush
</x-app-layout>
