<div id="event-submission-wizard">
    <x-slot:header>
        <h2 class="text-3xl font-black text-[var(--ev-ink)] tracking-tight">Submit Your Event</h2>
    </x-slot:header>

    <div class="max-w-4xl mx-auto px-4 py-8" x-data="{ currentStep: @entangle('currentStep') }">
    {{-- Progress Bar --}}
    <div class="mb-12">
        <div class="relative">
            <div class="absolute left-5 right-5 top-5 h-0.5 bg-[var(--ev-surface-subtle)]"></div>
            <div
                class="absolute left-5 top-5 h-0.5 bg-[var(--ev-accent)] transition-all duration-500"
                :style="'width: calc(' + (((currentStep - 1) / 3) * 100) + '% - ' + (((currentStep - 1) / 3) * 2.5) + 'rem)'"
            ></div>

            <div class="grid grid-cols-4 gap-2 relative">
                @foreach(['Basic Info', 'Time & Location', 'Banner & Capacity', 'Finish'] as $step => $label)
                    <div class="flex flex-col items-center text-center">
                        <div class="w-10 h-10 rounded-sm flex items-center justify-center border-2 transition-all duration-500 shadow-none
                            {{ $currentStep > $step + 1 ? 'bg-[var(--ev-accent-btn)] text-white border-[var(--ev-accent)]' : ($currentStep == $step + 1 ? 'bg-[var(--ev-surface)] border-[var(--ev-accent)] text-[var(--ev-accent)] ring-4 ring-[var(--ev-accent)]/20' : 'bg-[var(--ev-surface)] border-[var(--ev-border)] text-[var(--ev-ink-faint)]') }}">
                            @if ($currentStep > $step + 1)
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            @else
                                <span class="font-bold">{{ $step + 1 }}</span>
                            @endif
                        </div>
                        <span class="mt-3 text-[11px] md:text-xs font-bold uppercase tracking-widest {{ $currentStep >= $step + 1 ? 'text-[var(--ev-accent)]' : 'text-[var(--ev-ink-faint)]' }}">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Form Container --}}
    <div class="bg-[var(--ev-surface)] rounded-sm border border-[var(--ev-border)] shadow-none overflow-hidden ">
        <form wire:submit.prevent="submit">
            {{-- Step 1: Basic Info --}}
            <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-8 md:p-12 space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-black text-[var(--ev-ink)] tracking-tight">Tell us about your event.</h2>
                        <p class="text-[var(--ev-ink-muted)]">Start with the basics. You can always edit these later.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-8">
                        <div class="space-y-2 group">
                            <label for="title" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider group-focus-within:text-[var(--ev-accent)] transition-colors">Event Title</label>
                            <input type="text" id="title" wire:model.blur="title" autofocus
                                class="w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm px-5 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all placeholder:text-[var(--ev-ink-faint)] border-2"
                                placeholder="e.g., Grand Alumni Homecoming 2026" @error('title') aria-invalid="true" aria-describedby="error-title" @enderror>
                            @error('title') <span role="alert" id="error-title" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="category_id" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">Category</label>
                                <select id="category_id" wire:model="category_id"
                                    class="w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm px-5 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2 appearance-none" @error('category_id') aria-invalid="true" aria-describedby="error-category_id" @enderror>
                                    <option value="">Select a Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span role="alert" id="error-category_id" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="slug" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">URL Slug</label>
                                <div class="flex items-center bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm px-5 py-4 text-[var(--ev-ink-faint)] border-2 italic text-sm">
                                    <span>/events/</span>
                                    <span class="text-[var(--ev-accent)] font-semibold">{{ $slug ?: '...' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="description" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">Detailed Description</label>
                            <textarea id="description" wire:model="description" rows="6"
                                class="w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm px-5 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all placeholder:text-[var(--ev-ink-faint)] border-2"
                                placeholder="Describe your event in detail..." @error('description') aria-invalid="true" aria-describedby="error-description" @enderror></textarea>
                            @error('description') <span role="alert" id="error-description" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 2: Time & Location --}}
            <div x-show="currentStep === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-8 md:p-12 space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-black text-[var(--ev-ink)] tracking-tight">When & Where?</h2>
                        <p class="text-[var(--ev-ink-muted)]">Pick a venue and schedule your event.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="start_date_picker" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">Start Date & Time</label>

                            <input type="hidden" id="start_date" wire:model.live="start_date">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                    </span>
                                    <input type="date" id="start_date_picker" aria-label="Start date" wire:model.live="start_date_date" @error('start_date') aria-invalid="true" aria-describedby="error-start_date" @enderror
                                        class="wizard-date-input w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm pl-12 pr-4 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2">
                                </div>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <select id="start_time_picker" aria-label="Start time" wire:model.live="start_date_time"
                                        class="wizard-time-input w-full appearance-none bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm pl-12 pr-10 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2">
                                        <option value="">Select time</option>
                                        @foreach($timeOptions as $timeValue => $timeLabel)
                                            <option value="{{ $timeValue }}">{{ $timeLabel }}</option>
                                        @endforeach
                                    </select>
                                    <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            @error('start_date') <span role="alert" id="error-start_date" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="end_date_picker" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">End Date & Time</label>

                            <input type="hidden" id="end_date" wire:model.live="end_date">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                    </span>
                                    <input type="date" id="end_date_picker" aria-label="End date" wire:model.live="end_date_date" @error('end_date') aria-invalid="true" aria-describedby="error-end_date" @enderror
                                        class="wizard-date-input w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm pl-12 pr-4 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2">
                                </div>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <select id="end_time_picker" aria-label="End time" wire:model.live="end_date_time"
                                        class="wizard-time-input w-full appearance-none bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm pl-12 pr-10 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2">
                                        <option value="">Select time</option>
                                        @foreach($timeOptions as $timeValue => $timeLabel)
                                            <option value="{{ $timeValue }}">{{ $timeLabel }}</option>
                                        @endforeach
                                    </select>
                                    <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            @error('end_date') <span role="alert" id="error-end_date" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label for="venue_id" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">Select Venue</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                </span>
                                <select id="venue_id" wire:model.live="venue_id"
                                    class="w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm pl-12 pr-10 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2 appearance-none" @error('venue_id') aria-invalid="true" aria-describedby="error-venue_id" @enderror>
                                    <option value="">Choose a Venue</option>
                                    @foreach($venues as $venue)
                                        <option value="{{ $venue->id }}">{{ $venue->name }} (Capacity: {{ $venue->capacity }})</option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[var(--ev-ink)]/90">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </div>
                            @error('venue_id') <span role="alert" id="error-venue_id" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        @if($hasConflict)
                            <div class="bg-amber-500/10 border border-amber-500/20 rounded-sm p-5 flex items-start gap-4">
                                <svg class="h-6 w-6 text-[var(--ev-warning)] mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.34c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                                </svg>
                                <div>
                                    <h4 class="text-[var(--ev-warning)] font-bold uppercase tracking-widest text-xs">Venue Conflict Warning</h4>
                                    <p class="text-sm text-[var(--ev-warning)] mt-1 italic">This venue might be busy during your selected time. You can still proceed, but an administrator will need to manually resolve the conflict.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Step 3: Banner & Capacity --}}
            <div x-show="currentStep === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-8 md:p-12 space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-black text-[var(--ev-ink)] tracking-tight">Final Details.</h2>
                        <p class="text-[var(--ev-ink-muted)]">Add a banner image and set the attendee limit.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="group">
                            <label class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider mb-4">Event Banner</label>
                            <label class="relative flex flex-col items-center justify-center h-64 border-2 border-[var(--ev-border)] border-dashed rounded-sm bg-[var(--ev-bg)] hover:bg-[var(--ev-bg)] hover:border-[var(--ev-accent)] transition-all cursor-pointer group overflow-hidden">
                                <input type="file" wire:model="banner" class="sr-only" @error('banner') aria-invalid="true" aria-describedby="error-banner" @enderror>

                                @if($banner && $banner->isPreviewable())
                                    <img src="{{ $banner->temporaryUrl() }}" alt="Uploaded event banner preview" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-[var(--ev-bg)] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span class="text-[var(--ev-ink)] font-bold uppercase tracking-widest text-xs">Change Image</span>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="p-4 rounded-sm bg-[var(--ev-surface-subtle)] text-[var(--ev-accent)] group-hover:bg-[var(--ev-accent-soft)] transition-colors">
                                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-[var(--ev-ink-muted)] font-medium">Click to upload or drag & drop</p>
                                        <p class="text-[11px] text-[var(--ev-ink-faint)] uppercase tracking-widest">PNG, JPG, WEBP (Max 10MB)</p>
                                    </div>
                                @endif
                            </label>
                            @error('banner') <span role="alert" id="error-banner" class="text-[var(--ev-danger)] text-xs font-semibold mt-2 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="max_attendees" class="block text-sm font-bold text-[var(--ev-ink-muted)] uppercase tracking-wider">Attendee Limit</label>
                            <div class="relative">
                                <input type="number" id="max_attendees" wire:model="max_attendees"
                                    class="w-full bg-[var(--ev-bg)] border-[var(--ev-border)] rounded-sm px-5 py-4 text-[var(--ev-ink)] focus:ring-2 focus:ring-[var(--ev-accent)] focus:border-[var(--ev-accent)] transition-all border-2"
                                    placeholder="e.g., 100" @error('max_attendees') aria-invalid="true" aria-describedby="error-max_attendees" @enderror>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 text-[11px] font-black uppercase text-[var(--ev-ink-faint)] tracking-widest">People</div>
                            </div>
                            <p class="text-xs text-[var(--ev-ink-faint)] italic mt-1">Use 0 for no limit.</p>
                            @error('max_attendees') <span role="alert" id="error-max_attendees" class="text-[var(--ev-danger)] text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 4: Review --}}
            <div x-show="currentStep === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-8 md:p-12 space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-black text-[var(--ev-ink)] tracking-tight">Review & Submit.</h2>
                        <p class="text-[var(--ev-ink-muted)]">Everything looks good? Submit your event for review.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 h-full">
                        <div class="relative rounded-sm overflow-hidden aspect-video shadow-none bg-[var(--ev-bg)]">
                            @if($banner && $banner->isPreviewable())
                                <img src="{{ $banner->temporaryUrl() }}" alt="Uploaded event banner preview" class="w-full h-full object-cover text-[var(--ev-ink)]">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-[var(--ev-surface-subtle)] text-[var(--ev-ink-faint)] uppercase font-black tracking-widest text-xs italic">No Banner Provided</div>
                            @endif
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-[var(--ev-accent-btn)] text-white text-[11px] font-black uppercase px-3 py-1 rounded-sm tracking-tighter">{{ $category_id ? $categories->find($category_id)?->name : 'Category' }}</span>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <h3 class="text-xl font-bold text-[var(--ev-ink)]">{{ $title }}</h3>
                                <p class="text-[var(--ev-ink-faint)] text-xs font-mono mt-1">/events/{{ $slug }}</p>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center gap-3 text-[var(--ev-ink-muted)]">
                                    <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                    <span class="text-sm">{{ $start_date ? (strtotime((string) $start_date) ? \Carbon\Carbon::parse($start_date)->format('M d, Y h:ia') : $start_date) : 'No date set' }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-[var(--ev-ink-muted)]">
                                    <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                    <span class="text-sm">{{ $venue_id ? $venues->find($venue_id)?->name : 'No venue selected' }}</span>
                                </div>
                                @if($max_attendees)
                                    <div class="flex items-center gap-3 text-[var(--ev-ink-muted)]">
                                        <svg class="h-5 w-5 text-[var(--ev-accent)]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                        <span class="text-sm">Limited to {{ $max_attendees }} attendees</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Controls --}}
            <div class="px-8 py-8 bg-[var(--ev-bg)] border-t border-[var(--ev-border)] flex justify-between items-center ">
                @if ($currentStep > 1)
                    <button type="button" wire:click="previousStep"
                        class="group flex items-center gap-3 px-8 py-4 rounded-sm border-2 border-[var(--ev-border)] text-[var(--ev-ink-muted)] hover:border-[var(--ev-accent)] hover:text-[var(--ev-ink)] transition-all font-bold group">
                        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        Back
                    </button>
                @else
                    <div></div>
                @endif

                <div class="flex gap-4">
                    @if ($currentStep < 4)
                        <button type="button" wire:click="nextStep" id="next-step-button"
                            class="group flex items-center gap-3 px-10 py-4 rounded-sm bg-[var(--ev-accent-btn)] text-white hover:bg-[var(--ev-accent-btn-hover)] transition-all font-black  active:scale-95 uppercase tracking-widest text-sm">
                            Next
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform font-bold" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    @else
                        <button type="submit" id="submit-button"
                            class="group flex items-center gap-3 px-12 py-4 rounded-sm bg-emerald-700 text-white hover:bg-emerald-800 transition-all font-black  active:scale-95 uppercase tracking-widest text-sm">
                            Submit for Review
                            <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Loading Overlay --}}
    <div wire:loading wire:target="nextStep, previousStep, submit" class="fixed inset-0 z-[100] flex items-center justify-center bg-[var(--ev-bg)] ">
        <div class="flex flex-col items-center gap-6">
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 rounded-sm border-4 border-[var(--ev-accent)]"></div>
                <div class="absolute inset-0 rounded-sm border-4 border-[var(--ev-accent)] border-t-transparent animate-spin"></div>
            </div>
            <p class="text-[var(--ev-ink)] font-black uppercase tracking-wider text-sm animate-pulse">Processing</p>
        </div>
    </div>

    <style>
        #event-submission-wizard .wizard-date-input,
        #event-submission-wizard .wizard-time-input {
            color-scheme: light;
        }

        .dark #event-submission-wizard .wizard-date-input,
        .dark #event-submission-wizard .wizard-time-input {
            color-scheme: dark;
        }

        #event-submission-wizard .wizard-date-input::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.85;
        }

        .dark #event-submission-wizard .wizard-date-input::-webkit-calendar-picker-indicator {
            filter: invert(1) brightness(1.8);
            opacity: 1;
        }

        #event-submission-wizard .wizard-date-input::-webkit-date-and-time-value,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-text,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-month-field,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-day-field,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-year-field,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-hour-field,
        #event-submission-wizard .wizard-date-input::-webkit-datetime-edit-minute-field {
            color: var(--ev-ink);
        }
    </style>
</div>
