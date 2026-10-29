<x-guest-layout>
    <div class="mb-6 text-center sm:text-left">
        <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Step 1 of 2: Account Setup</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">Create your account</h1>
        <p class="mt-1 text-sm text-gray-600">Enter your basic login details. Your farm profile can be completed afterwards.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input
                id="name"
                class="mt-1 block w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="e.g. Okello James"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email or Phone Number -->
        <div>
            <x-input-label for="email_or_phone" :value="__('Email address or phone number')" />
            <x-text-input
                id="email_or_phone"
                class="mt-1 block w-full"
                type="text"
                name="email_or_phone"
                :value="old('email_or_phone', old('email', old('phone')))"
                required
                autocomplete="username"
                placeholder="e.g. okello@example.com or +256 701 234567"
            />
            <p class="mt-1 text-xs text-gray-500">You will use this email or phone number to log into your account.</p>
            <x-input-error :messages="$errors->get('email_or_phone')" class="mt-1.5" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
        </div>

        <!-- Password (with toggle visibility) -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-password-input
                id="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Create a secure password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password (with toggle visibility) -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-password-input
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Re-type your password to confirm"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-2.5 text-sm font-semibold shadow-sm">
                {{ __('Create account') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-between border-t border-gray-100 pt-4 text-sm">
            <span class="text-gray-500">Already have an account?</span>
            <a class="font-medium text-emerald-700 underline-offset-4 hover:text-emerald-800 hover:underline" href="{{ route('login') }}">
                {{ __('Log in') }}
            </a>
        </div>
    </form>
</x-guest-layout>
