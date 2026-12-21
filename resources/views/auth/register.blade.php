<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center">
        <h2 class="text-3xl font-bold leading-9 tracking-tight text-[var(--ev-ink)] font-display">Create Your Account</h2>
        <p class="mt-2 text-sm text-[var(--ev-ink-muted)]">Join the Eventra community today.</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        <form class="space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Full Name</label>
                <div class="mt-2">
                    <input id="name" name="name" type="text" autocomplete="name" required
                        class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="John Doe" value="{{ old('name') }}" @error('name') aria-invalid="true" aria-describedby="error-name" @enderror>
                    @error('name')
                        <p id="error-name" role="alert" class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="username" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Username</label>
                <div class="mt-2">
                    <input id="username" name="username" type="text" autocomplete="username" required
                        class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="johndoe" value="{{ old('username') }}" @error('username') aria-invalid="true" aria-describedby="error-username" @enderror>
                    @error('username')
                        <p id="error-username" role="alert" class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Email Address</label>
                <div class="mt-2">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="john@example.com" value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
                    @error('email')
                        <p id="error-email" role="alert" class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Password</label>
                    <div class="mt-2">
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                            placeholder="••••••••" @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>
                    </div>
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Confirm</label>
                    <div class="mt-2">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                            class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                            placeholder="••••••••">
                    </div>
                </div>
                @error('password')
                    <div role="alert" id="error-password" class="col-span-2">
                        <p class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    </div>
                @enderror
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-[var(--ev-accent-btn)] text-white px-3 py-3 text-sm font-semibold leading-6 shadow-sm hover:bg-[var(--ev-accent-btn-hover)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)] transition-all duration-300 transform active:scale-95  hover:shadow-lg">
                    Create Account
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-[var(--ev-ink-muted)]">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold leading-6 text-[var(--ev-accent)] hover:text-[var(--ev-accent)] transition-colors">Sign In</a>
        </p>
    </div>
</x-layouts-auth>
