<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('Farm Profile & Contact Details') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Set up your farm name, district, and contact information so other farmers and buyers recognize you in the marketplace.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="name" :value="__('Your full name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="farm_name" :value="__('Farm name')" />
                <x-text-input id="farm_name" name="farm_name" type="text" class="mt-1 block w-full" :value="old('farm_name', $user->farm_name)" placeholder="e.g. Arapai Mixed Farm" autocomplete="organization" />
                <p class="mt-1 text-xs text-gray-500">Displayed on your animal listings and messages.</p>
                <x-input-error class="mt-2" :messages="$errors->get('farm_name')" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="email" :value="__('Email address')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" autocomplete="username" placeholder="farmer@example.com" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail() && $user->email)
                    <div>
                        <p class="mt-2 text-sm text-gray-800">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="text-sm text-gray-600 underline underline-offset-4 rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm font-medium text-emerald-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone number')" />
                <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone', $user->phone)" autocomplete="tel" placeholder="+256 700 000 000" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="district" :value="__('District')" />
                <select id="district" name="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Select your district (Teso sub-region)</option>
                    @foreach (config('tulime.districts') as $district)
                        <option value="{{ $district }}" @selected(old('district', $user->district) === $district)>{{ $district }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('district')" />
            </div>

            <div>
                <x-input-label for="village" :value="__('Village / parish')" />
                <x-text-input id="village" name="village" type="text" class="mt-1 block w-full" :value="old('village', $user->village)" placeholder="e.g. Arapai, Serere" autocomplete="address-line2" />
                <x-input-error class="mt-2" :messages="$errors->get('village')" />
            </div>
        </div>

        <div class="flex items-center gap-4 border-t border-gray-100 pt-5">
            <x-primary-button>{{ __('Save Farm Profile') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-emerald-700"
                >{{ __('Farm profile updated successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
