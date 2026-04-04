<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center">
        <h2 class="text-3xl font-bold leading-9 tracking-tight text-white font-display">Forgot Password?</h2>
        <p class="mt-2 text-sm text-slate-400">No problem. Just let us know your email address and we will email you a password reset link.</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-emerald-400 animate-pulse bg-emerald-400/10 p-4 rounded-lg border border-emerald-400/20">
                {{ session('status') }}
            </div>
        @endif

        <form class="space-y-6" action="{{ route('password.email') }}" method="POST">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-slate-300">Email Address</label>
                <div class="mt-2">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-lg border-0 bg-white/5 px-4 py-3 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-slate-500 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="john@example.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-2 text-sm text-red-500 animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-3 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 transform active:scale-95 hover:shadow-indigo-500/25 hover:shadow-lg">
                    Email Password Reset Link
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-slate-400">
            Remembered your password?
            <a href="{{ route('login') }}" class="font-semibold leading-6 text-indigo-400 hover:text-indigo-300 transition-colors">Back to Sign In</a>
        </p>
    </div>
</x-layouts-auth>
