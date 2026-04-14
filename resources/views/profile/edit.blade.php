<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold tracking-tight text-white font-display">
            Settings
        </h2>
    </x-slot>

    <div class="space-y-10 divide-y divide-white/5">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-white font-display">Profile Information</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">Update your account details shown to other members.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium leading-6 text-slate-300">Full Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="username" class="block text-sm font-medium leading-6 text-slate-300">Username</label>
                        <div class="mt-2">
                            <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" required
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('username') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="phone_number" class="block text-sm font-medium leading-6 text-slate-300">Phone Number</label>
                        <div class="mt-2">
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all"
                                placeholder="Optional">
                        </div>
                        @error('phone_number') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="col-span-full">
                        <label for="bio" class="block text-sm font-medium leading-6 text-slate-300">Bio</label>
                        <div class="mt-2">
                            <textarea id="bio" name="bio" rows="3"
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Write a few sentences about yourself.</p>
                        @error('bio') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-8 mb-12 flex items-center">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Save Profile
                    </button>
                    @if (session('status') === 'profile-updated')
                        <p class="ml-4 flex items-center text-sm font-medium text-emerald-400 animate-pulse">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-white font-display">Email Address</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">Update your login email. Changing it requires re-verification.</p>
            </div>

            <form action="{{ route('profile.email') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    <div class="rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                        @if ($user->hasVerifiedEmail())
                            <span class="font-medium text-emerald-400">Email verified.</span>
                        @else
                            <span class="font-medium text-amber-400">Email not verified.</span>
                            <span class="text-slate-400">Check your inbox after saving to verify this address.</span>
                        @endif
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium leading-6 text-slate-300">Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Update Email
                        </button>
                        @if (session('status') === 'email-updated')
                            <p class="ml-4 flex items-center text-sm font-medium text-emerald-400 animate-pulse">Email updated.</p>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-white font-display">Password</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">Use a strong password that you do not use elsewhere.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="md:col-span-2">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="current_password" class="block text-sm font-medium leading-6 text-slate-300">Current Password</label>
                        <div class="mt-2">
                            <input type="password" name="current_password" id="current_password" autocomplete="current-password" required
                                class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                        </div>
                        @error('current_password') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-slate-300">New Password</label>
                            <div class="mt-2">
                                <input type="password" name="password" id="password" autocomplete="new-password" required
                                    class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                            </div>
                            @error('password') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium leading-6 text-slate-300">Confirm Password</label>
                            <div class="mt-2">
                                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required
                                    class="block w-full rounded-lg border-0 bg-white/5 px-4 py-2.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Update Password
                        </button>
                        @if (session('status') === 'password-updated')
                            <p class="ml-4 flex items-center text-sm font-medium text-emerald-400 animate-pulse">Password updated.</p>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 pt-10 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-white font-display">Profile Picture</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">Change your public avatar.</p>
            </div>

            <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="md:col-span-2">
                @csrf
                <div class="col-span-full">
                    <div class="mt-2 flex items-center gap-x-8">
                        <img src="{{ $user->getAvatarUrl() }}" id="avatar-preview" alt="" class="h-24 w-24 flex-none rounded-full bg-slate-800 object-cover ring-2 ring-white/10">
                        <div>
                            <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*">
                            <button type="button" onclick="document.getElementById('avatar-input').click()"
                                class="rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-white/20 transition-all">Change Avatar</button>
                            <p class="mt-2 text-xs leading-5 text-slate-400">JPG, GIF or PNG. Max size of 2MB.</p>
                            @error('avatar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex">
                    <button type="submit" class="rounded-lg bg-indigo-600/20 px-5 py-2 text-sm font-semibold text-indigo-400 shadow-sm hover:bg-indigo-600/30 ring-1 ring-inset ring-indigo-500/30 transition-all">
                        Upload New Picture
                    </button>
                    @if (session('status') === 'avatar-updated')
                        <p class="ml-4 flex items-center text-sm font-medium text-emerald-400 animate-pulse">Avatar updated.</p>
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
