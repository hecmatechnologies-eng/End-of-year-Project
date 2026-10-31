<x-guest-layout>
    <div class="mb-6">
        <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/90 bg-emerald-50/80 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 shadow-xs mb-3">
            <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
            <span>Farmer Portal Access</span>
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Welcome back</h1>
        <p class="mt-1 text-sm text-gray-600">Log in with your email or phone number to manage your animals and live listings.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email or Phone Number Input -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="login" class="text-xs font-bold text-gray-800">
                    Email address or phone number <span class="text-emerald-700">*</span>
                </label>
            </div>
            
            <div class="relative rounded-lg shadow-xs">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </div>
                <input
                    id="login"
                    type="text"
                    name="login"
                    value="{{ old('login', old('email')) }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="e.g. okello@example.com or +256 701 234567"
                    class="block w-full rounded-lg border-gray-300 pl-10 pr-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-emerald-600 focus:ring-emerald-600 shadow-xs transition"
                />
            </div>
            <x-input-error :messages="$errors->get('login')" class="mt-1.5 text-xs" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
        </div>

        <!-- Password (with icon prefix + visibility toggle) -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="text-xs font-bold text-gray-800">
                    Password <span class="text-emerald-700">*</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-emerald-700 underline-offset-4 hover:text-emerald-800 hover:underline transition" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <div x-data="{ show: false }" class="relative rounded-lg shadow-xs">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input
                    :type="show ? 'text' : 'password'"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your account password"
                    class="block w-full rounded-lg border-gray-300 pl-10 pr-11 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-emerald-600 focus:ring-emerald-600 shadow-xs transition"
                />
                <button
                    type="button"
                    @click="show = !show"
                    tabindex="-1"
                    :aria-label="show ? 'Hide password' : 'Show password'"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 transition hover:text-gray-600 focus:text-emerald-600 focus:outline-none"
                >
                    <!-- Eye open (click to show) -->
                    <svg x-show="!show" class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>

                    <!-- Eye slash (click to hide) -->
                    <svg x-show="show" x-cloak class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
        </div>

        <!-- Remember Me Checkbox -->
        <div class="flex items-center pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 transition cursor-pointer"
                    name="remember"
                />
                <span class="ms-2 text-xs font-medium text-gray-700">Remember this device for 30 days</span>
            </label>
        </div>

        <!-- Submit Button using .vibe-btn Component Primitive -->
        <div class="pt-2">
            <button
                type="submit"
                class="vibe-btn vibe-btn-primary vibe-btn-lg w-full tactile-press shadow-sm"
            >
                <span>Sign in to Farm OS</span>
                <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>

        <!-- Registration Switcher Link -->
        <div class="flex items-center justify-between border-t border-gray-100 pt-5 text-xs">
            <span class="text-gray-500">New to Tulime?</span>
            <a class="font-bold text-emerald-700 underline-offset-4 hover:text-emerald-800 hover:underline transition" href="{{ route('register') }}">
                Create free account &rarr;
            </a>
        </div>
    </form>
</x-guest-layout>
