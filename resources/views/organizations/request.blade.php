<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight text-[var(--ev-ink)] font-display">Request Organization</h2>
        <p class="mt-2 text-[var(--ev-ink-muted)]">Submit your organization details for admin approval.</p>
    </x-slot>

    <div class="mx-auto max-w-3xl py-10">
        <div class="rounded-sm border border-[var(--ev-border)] bg-[var(--ev-surface)] p-8 shadow-none ">
            <form action="{{ route('organizations.request.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[var(--ev-ink-muted)]">Organization Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        class="block w-full rounded-sm border border-[var(--ev-border)] bg-[var(--ev-bg)] px-4 py-3 text-[var(--ev-ink)] placeholder:text-[var(--ev-ink-faint)] focus:border-[var(--ev-accent)] focus-visible:outline-2 focus-visible:outline-[var(--ev-accent)] focus:ring-2 focus:ring-[var(--ev-accent)]/30"
                        placeholder="e.g., Computer Science Society"
                     @error('name') aria-invalid="true" aria-describedby="error-name" @enderror>
                    @error('name')
                        <p id="error-name" role="alert" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-[var(--ev-ink-muted)]">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        required
                        class="block w-full rounded-sm border border-[var(--ev-border)] bg-[var(--ev-bg)] px-4 py-3 text-[var(--ev-ink)] placeholder:text-[var(--ev-ink-faint)] focus:border-[var(--ev-accent)] focus-visible:outline-2 focus-visible:outline-[var(--ev-accent)] focus:ring-2 focus:ring-[var(--ev-accent)]/30"
                        placeholder="Describe the organization, mission, and activities."
                     @error('description') aria-invalid="true" aria-describedby="error-description" @enderror>{{ old('description') }}</textarea>
                    @error('description')
                        <p id="error-description" role="alert" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="website" class="mb-2 block text-sm font-semibold text-[var(--ev-ink-muted)]">Website (optional)</label>
                        <input
                            id="website"
                            name="website"
                            type="url"
                            value="{{ old('website') }}"
                            class="block w-full rounded-sm border border-[var(--ev-border)] bg-[var(--ev-bg)] px-4 py-3 text-[var(--ev-ink)] placeholder:text-[var(--ev-ink-faint)] focus:border-[var(--ev-accent)] focus-visible:outline-2 focus-visible:outline-[var(--ev-accent)] focus:ring-2 focus:ring-[var(--ev-accent)]/30"
                            placeholder="https://example.org"
                         @error('website') aria-invalid="true" aria-describedby="error-website" @enderror>
                        @error('website')
                            <p id="error-website" role="alert" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-[var(--ev-ink-muted)]">Contact Email (optional)</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            class="block w-full rounded-sm border border-[var(--ev-border)] bg-[var(--ev-bg)] px-4 py-3 text-[var(--ev-ink)] placeholder:text-[var(--ev-ink-faint)] focus:border-[var(--ev-accent)] focus-visible:outline-2 focus-visible:outline-[var(--ev-accent)] focus:ring-2 focus:ring-[var(--ev-accent)]/30"
                            placeholder="contact@example.org"
                         @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
                        @error('email')
                            <p id="error-email" role="alert" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <a href="{{ route('organizations.index') }}" class="rounded-sm border border-[var(--ev-border)] px-5 py-2.5 text-sm font-semibold text-[var(--ev-ink-muted)] hover:bg-[var(--ev-surface-subtle)] transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-sm bg-[var(--ev-accent-btn)] text-white px-5 py-2.5 text-sm font-semibold hover:bg-[var(--ev-accent-btn-hover)] transition-colors">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
