<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name">Name</x-label>
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email">Email</x-label>
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="phone">Phone</x-label>
                <x-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" autocomplete="tel" />
            </div>

            <div class="mt-4">
                <x-label for="password">Password</x-label>
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation">Confirm Password</x-label>
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label>
                        <div class="flex items-start gap-2">
                            <x-checkbox name="terms" id="terms" required />
                            <span class="text-sm text-slate-400">
                                I agree to the <a target="_blank" href="{{ route('terms.show') }}" class="text-amber-400 hover:text-amber-300">Terms of Service</a> and <a target="_blank" href="{{ route('policy.show') }}" class="text-amber-400 hover:text-amber-300">Privacy Policy</a>
                            </span>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="mt-6">
                <x-button class="w-full">
                    Register
                </x-button>
            </div>

            <p class="mt-4 text-center text-sm text-slate-500">
                Already registered?
                <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-medium">Sign in</a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
