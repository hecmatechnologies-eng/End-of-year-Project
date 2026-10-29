<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ $animal->name ?: 'Unnamed animal' }}
                    </h2>
                    <x-enum-badge :value="$animal->status" />
                    @if ($animal->listing)
                        <x-badge color="orange">Listed</x-badge>
                    @endif
                </div>
                <p class="mt-1 text-sm font-medium text-emerald-700">{{ $animal->tag_number }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('animals.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                    Back
                </a>

                <a href="{{ route('animals.edit', $animal) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                    Edit record
                </a>

                @if ($animal->isAlive() && ! $animal->listing)
                    <a href="{{ route('listings.create', ['animal' => $animal->id]) }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-emerald-500">
                        List for sale
                    </a>
                @endif

                @if ($animal->listing)
                    <a href="{{ route('listings.show', $animal->listing) }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-emerald-500">
                        View listing
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-3">
            <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 lg:col-span-2">
                <img src="{{ $animal->listing?->cover_photo_url ?? asset('images/animal-placeholder.svg') }}" alt="{{ $animal->name ?? $animal->tag_number }}" class="h-56 w-full object-cover sm:h-72">

                <div class="p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Animal details</h3>
                            <p class="mt-1 text-sm text-gray-500">Birth and identity information for this animal.</p>
                        </div>

                        @if ($animal->listing)
                            <a href="{{ route('listings.show', $animal->listing) }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">
                                View marketplace listing
                            </a>
                        @endif
                    </div>

                    <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-4 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Tag number</dt>
                            <dd class="mt-1 font-semibold text-gray-800">{{ $animal->tag_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Species</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $animal->species->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Breed</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $animal->breed ?: 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Sex</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $animal->sex->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Date of birth</dt>
                            <dd class="mt-1 font-medium text-gray-800">
                                {{ $animal->date_of_birth?->format('d M Y') ?? 'Not recorded' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Age</dt>
                            <dd class="mt-1 font-medium text-gray-800">
                                {{ $animal->age_in_months !== null ? $animal->age_in_months.' months' : 'Not recorded' }}
                            </dd>
                        </div>
                    </dl>

                    @if ($animal->notes)
                        <div class="mt-5 rounded-lg bg-stone-50 p-4">
                            <p class="text-xs uppercase tracking-wide text-gray-400">Farm notes</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700">{{ $animal->notes }}</p>
                        </div>
                    @endif
                </div>
            </section>

            <aside class="space-y-6">
                @if ($animal->listing)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-base font-semibold text-gray-900">Marketplace listing</h3>
                            <x-enum-badge :value="$animal->listing->status" />
                        </div>

                        <p class="mt-4 text-2xl font-bold text-emerald-700">
                            {{ $animal->listing->currency }} {{ number_format((float) $animal->listing->asking_price) }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $animal->listing->messages_count ?? $animal->listing->messages->count() }} comments
                        </p>

                        <a href="{{ route('listings.show', $animal->listing) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-md border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-emerald-800 transition hover:bg-emerald-100">
                            Open listing
                        </a>
                    </section>
                @elseif ($animal->isAlive())
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                        <h3 class="text-base font-semibold text-gray-900">Ready to sell?</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-600">
                            A listing makes this existing animal visible to other farmers. Add photos, a price and choose whether to receive comments.
                        </p>

                        <a href="{{ route('listings.create', ['animal' => $animal->id]) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-emerald-500">
                            Create listing
                        </a>
                    </section>
                @endif

                <section class="rounded-xl border border-red-100 bg-red-50/60 p-5">
                    <h3 class="text-base font-semibold text-red-900">Delete this animal</h3>
                    <p class="mt-2 text-sm leading-6 text-red-700">
                        This removes the animal, its activity history, listing and comments. This cannot be undone.
                    </p>

                    <form method="POST" action="{{ route('animals.destroy', $animal) }}" class="mt-4" onsubmit="return confirm('Delete this animal and all of its history? This cannot be undone.');">
                        @csrf
                        @method('delete')

                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-red-500">
                            Delete animal
                        </button>
                    </form>
                </section>
            </aside>
        </div>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Activity timeline</h3>
                    <p class="mt-1 text-sm text-gray-500">Vaccinations, treatments and the sale are recorded for the life of the animal.</p>
                </div>

                <span class="text-sm text-gray-500">{{ $activities->count() }} records</span>
            </div>

            @if ($activities->isEmpty())
                <p class="mt-5 rounded-lg border border-dashed border-gray-200 p-5 text-sm text-gray-500">
                    No activity yet. Use the form below to record the first vaccination, treatment or sale.
                </p>
            @else
                <ol class="mt-5 space-y-4">
                    @foreach ($activities as $activity)
                        <li class="relative rounded-lg border border-gray-100 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex items-start gap-3">
                                    <x-enum-badge :value="$activity->type" />

                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $activity->type->label() }}
                                            @if ($activity->amount !== null)
                                                <span class="font-normal text-gray-500">· UGX {{ number_format((float) $activity->amount) }}</span>
                                            @endif
                                        </p>
                                        <p class="mt-1 text-sm text-gray-600">{{ $activity->occurred_on->format('d M Y') }}</p>

                                        @if ($activity->notes)
                                            <p class="mt-2 whitespace-pre-line text-sm text-gray-600">{{ $activity->notes }}</p>
                                        @endif

                                        <p class="mt-2 text-xs text-gray-400">
                                            Recorded by {{ $activity->recordedBy?->name ?? 'a farm user' }} on {{ $activity->created_at->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('animals.activities.destroy', [$animal, $activity]) }}" onsubmit="return confirm('Remove this activity from the timeline?');">
                                    @csrf
                                    @method('delete')

                                    <button type="submit" class="text-xs font-semibold uppercase tracking-wide text-red-600 hover:text-red-800">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($animal->isAlive())
                <div class="mt-6 border-t border-gray-100 pt-6" x-data="{ type: '{{ old('type', \App\Enums\ActivityType::Vaccination->value) }}' }">
                    <div class="mb-4">
                        <h4 class="text-sm font-semibold text-gray-900">Record a new activity</h4>
                        <p class="mt-1 text-sm text-gray-500">Recording a sale marks the animal as sold and closes its marketplace listing.</p>
                    </div>

                    <form method="POST" action="{{ route('animals.activities.store', $animal) }}" class="space-y-4">
                        @csrf

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <x-input-label for="type" :value="__('Activity type')" />
                                <select id="type" name="type" x-model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                                    @foreach ($activityTypes as $type)
                                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="occurred_on" :value="__('Date')" />
                                <x-text-input id="occurred_on" name="occurred_on" type="date" class="mt-1 block w-full" :value="old('occurred_on', now()->format('Y-m-d'))" max="{{ now()->format('Y-m-d') }}" required />
                            </div>

                            <div>
                                <x-input-label for="amount" :value="__('Amount (UGX)')" />
                                <x-text-input id="amount" name="amount" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('amount')" x-bind:required="type === 'sale'" />
                                <p class="mt-1 text-xs text-gray-500">Sale price, or the cost of a vaccination or treatment.</p>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Notes (optional)')" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g. Vaccine used, dosage or buyer details">{{ old('notes') }}</textarea>
                        </div>

                        <x-primary-button>
                            {{ __('Save activity') }}
                        </x-primary-button>
                    </form>
                </div>
            @else
                <p class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    New activities cannot be recorded because this animal is {{ strtolower($animal->status->label()) }}.
                </p>
            @endif
        </section>
    </div>
</x-app-layout>
