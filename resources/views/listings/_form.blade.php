@php
    $isEdit = isset($listing) && $listing !== null;
    $messagesEnabled = old('messages_enabled', $isEdit ? $listing->messages_enabled : true);
@endphp

@if ($isEdit && $listing->photos->isNotEmpty())
    <div class="mb-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-sm font-semibold text-gray-900">Current photos</h3>
        <p class="mt-1 text-sm text-gray-500">New uploads are added after these photos.</p>

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ($listing->photos as $photo)
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <img src="{{ $photo->url }}" alt="Listing photo" class="h-32 w-full object-cover">

                    <form method="POST" action="{{ route('listings.photos.destroy', [$listing, $photo]) }}" class="border-t border-gray-100 p-2" onsubmit="return confirm('Remove this photo?');">
                        @csrf
                        @method('delete')

                        <button type="submit" class="w-full rounded-md px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-red-600 transition hover:bg-red-50">
                            Remove photo
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('listings.update', $listing) : route('listings.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('patch')
    @endif

    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
        <div class="space-y-5">
            @if ($isEdit)
                <div class="rounded-lg bg-stone-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-400">Animal</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $listing->animal->name ?: 'Unnamed animal' }}</p>
                    <p class="mt-0.5 text-sm text-gray-500">{{ $listing->animal->tag_number }} · {{ $listing->animal->species->label() }}{{ $listing->animal->breed ? ' · '.$listing->animal->breed : '' }}</p>
                </div>
            @else
                <div>
                    <x-input-label for="animal_id" :value="__('Choose an animal')" />
                    <select id="animal_id" name="animal_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                        <option value="">Select an animal from your farm</option>
                        @foreach ($animals as $animal)
                            <option value="{{ $animal->id }}" @selected((string) old('animal_id', $selectedAnimalId) === (string) $animal->id)>
                                {{ $animal->tag_number }} — {{ $animal->name ?: 'Unnamed animal' }} ({{ $animal->species->label() }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Only living animals without an existing listing are shown.</p>
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="asking_price" :value="__('Asking price')" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-500">{{ config('tulime.currency') }}</span>
                        <x-text-input id="asking_price" name="asking_price" type="number" min="0" step="1000" class="block w-full pl-14" :value="old('asking_price', $isEdit ? $listing->asking_price : null)" required />
                    </div>
                </div>

                <div class="flex items-end">
                    <label class="flex w-full items-start gap-3 rounded-lg border border-gray-200 p-3">
                        <input type="hidden" name="messages_enabled" value="0">
                        <input type="checkbox" name="messages_enabled" value="1" class="mt-0.5 rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" @checked((bool) $messagesEnabled)>
                        <span>
                            <span class="block text-sm font-medium text-gray-800">Allow comments</span>
                            <span class="mt-0.5 block text-xs text-gray-500">Other farmers can ask questions on this listing.</span>
                        </span>
                    </label>
                </div>
            </div>

            <div>
                <x-input-label for="description" :value="__('Description (optional)')" />
                <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Describe the animal's condition, temperament, health history and viewing arrangements.">{{ old('description', $isEdit ? $listing->description : null) }}</textarea>
            </div>

            <div>
                <x-input-label for="photos" :value="__('Photos')" />
                <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="mt-1 block w-full rounded-md border border-gray-300 bg-white p-2 text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="mt-1 text-xs text-gray-500">Upload up to {{ config('tulime.max_listing_photos') }} JPG, PNG or WebP photos (maximum 4 MB each).</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('listings.show', $listing) : route('listings.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
            Cancel
        </a>

        <x-primary-button>
            {{ $isEdit ? __('Save listing') : __('Publish listing') }}
        </x-primary-button>
    </div>
</form>
