@php
    $isEdit = isset($animal) && $animal !== null;
    $selectedStatus = old('status', $animal?->status?->value ?? \App\Enums\AnimalStatus::Alive->value);
@endphp

<form method="POST" action="{{ $isEdit ? route('animals.update', $animal) : route('animals.store') }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('patch')
    @endif

    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="tag_number" :value="__('Tag number')" />
                <x-text-input id="tag_number" name="tag_number" type="text" class="mt-1 block w-full uppercase" :value="old('tag_number', $animal?->tag_number)" required autofocus placeholder="e.g. TYLI-0241" />
            </div>

            <div>
                <x-input-label for="name" :value="__('Animal name (optional)')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $animal?->name)" placeholder="e.g. Nasi" />
            </div>

            <div>
                <x-input-label for="species" :value="__('Species')" />
                <select id="species" name="species" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    <option value="">Select species</option>
                    @foreach ($speciesOptions as $species)
                        <option value="{{ $species->value }}" @selected(old('species', $animal?->species?->value) === $species->value)>{{ $species->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="breed" :value="__('Breed (optional)')" />
                <x-text-input id="breed" name="breed" type="text" class="mt-1 block w-full" :value="old('breed', $animal?->breed)" placeholder="e.g. Zebu cross" />
            </div>

            <div>
                <x-input-label for="sex" :value="__('Sex')" />
                <select id="sex" name="sex" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    <option value="">Select sex</option>
                    @foreach ($sexOptions as $sex)
                        <option value="{{ $sex->value }}" @selected(old('sex', $animal?->sex?->value) === $sex->value)>{{ $sex->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="date_of_birth" :value="__('Date of birth (optional)')" />
                <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', $animal?->date_of_birth?->format('Y-m-d'))" max="{{ now()->format('Y-m-d') }}" />
            </div>

            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    @foreach ($statusOptions as $status)
                        <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">Moving an animal to sold or dead also updates its marketplace listing.</p>
            </div>
        </div>

        <div class="mt-5">
            <x-input-label for="notes" :value="__('Farm notes (optional)')" />
            <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Anything important about this animal">{{ old('notes', $animal?->notes) }}</textarea>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ $isEdit ? route('animals.show', $animal) : route('animals.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
            Cancel
        </a>

        <x-primary-button>
            {{ $isEdit ? __('Save animal record') : __('Create animal record') }}
        </x-primary-button>
    </div>
</form>
