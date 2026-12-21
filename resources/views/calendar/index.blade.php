<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <x-blender-icon name="calendar" class="w-10 h-10" />
            <h1 class="font-bold text-3xl text-[var(--ev-ink)] leading-tight">Event Calendar</h1>
        </div>
        <p class="text-[var(--ev-ink-muted)] mt-2">Browse upcoming events and manage your schedule visually.</p>
    </x-slot>

    <div class="py-2"
            x-data="{
                selectedEvent: null,
                allowPreview: @js(auth()->check()),
                previousFocus: null,
                openPreview(detail) {
                    if (!this.allowPreview) return;
                    this.previousFocus = document.activeElement;
                    this.selectedEvent = detail;
                    this.$nextTick(() => this.$refs.calendarPreviewClose?.focus());
                },
                closePreview() {
                    this.selectedEvent = null;
                    const prev = this.previousFocus;
                    this.previousFocus = null;
                    this.$nextTick(() => prev?.focus?.());
                },
                trapFocus(e) {
                    const focusables = [...this.$refs.calendarPreviewPanel.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex=\'-1\'])')];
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
            }"
            @calendar-event-click.window="openPreview($event.detail)">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar: Legend & Info -->
            <div class="lg:col-span-1 space-y-6 order-2 lg:order-1">
                <div class="bg-[var(--ev-surface)] rounded-sm p-6 border border-[var(--ev-border)]  sticky top-24">
                    <h3 class="text-sm font-bold text-[var(--ev-ink)] uppercase tracking-widest mb-6">Legend</h3>
                    <div class="space-y-4">
                        @foreach ($categories as $category)
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-[2px] " style="background-color: {{ $category->color_code ?? 'var(--ev-accent)' }}"></span>
                                <span class="text-sm text-[var(--ev-ink-muted)] font-medium">{{ $category->name }}</span>
                            </div>
                        @endforeach
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-[2px] bg-slate-400"></span>
                            <span class="text-sm text-[var(--ev-ink-muted)] font-medium">Pending (Organizational)</span>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-[var(--ev-border)]">
                        @auth
                            <p class="text-xs text-[var(--ev-ink-faint)] leading-relaxed italic">
                                Click on any event in the calendar to view quick details and follow the link to the full event page.
                            </p>
                        @else
                            <p class="text-xs text-[var(--ev-ink-faint)] leading-relaxed italic">
                                As a guest, clicking an event opens its full details page directly.
                            </p>
                        @endauth
                        <a href="{{ route('calendar.feed') }}" class="mt-4 w-full inline-flex items-center justify-center px-3 py-2 rounded-sm border border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-[11px] font-bold uppercase tracking-wider text-[var(--ev-ink)] hover:border-[var(--ev-border-strong)] transition-colors">
                            <x-blender-icon name="export" class="w-4 h-4 mr-1.5" /> Subscribe (.ICS Feed)
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Calendar -->
            <div class="lg:col-span-3 order-1 lg:order-2">
                <div class="bg-[var(--ev-surface)] rounded-sm p-6 border border-[var(--ev-border)]  shadow-none min-h-[700px]">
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
        <div x-show="allowPreview && selectedEvent" x-cloak
             role="dialog" aria-modal="true" aria-labelledby="calendar-modal-title"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="if (selectedEvent) closePreview()" @keydown.tab="if (selectedEvent) trapFocus($event)">

            <div x-ref="calendarPreviewPanel" @click.away="closePreview()"
                 class="bg-[var(--ev-surface)] w-full max-w-lg rounded-sm border border-[var(--ev-border)] shadow-none overflow-hidden"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-[2px] bg-[var(--ev-surface-subtle)] border border-[var(--ev-border)] text-[var(--ev-ink)] text-[11px] font-bold uppercase tracking-wider">
                            <span class="w-2.5 h-2.5 rounded-[2px] shrink-0" :style="{ backgroundColor: selectedEvent?.backgroundColor || 'var(--ev-accent)' }" aria-hidden="true"></span>
                            <span x-text="selectedEvent?.extendedProps?.category"></span>
                        </span>
                        <button type="button" x-ref="calendarPreviewClose" aria-label="Close event preview" @click="closePreview()" class="text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] transition-colors cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <h3 id="calendar-modal-title" class="text-2xl font-bold text-[var(--ev-ink)] mb-2" x-text="selectedEvent?.title"></h3>
                    <div class="flex items-center gap-2 text-[var(--ev-ink-muted)] text-sm mb-6">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <span x-text="selectedEvent?.extendedProps?.venue"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-[var(--ev-surface-subtle)] rounded-sm p-4 border border-[var(--ev-border)]">
                            <span class="text-[11px] text-[var(--ev-ink-faint)] uppercase font-bold block mb-1">Start Time</span>
                            <span class="text-sm font-medium text-[var(--ev-ink)]" x-text="selectedEvent ? new Date(selectedEvent.start).toLocaleString() : ''"></span>
                        </div>
                        <div class="bg-[var(--ev-surface-subtle)] rounded-sm p-4 border border-[var(--ev-border)]">
                            <span class="text-[11px] text-[var(--ev-ink-faint)] uppercase font-bold block mb-1">Organizer</span>
                            <span class="text-sm font-medium text-[var(--ev-ink)]" x-text="selectedEvent?.extendedProps?.organizer"></span>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a :href="selectedEvent?.url" class="grow bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] text-center py-3 rounded-sm font-bold transition-colors">
                            View Full Details
                        </a>
                        <button type="button" @click="closePreview()" class="px-6 py-3 rounded-sm font-bold text-[var(--ev-ink-muted)] border border-[var(--ev-border)] hover:bg-[var(--ev-surface-subtle)] transition-all text-sm cursor-pointer">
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

</x-app-layout>
