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
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-bold text-gray-900">
                                                {{ $activity->type->label() }}
                                                @if ($activity->disease)
                                                    <span class="text-emerald-800 font-semibold">· {{ $activity->disease }}</span>
                                                @endif
                                                @if ($activity->amount !== null)
                                                    <span class="font-normal text-gray-500">· UGX {{ number_format((float) $activity->amount) }}</span>
                                                @endif
                                            </p>
                                        </div>

                                        <p class="mt-1 text-xs text-gray-600">Administered: {{ $activity->occurred_on->format('d M Y') }}</p>

                                        <!-- Clinical Details (Drug, Dosage, Next Administration) -->
                                        @if ($activity->drug_administered || $activity->dosage || $activity->next_due_date || $activity->administered_by)
                                            <div class="mt-2.5 flex flex-wrap gap-2 text-xs">
                                                @if ($activity->drug_administered)
                                                    <span class="inline-flex items-center gap-1 rounded-md bg-stone-100 px-2 py-0.5 font-medium text-stone-800">
                                                        <svg class="h-3.5 w-3.5 shrink-0 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                                        </svg>
                                                        <span>{{ $activity->drug_administered }}</span>
                                                        @if ($activity->dosage)
                                                            <span class="text-stone-500">({{ $activity->dosage }})</span>
                                                        @endif
                                                    </span>
                                                @endif

                                                @if ($activity->administered_by)
                                                    <span class="inline-flex items-center gap-1 rounded-md bg-stone-100 px-2 py-0.5 font-medium text-stone-700">
                                                        <svg class="h-3.5 w-3.5 shrink-0 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                        <span>{{ $activity->administered_by }}</span>
                                                    </span>
                                                @endif

                                                @if ($activity->batch_number)
                                                    <span class="inline-flex items-center gap-1 rounded-md bg-stone-100 px-2 py-0.5 font-mono text-[11px] text-stone-600">
                                                        Lot: {{ $activity->batch_number }}
                                                    </span>
                                                @endif

                                                @if ($activity->next_due_date)
                                                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 font-semibold {{ $activity->isOverdue() ? 'bg-red-100 text-red-800' : ($activity->isDueSoon() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        <span>Next Booster: {{ $activity->next_due_date->format('d M Y') }}</span>
                                                        @if ($activity->isOverdue())
                                                            <span class="text-[10px] font-bold uppercase">(Overdue)</span>
                                                        @elseif ($activity->isDueSoon())
                                                            <span class="text-[10px] font-bold uppercase">(Due Soon)</span>
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($activity->notes)
                                            <p class="mt-2 whitespace-pre-line text-xs sm:text-sm text-gray-600 bg-stone-50/70 p-2.5 rounded-lg border border-gray-100">{{ $activity->notes }}</p>
                                        @endif

                                        <p class="mt-2 text-[11px] text-gray-400">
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
                                    @foreach ($activityTypes as $activityType)
                                        @if ($activityType !== \App\Enums\ActivityType::FarmMaintenance)
                                            <option value="{{ $activityType->value }}">{{ $activityType->label() }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="occurred_on" :value="__('Date of administration')" />
                                <x-text-input id="occurred_on" name="occurred_on" type="date" class="mt-1 block w-full" :value="old('occurred_on', now()->format('Y-m-d'))" max="{{ now()->format('Y-m-d') }}" required />
                            </div>

                            <div>
                                <x-input-label for="amount">
                                    <span x-text="type === 'sale' ? 'Sale Price (UGX) *' : (type === 'treatment' ? 'Treatment Cost (UGX)' : 'Vaccination Fee (UGX)')"></span>
                                </x-input-label>
                                <x-text-input id="amount" name="amount" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('amount')" x-bind:required="type === 'sale'" placeholder="e.g. 50000" />
                                <p class="mt-1 text-xs text-gray-500" x-text="type === 'sale' ? 'Required for animal sale.' : 'Optional medical or vet expense.'"></p>
                            </div>
                        </div>

                        <!-- Clinical Details (Vaccination & Treatment) -->
                        <div x-show="type === 'vaccination' || type === 'treatment'" x-transition class="rounded-xl border border-emerald-100 bg-emerald-50/40 p-4 space-y-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Clinical & Medical Specifications</p>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="disease" :value="__('Target Disease / Medical Condition')" />
                                    <x-text-input id="disease" name="disease" type="text" class="mt-1 block w-full" :value="old('disease')" placeholder="e.g. Foot-and-Mouth Disease (FMD), Anthrax, ECF" />
                                </div>

                                <div>
                                    <x-input-label for="drug_administered" :value="__('Vaccine / Drug Administered')" />
                                    <x-text-input id="drug_administered" name="drug_administered" type="text" class="mt-1 block w-full" :value="old('drug_administered')" placeholder="e.g. Aftovaxpur, Oxytetracycline 20%" />
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <x-input-label for="dosage" :value="__('Dosage & Route')" />
                                    <x-text-input id="dosage" name="dosage" type="text" class="mt-1 block w-full" :value="old('dosage')" placeholder="e.g. 2ml Subcutaneous" />
                                </div>

                                <div>
                                    <x-input-label for="next_due_date" :value="__('Next Booster / Follow-up Date')" />
                                    <x-text-input id="next_due_date" name="next_due_date" type="date" class="mt-1 block w-full" :value="old('next_due_date')" />
                                </div>

                                <div>
                                    <x-input-label for="administered_by" :value="__('Administering Vet / Officer')" />
                                    <x-text-input id="administered_by" name="administered_by" type="text" class="mt-1 block w-full" :value="old('administered_by')" placeholder="e.g. Dr. Opio (Veterinary Officer)" />
                                </div>
                            </div>

                            <div x-show="type === 'vaccination'" class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="batch_number" :value="__('Vaccine Batch / Lot No.')" />
                                    <x-text-input id="batch_number" name="batch_number" type="text" class="mt-1 block w-full" :value="old('batch_number')" placeholder="e.g. LOT-2026-FMD" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Additional Clinical & Farmer Notes')" />
                            <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g. Animal reaction, quarantine recommendations, or follow-up instructions">{{ old('notes') }}</textarea>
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
