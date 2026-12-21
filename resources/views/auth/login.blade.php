<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
        <h2 class="mt-4 text-center text-3xl font-bold leading-9 tracking-tight text-[var(--ev-ink)] font-display">Welcome Back</h2>
        <p class="mt-2 text-center text-sm text-[var(--ev-ink-muted)]">Please enter your details to sign in.</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        <form class="space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Email Address</label>
                <div class="mt-2 relative">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="john@example.com" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
                    @error('email')
                        <p id="error-email" role="alert" class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium leading-6 text-[var(--ev-ink-muted)]">Password</label>
                    <div class="text-sm">
                        <a href="{{ route('password.request') }}" class="font-semibold text-[var(--ev-accent)] hover:text-[var(--ev-accent)] transition-colors">Forgot password?</a>
                    </div>
                </div>
                <div class="mt-2">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="block w-full rounded-lg border-0 bg-[var(--ev-surface-subtle)] px-4 py-3 text-[var(--ev-ink)] shadow-sm ring-1 ring-inset ring-[var(--ev-border)] placeholder:text-[var(--ev-ink-faint)] focus:ring-2 focus:ring-inset focus:ring-[var(--ev-accent)] sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="••••••••" @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>
                    @error('password')
                        <p id="error-password" role="alert" class="mt-2 text-sm text-[var(--ev-danger)] animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox"
                    class="h-4 w-4 rounded border-[var(--ev-border)] bg-[var(--ev-surface-subtle)] text-[var(--ev-accent)] focus:ring-[var(--ev-accent)] ">
                <label for="remember" class="ml-3 block text-sm leading-6 text-[var(--ev-ink-muted)]">Remember me</label>
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-[var(--ev-accent-btn)] text-white px-3 py-3 text-sm font-semibold leading-6 shadow-sm hover:bg-[var(--ev-accent-btn-hover)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)] transition-all duration-300 transform active:scale-95  hover:shadow-lg">
                    Sign In
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-[var(--ev-ink-muted)]">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold leading-6 text-[var(--ev-accent)] hover:text-[var(--ev-accent)] transition-colors">Create an Account</a>
        </p>
    </div>
</x-layouts-auth>
