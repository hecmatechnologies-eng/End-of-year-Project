<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">My animals</h2>
                <p class="mt-1 text-sm text-gray-500">Individual animal profiles, birth details and lifetime health records.</p>
            </div>

            <a href="{{ route('animals.create') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-emerald-500">
                Add animal
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('animals.index') }}" class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <x-input-label for="search" :value="__('Search')" />
                    <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="request('search')" placeholder="Tag number, name or breed" />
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
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">All statuses</option>
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-primary-button>Filter</x-primary-button>
                <a href="{{ route('animals.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800">Clear filters</a>
            </div>
        </form>

        @if ($animals->isEmpty())
            <x-empty-state title="No animals found" description="Add an animal profile to start tracking its birth date, vaccinations, treatments and sale.">
                <a href="{{ route('animals.create') }}" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-emerald-500">
                    Add your first animal
                </a>
            </x-empty-state>
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($animals as $animal)
                    <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                        <a href="{{ route('animals.show', $animal) }}" class="group block">
                            <div class="relative">
                                <img src="{{ $animal->listing?->cover_photo_url ?? asset('images/animal-placeholder.svg') }}" alt="{{ $animal->name ?? $animal->tag_number }}" class="h-44 w-full object-cover">

                                <div class="absolute left-3 top-3 flex flex-wrap gap-1">
                                    <x-enum-badge :value="$animal->status" />
                                    @if ($animal->listing)
                                        <x-badge color="orange">Listed</x-badge>
                                    @endif
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-base font-semibold text-gray-900">{{ $animal->name ?: 'Unnamed animal' }}</h3>
                                        <p class="mt-1 text-sm font-medium text-emerald-700">{{ $animal->tag_number }}</p>
                                    </div>
                                    <span class="shrink-0 text-xs text-gray-400">{{ $animal->activities_count }} activities</span>
                                </div>

                                <dl class="mt-4 grid grid-cols-2 gap-x-3 gap-y-2 text-sm">
                                    <div>
                                        <dt class="text-xs uppercase tracking-wide text-gray-400">Species</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">{{ $animal->species->label() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wide text-gray-400">Breed</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">{{ $animal->breed ?: 'Not set' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wide text-gray-400">Sex</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">{{ $animal->sex->label() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wide text-gray-400">Age</dt>
                                        <dd class="mt-0.5 font-medium text-gray-700">
                                            {{ $animal->age_in_months !== null ? $animal->age_in_months.' months' : 'Not set' }}
                                        </dd>
                                    </div>
                                </dl>

                                <p class="mt-4 text-sm font-medium text-emerald-700 group-hover:text-emerald-900">Open animal record &rarr;</p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $animals->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
