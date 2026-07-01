<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="glass border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email">Email</x-label>
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password">Password</x-label>
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <label class="flex items-center gap-2">
                    <x-checkbox name="remember" />
                    <span class="text-sm text-slate-400">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-amber-400 hover:text-amber-300" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <div class="mt-6">
                <x-button class="w-full">
                    Sign In
                </x-button>
            </div>

            <p class="mt-4 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-medium">Register</a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
