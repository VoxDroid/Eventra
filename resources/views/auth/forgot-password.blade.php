<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center">
        <h2 class="text-3xl font-bold leading-9 tracking-tight text-[var(--ev-ink)] font-display">Forgot Password?</h2>
        <p class="mt-2 text-sm text-[var(--ev-ink-muted)]">No problem. Just let us know your email address and we will email you a password reset link.</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-[var(--ev-success)] animate-pulse bg-emerald-400/10 p-4 rounded-lg border border-emerald-400/20">
                {{ session('status') }}
            </div>
        @endif

        <form class="space-y-6" action="{{ route('password.email') }}" method="POST">
            @csrf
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

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-[var(--ev-accent-btn)] text-white px-3 py-3 text-sm font-semibold leading-6 shadow-sm hover:bg-[var(--ev-accent-btn-hover)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--ev-accent)] transition-all duration-300 transform active:scale-95  hover:shadow-lg">
                    Email Password Reset Link
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-[var(--ev-ink-muted)]">
            Remembered your password?
            <a href="{{ route('login') }}" class="font-semibold leading-6 text-[var(--ev-accent)] hover:text-[var(--ev-accent)] transition-colors">Back to Sign In</a>
        </p>
    </div>
</x-layouts-auth>
