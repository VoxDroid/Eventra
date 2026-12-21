<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center">
        <h2 class="text-3xl font-bold leading-9 tracking-tight text-[var(--ev-ink)] font-display">Verify Email</h2>
        <p class="mt-2 text-sm text-[var(--ev-ink-muted)]">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-[var(--ev-success)] bg-emerald-400/10 p-4 rounded-lg border border-emerald-400/20">
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif

        <div class="mt-4 flex items-center justify-between gap-4">
            <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                @csrf
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-[var(--ev-accent)] text-white px-3 py-3 text-sm font-semibold leading-6 shadow-sm hover:bg-[var(--ev-accent-hover)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 transform active:scale-95 hover:shadow-indigo-500/25 hover:shadow-lg">
                    Resend Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-semibold text-[var(--ev-ink-muted)] hover:text-[var(--ev-ink)] transition-colors">
                    Sign Out
                </button>
            </form>
        </div>
    </div>
</x-layouts-auth>
