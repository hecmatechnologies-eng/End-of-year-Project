<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Welcome back</h1>
        <p class="mt-1 text-sm text-gray-600">Log in with your email or phone number to manage your animals and listings.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email or Phone -->
        <div>
            <x-input-label for="login" :value="__('Email or phone number')" />
            <x-text-input
                id="login"
                class="mt-1 block w-full"
                type="text"
                name="login"
                :value="old('login', old('email'))"
                required
                autofocus
                autocomplete="username"
                placeholder="okello@example.com or +256 701 234567"
            />
            <x-input-error :messages="$errors->get('login')" class="mt-1.5" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password (with toggle view) -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />

                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-emerald-700 underline-offset-4 hover:text-emerald-800 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="mt-1">
                <x-password-input
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me on this device') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-2.5 text-sm font-semibold shadow-sm">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-between border-t border-gray-100 pt-4 text-sm">
            <span class="text-gray-500">New to Tulime?</span>
            <a class="font-medium text-emerald-700 underline-offset-4 hover:text-emerald-800 hover:underline" href="{{ route('register') }}">
                {{ __('Create an account') }}
            </a>
        </div>
    </form>
</x-guest-layout>
