<div class="max-w-4xl mx-auto px-4 py-8">
    {{-- Progress Bar --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            @for ($i = 1; $i <= $totalSteps; $i++)
                <div class="flex flex-col items-center flex-1 relative">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 {{ $currentStep >= $i ? 'bg-indigo-600 border-indigo-600 text-white shadow-lg' : 'bg-slate-800 border-slate-700 text-slate-500' }}">
                        @if ($currentStep > $i)
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            {{ $i }}
                        @endif
                    </div>
                    <span class="mt-2 text-xs font-medium {{ $currentStep >= $i ? 'text-indigo-400' : 'text-slate-500' }}">
                        @if ($i === 1) Basic Info @elseif ($i === 2) Time & Location @elseif ($i === 3) Description @elseif ($i === 4) Review @endif
                    </span>
                    @if ($i < $totalSteps)
                        <div class="absolute top-5 left-[50%] w-full h-0.5 {{ $currentStep > $i ? 'bg-indigo-600' : 'bg-slate-700' }} -z-10"></div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    {{-- Form Content --}}
    <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-2xl overflow-hidden">
        <form wire:submit.prevent="submit">
            {{-- Step 1: Basic Info --}}
            @if ($currentStep === 1)
                <div class="p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-slate-300 mb-1">Event Title</label>
                            <input type="text" id="title" wire:model.blur="title" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500" placeholder="e.g., Tech Summit 2026">
                            @error('title') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="slug" class="block text-sm font-medium text-slate-300 mb-1">Event Slug (Auto-generated)</label>
                            <input type="text" id="slug" wire:model="slug" readonly class="w-full bg-slate-950 border-slate-800 rounded-xl px-4 py-3 text-slate-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-slate-300 mb-1">Category</label>
                            <select id="category_id" wire:model="category_id" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                <option value="">Select a Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="banner_image" class="block text-sm font-medium text-slate-300 mb-1">Banner Image</label>
                            <div class="mt-2 flex items-center justify-center px-6 pt-5 pb-6 border-2 border-slate-700 border-dashed rounded-xl hover:border-indigo-500/50 transition-colors bg-slate-800/50 group">
                                <div class="space-y-1 text-center">
                                    @if ($banner_image)
                                        <img src="{{ $banner_image->temporaryUrl() }}" class="mx-auto h-32 w-auto rounded-lg mb-4 shadow-lg border border-slate-700">
                                        <button type="button" wire:click="$set('banner_image', null)" class="text-xs text-red-500 hover:text-red-400 transition-colors uppercase font-bold tracking-wider">Remove Image</button>
                                    @else
                                        <svg class="mx-auto h-12 w-12 text-slate-500 group-hover:text-indigo-400 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-slate-400">
                                            <label for="file-upload" class="relative cursor-pointer rounded-md font-medium text-indigo-500 hover:text-indigo-400 focus-within:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                                                <span>Upload an image</span>
                                                <input id="file-upload" type="file" wire:model="banner_image" class="sr-only">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-slate-500">PNG, JPG, GIF up to 2MB</p>
                                    @endif
                                </div>
                            </div>
                            @error('banner_image') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif

            {{-- Step 2: Time & Location --}}
            @if ($currentStep === 2)
                <div class="p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Time & Location</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-slate-300 mb-1">Start Date & Time</label>
                            <input type="datetime-local" id="start_date" wire:model="start_date" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            @error('start_date') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-slate-300 mb-1">End Date & Time</label>
                            <input type="datetime-local" id="end_date" wire:model="end_date" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            @error('end_date') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="venue_id" class="block text-sm font-medium text-slate-300 mb-1">Venue</label>
                        <select id="venue_id" wire:model="venue_id" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            <option value="">Select a Venue</option>
                            @foreach($venues as $venue)
                                <option value="{{ $venue->id }}">{{ $venue->name }} (Capacity: {{ $venue->capacity }})</option>
                            @endforeach
                        </select>
                        @error('venue_id') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="capacity" class="block text-sm font-medium text-slate-300 mb-1">Max Capacity (Leave 0 for unlimited)</label>
                        <input type="number" id="capacity" wire:model="capacity" min="0" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('capacity') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
@endif

            {{-- Step 3: Content --}}
            @if ($currentStep === 3)
                <div class="p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Event Description</h2>
                    <div class="space-y-4">
                        <label for="content" class="block text-sm font-medium text-slate-300 mb-1">Description (Markdown supported)</label>
                        <textarea id="content" wire:model="content" rows="12" class="w-full bg-slate-800 border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-600" placeholder="Provide a detailed description of your event..."></textarea>
                        @error('content') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        <p class="text-xs text-slate-500 italic">Pro-tip: You can use markdown to style your text.</p>
                    </div>
                </div>
            @endif

            {{-- Step 4: Review --}}
            @if ($currentStep === 4)
                <div class="p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Review Your Event</h2>
                    <div class="bg-slate-800/50 rounded-2xl p-6 border border-slate-700 space-y-4 shadow-inner">
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-400">Title</span>
                            <span class="text-white font-medium">{{ $title }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-400">Category</span>
                            <span class="text-white font-medium">{{ $categories->find($category_id)?->name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-400">Venue</span>
                            <span class="text-white font-medium">{{ $venues->find($venue_id)?->name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-400">Date & Time</span>
                            <div class="text-right">
                                <p class="text-white text-sm font-medium">{{ \Carbon\Carbon::parse($start_date)->format('M d, Y h:ia') }}</p>
                                <p class="text-slate-500 text-xs text-center">to</p>
                                <p class="text-white text-sm font-medium">{{ \Carbon\Carbon::parse($end_date)->format('M d, Y h:ia') }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-2">Description Snippet</span>
                            <p class="text-white text-sm line-clamp-3 bg-slate-900/50 p-4 rounded-xl italic">"{{ Str::limit($content, 200) }}"</p>
                        </div>
                    </div>
                    <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-4 flex gap-3">
                        <svg class="h-5 w-5 text-indigo-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm text-indigo-400">Once submitted, your event will enter the 'pending' status and must be approved by an administrator before appearing on the public calendar.</p>
                    </div>
                </div>
            @endif

            {{-- Footer Controls --}}
            <div class="px-8 py-6 bg-slate-950 border-t border-slate-800 flex justify-between items-center">
                @if ($currentStep > 1)
                    <button type="button" wire:click="previousStep" class="flex items-center gap-2 px-6 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white transition-all font-medium active:scale-95">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        Back
                    </button>
                @else
                    <div></div>
                @endif

                <div class="flex gap-4">
                    @if ($currentStep < $totalSteps)
                        <button type="button" wire:click="nextStep" class="flex items-center gap-2 px-8 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 transition-all font-bold shadow-lg shadow-indigo-500/20 active:scale-95">
                            Continue
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    @else
                        <button type="submit" class="flex items-center gap-2 px-10 py-2.5 rounded-xl bg-green-600 text-white hover:bg-green-500 transition-all font-black shadow-lg shadow-green-500/20 active:scale-95 uppercase tracking-wide">
                            Submit for Review
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/50 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-700 px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4">
            <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-white font-medium tracking-wide">Processing...</span>
        </div>
    </div>
</div>
