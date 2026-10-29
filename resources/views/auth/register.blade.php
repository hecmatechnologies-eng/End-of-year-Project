<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Create your farm account</h1>
        <p class="mt-1 text-sm text-gray-600">Tell us about your farm so other farmers can recognise you in the marketplace.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="name" :value="__('Your name')" />
                <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="farm_name" :value="__('Farm name')" />
                <x-text-input id="farm_name" class="mt-1 block w-full" type="text" name="farm_name" :value="old('farm_name')" required autocomplete="organization" placeholder="e.g. Arapai Mixed Farm" />
                <x-input-error :messages="$errors->get('farm_name')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="email" :value="__('Email address')" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone number')" />
                <x-text-input id="phone" class="mt-1 block w-full" type="tel" name="phone" :value="old('phone')" required autocomplete="tel" placeholder="+256 7xx xxx xxx" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="district" :value="__('District')" />
                <select id="district" name="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    <option value="">Select your district</option>
                    @foreach (config('tulime.districts') as $district)
                        <option value="{{ $district }}" @selected(old('district') === $district)>{{ $district }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('district')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="village" :value="__('Village / parish')" />
                <x-text-input id="village" class="mt-1 block w-full" type="text" name="village" :value="old('village')" autocomplete="address-line2" />
                <x-input-error :messages="$errors->get('village')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm password')" />
                <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-medium text-gray-600 underline-offset-4 hover:text-gray-900 hover:underline" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button>
                {{ __('Create farm account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
