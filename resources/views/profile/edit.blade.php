<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight text-[var(--ev-ink)] font-display">
            Settings
        </h2>
    </x-slot>

    <div class="space-y-10 divide-y divide-[var(--ev-border)]">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-[var(--ev-ink)] font-display">Profile Information</h2>
                <p class="mt-1 text-sm leading-6 text-[var(--ev-ink-muted)]">Update your account details shown to other members.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Full Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" @error('name') aria-invalid="true" aria-describedby="error-name" @enderror required
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('name') <p role="alert" id="error-name" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="username" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Username</label>
                        <div class="mt-2">
                            <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" @error('username') aria-invalid="true" aria-describedby="error-username" @enderror required
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('username') <p role="alert" id="error-username" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="phone_number" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Phone Number</label>
                        <div class="mt-2">
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $user->phone_number) }}" @error('phone_number') aria-invalid="true" aria-describedby="error-phone_number" @enderror
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all"
                                placeholder="Optional">
                        </div>
                        @error('phone_number') <p role="alert" id="error-phone_number" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>

                    <div class="col-span-full">
                        <label for="bio" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Bio</label>
                        <div class="mt-2">
                            <textarea id="bio" name="bio" rows="3"
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all" @error('bio') aria-invalid="true" aria-describedby="error-bio" @enderror>{{ old('bio', $user->bio) }}</textarea>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-[var(--ev-ink-faint)]">Write a few sentences about yourself.</p>
                        @error('bio') <p role="alert" id="error-bio" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-8 mb-12 flex items-center">
                    <button type="submit" class="rounded-lg bg-[var(--ev-accent-btn)] text-white px-5 py-2 text-sm font-semibold shadow-sm hover:bg-[var(--ev-accent-btn-hover)] transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)]">
                        Save Profile
                    </button>
                    @if (session('status') === 'profile-updated')
                        <p class="ml-4 flex items-center text-sm font-medium text-[var(--ev-success)] animate-pulse">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-[var(--ev-ink)] font-display">Email Address</h2>
                <p class="mt-1 text-sm leading-6 text-[var(--ev-ink-muted)]">Update your login email. Changing it requires re-verification.</p>
            </div>

            <form action="{{ route('profile.email') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    <div class="rounded-lg border border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] px-4 py-3 text-sm text-[var(--ev-ink-muted)]">
                        @if ($user->hasVerifiedEmail())
                            <span class="font-medium text-[var(--ev-success)]">Email verified.</span>
                        @else
                            <span class="font-medium text-[var(--ev-warning)]">Email not verified.</span>
                            <span class="text-[var(--ev-ink-muted)]">Check your inbox after saving to verify this address.</span>
                        @endif
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror required
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('email') <p role="alert" id="error-email" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="rounded-lg bg-[var(--ev-accent-btn)] text-white px-5 py-2 text-sm font-semibold shadow-sm hover:bg-[var(--ev-accent-btn-hover)] transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)]">
                            Update Email
                        </button>
                        @if (session('status') === 'email-updated')
                            <p class="ml-4 flex items-center text-sm font-medium text-[var(--ev-success)] animate-pulse">Email updated.</p>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-[var(--ev-ink)] font-display">Password</h2>
                <p class="mt-1 text-sm leading-6 text-[var(--ev-ink-muted)]">Use a strong password that you do not use elsewhere.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="current_password" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Current Password</label>
                        <div class="mt-2">
                            <input type="password" name="current_password" id="current_password" autocomplete="current-password" required
                                class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all" @error('current_password') aria-invalid="true" aria-describedby="error-current_password" @enderror>
                        </div>
                        @error('current_password') <p role="alert" id="error-current_password" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">New Password</label>
                            <div class="mt-2">
                                <input type="password" name="password" id="password" autocomplete="new-password" required
                                    class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all" @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>
                            </div>
                            @error('password') <p role="alert" id="error-password" class="mt-2 text-sm text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Confirm Password</label>
                            <div class="mt-2">
                                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required
                                    class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-2.5 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="rounded-lg bg-[var(--ev-accent-btn)] text-white px-5 py-2 text-sm font-semibold shadow-sm hover:bg-[var(--ev-accent-btn-hover)] transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)]">
                            Update Password
                        </button>
                        @if (session('status') === 'password-updated')
                            <p class="ml-4 flex items-center text-sm font-medium text-[var(--ev-success)] animate-pulse">Password updated.</p>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-[var(--ev-ink)] font-display">Profile Picture</h2>
                <p class="mt-1 text-sm leading-6 text-[var(--ev-ink-muted)]">Change your public avatar.</p>
            </div>

            <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="md:col-span-2">
                @csrf
                <div class="col-span-full">
                    <div class="mt-2 flex items-center gap-x-8">
                        <img src="{{ $user->getAvatarUrl() }}" id="avatar-preview" alt="" class="h-24 w-24 flex-none rounded-full bg-[var(--ev-surface-subtle)] object-cover ring-2 ring-[var(--ev-border)]">
                        <div>
                            <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" @error('avatar') aria-invalid="true" aria-describedby="error-avatar" @enderror>
                            <button type="button" onclick="document.getElementById('avatar-input').click()"
                                class="rounded-lg bg-[var(--ev-surface-subtle)] px-4 py-2 text-sm font-semibold text-[var(--ev-ink)] shadow-sm hover:bg-[var(--ev-surface-subtle)] transition-all">Change Avatar</button>
                            <p class="mt-2 text-xs leading-5 text-[var(--ev-ink-muted)]">JPG, GIF or PNG. Max size of 2MB.</p>
                            @error('avatar') <p role="alert" id="error-avatar" class="mt-1 text-xs text-[var(--ev-danger)]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex">
                    <button type="submit" class="rounded-lg bg-[var(--ev-accent-soft)] px-5 py-2 text-sm font-semibold text-[var(--ev-accent)] shadow-sm hover:bg-[var(--ev-accent-soft)] ring-1 ring-inset ring-[var(--ev-border-strong)] transition-all">
                        Upload New Picture
                    </button>
                    @if (session('status') === 'avatar-updated')
                        <p class="ml-4 flex items-center text-sm font-medium text-[var(--ev-success)] animate-pulse">Avatar updated.</p>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        const avatarInput = document.getElementById('avatar-input');

        if (avatarInput) {
            avatarInput.onchange = function () {
                const [file] = this.files;
                if (file) {
                    document.getElementById('avatar-preview').src = URL.createObjectURL(file);
                }
            };
        }
    </script>
</x-app-layout>
