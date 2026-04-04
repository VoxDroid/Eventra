<x-layouts-auth>
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
        <h2 class="mt-4 text-center text-3xl font-bold leading-9 tracking-tight text-white font-display">Welcome Back</h2>
        <p class="mt-2 text-center text-sm text-slate-400">Please enter your details to sign in.</p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        <form class="space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium leading-6 text-slate-300">Email Address</label>
                <div class="mt-2 relative">
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="block w-full rounded-lg border-0 bg-white/5 px-4 py-3 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-slate-500 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="john@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-500 animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium leading-6 text-slate-300">Password</label>
                    <div class="text-sm">
                        <a href="{{ route('password.request') }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors">Forgot password?</a>
                    </div>
                </div>
                <div class="mt-2">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="block w-full rounded-lg border-0 bg-white/5 px-4 py-3 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-slate-500 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition-all duration-300 hover:ring-white/20"
                        placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-sm text-red-500 animate-shake">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox"
                    class="h-4 w-4 rounded border-white/10 bg-white/5 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-slate-900">
                <label for="remember" class="ml-3 block text-sm leading-6 text-slate-400">Remember me</label>
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-3 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 transform active:scale-95 hover:shadow-indigo-500/25 hover:shadow-lg">
                    Sign In
                </button>
            </div>
        </form>

        <p class="mt-10 text-center text-sm text-slate-400">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold leading-6 text-indigo-400 hover:text-indigo-300 transition-colors">Create an Account</a>
        </p>
    </div>
</x-layouts-auth>
