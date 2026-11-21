<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Livestock marketplace</h2>
                <p class="mt-1 text-sm text-gray-500">Animals listed by farmers in the Teso sub-region.</p>
            </div>

            @auth
                <a href="{{ route('listings.create') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-emerald-500">
                    Sell an animal
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md border border-emerald-600 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                    Sign in to sell
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('listings.index') }}" class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <x-input-label for="search" :value="__('Search')" />
                    <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="request('search')" placeholder="Animal, breed, tag number or farm" />
                </div>

                <div>
                    <x-input-label for="species" :value="__('Species')" />
                    <select id="species" name="species" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">All species</option>
                        @foreach ($speciesOptions as $species)
                            <option value="{{ $species->value }}" @selected(request('species') === $species->value)>{{ $species->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="district" :value="__('District')" />
                    <select id="district" name="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">All districts</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district }}" @selected(request('district') === $district)>{{ $district }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-primary-button>Search marketplace</x-primary-button>
                <a href="{{ route('listings.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800">Clear filters</a>
            </div>
        </form>

        @if ($listings->isEmpty())
            <x-empty-state title="No livestock found" description="{{ Auth::check() ? 'Try a different search or check back soon. You can also list one of your own animals for sale.' : 'Try a different search or check back soon.' }}">
                @auth
                    <a href="{{ route('listings.create') }}" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-emerald-500">
                        Create a listing
                    </a>
                @endauth
            </x-empty-state>
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($listings as $listing)
                    <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                        <a href="{{ route('listings.show', $listing) }}" class="block">
                            <div class="relative">
                                <img src="{{ $listing->cover_photo_url }}" alt="{{ $listing->animal->name ?? $listing->animal->tag_number }}" class="h-48 w-full object-cover">

                                <div class="absolute left-3 top-3 flex flex-wrap gap-1">
                                    <x-badge color="green">{{ $listing->animal->species->label() }}</x-badge>
                                    @if ($listing->animal->user_id === Auth::id())
                                        <x-badge color="orange">Your listing</x-badge>
                                    @endif
                                </div>

                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                    <p class="text-xl font-bold text-white">{{ $listing->currency }} {{ number_format((float) $listing->asking_price) }}</p>
                                </div>
                            </div>

                            <div class="p-5">
                                <h3 class="truncate text-base font-semibold text-gray-900">{{ $listing->animal->name ?: 'Unnamed animal' }}</h3>
                                <p class="mt-1 text-sm font-medium text-emerald-700">{{ $listing->animal->tag_number }}</p>

                                <p class="mt-3 text-sm text-gray-600">
                                    {{ $listing->animal->species->label() }}{{ $listing->animal->breed ? ' · '.$listing->animal->breed : '' }} · {{ $listing->animal->sex->label() }}
                                    @if ($listing->animal->age_in_months !== null)
                                        · {{ $listing->animal->age_in_months }} months
                                    @endif
                                </p>

                                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-4 text-sm">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-gray-700">{{ $listing->animal->owner->farm_name }}</p>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ $listing->animal->owner->district }}</p>
                                    </div>

                                    <span class="shrink-0 text-xs text-gray-400">{{ $listing->messages_count }} comments</span>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $listings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
