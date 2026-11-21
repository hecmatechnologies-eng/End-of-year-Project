<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ $listing->animal->name ?: $listing->animal->tag_number }}
                    </h2>
                    <x-enum-badge :value="$listing->status" />
                    @if ($isOwner)
                        <x-badge color="orange">Your listing</x-badge>
                    @endif
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $listing->animal->tag_number }} · {{ $listing->animal->species->label() }}{{ $listing->animal->breed ? ' · '.$listing->animal->breed : '' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('listings.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                    Marketplace
                </a>

                @if ($isOwner)
                    <a href="{{ route('listings.edit', $listing) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                        Edit listing
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                @if ($listing->photos->isEmpty())
                    <img src="{{ asset('images/animal-placeholder.svg') }}" alt="{{ $listing->animal->name ?? $listing->animal->tag_number }}" class="h-64 w-full object-cover sm:h-96">
                @elseif ($listing->photos->count() === 1)
                    <img src="{{ $listing->photos->first()->url }}" alt="{{ $listing->animal->name ?? $listing->animal->tag_number }}" class="h-64 w-full object-cover sm:h-96">
                @else
                    <div class="grid grid-cols-2 gap-1">
                        @foreach ($listing->photos as $photo)
                            <img src="{{ $photo->url }}" alt="Photo of {{ $listing->animal->name ?? $listing->animal->tag_number }}" class="h-40 w-full object-cover sm:h-56 {{ $loop->first ? 'col-span-2' : '' }}">
                        @endforeach
                    </div>
                @endif

                <div class="p-5 sm:p-6">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Asking price</p>
                            <p class="mt-1 text-3xl font-bold text-emerald-700">{{ $listing->currency }} {{ number_format((float) $listing->asking_price) }}</p>
                        </div>

                        @if ($listing->status === \App\Enums\ListingStatus::Sold && $listing->sold_at)
                            <p class="text-sm text-gray-500">Sold {{ $listing->sold_at->format('d M Y') }}</p>
                        @else
                            <p class="text-sm text-gray-500">Listed {{ $listing->created_at->diffForHumans() }}</p>
                        @endif
                    </div>

                    <dl class="mt-6 grid grid-cols-2 gap-x-4 gap-y-4 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Species</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $listing->animal->species->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Breed</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $listing->animal->breed ?: 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Sex</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $listing->animal->sex->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Age</dt>
                            <dd class="mt-1 font-medium text-gray-800">
                                {{ $listing->animal->age_in_months !== null ? $listing->animal->age_in_months.' months' : 'Not recorded' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Tag number</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $listing->animal->tag_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-400">Messages</dt>
                            <dd class="mt-1 font-medium text-gray-800">{{ $listing->messages_enabled ? 'Enabled' : 'Disabled' }}</dd>
                        </div>
                    </dl>

                    @if ($listing->description)
                        <div class="mt-6 border-t border-gray-100 pt-5">
                            <h3 class="text-sm font-semibold text-gray-900">About this animal</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $listing->description }}</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Comments</h3>
                        <p class="mt-1 text-sm text-gray-500">Questions from other farmers about this animal.</p>
                    </div>

                    <span class="text-sm text-gray-500">{{ $listing->messages->count() }} comments</span>
                </div>

                @if ($listing->messages->isEmpty())
                    <p class="mt-5 rounded-lg border border-dashed border-gray-200 p-5 text-sm text-gray-500">
                        No comments yet.
                    </p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($listing->messages as $message)
                            <article class="rounded-lg border border-gray-100 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-100 text-xs font-bold text-gray-600">
                                            {{ strtoupper(substr($message->sender->name, 0, 1)) }}
                                        </span>

                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $message->sender->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $message->sender->farm_name }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if ($unreadMessageIds->contains($message->id))
                                            <x-badge color="yellow">New</x-badge>
                                        @endif
                                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $message->body }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if ($canMessage)
                    <form method="POST" action="{{ route('listings.messages.store', $listing) }}" class="mt-6 border-t border-gray-100 pt-5">
                        @csrf

                        <x-input-label for="body" :value="__('Ask the seller a question')" />
                        <textarea id="body" name="body" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g. Is this animal still available? Can I visit this week?" required>{{ old('body') }}</textarea>

                        <div class="mt-3 flex justify-end">
                            <x-primary-button>Post comment</x-primary-button>
                        </div>
                    </form>
                @elseif (Auth::guest())
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 bg-stone-50 p-4 text-sm text-gray-700">
                        <span>Sign in as a farmer to ask the seller a question.</span>
                        <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-900">Sign in &rarr;</a>
                    </div>
                @elseif (! $isOwner)
                    <p class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        @if ($listing->status !== \App\Enums\ListingStatus::Active)
                            This listing is no longer active, so new comments are closed.
                        @else
                            The seller has turned off comments for this listing.
                        @endif
                    </p>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-base font-semibold text-gray-900">Seller</h3>

                <div class="mt-4 flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-base font-bold text-emerald-700">
                        {{ strtoupper(substr($listing->animal->owner->name, 0, 1)) }}
                    </span>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-gray-900">{{ $listing->animal->owner->farm_name }}</p>
                        <p class="truncate text-xs text-gray-500">{{ $listing->animal->owner->name }}</p>
                    </div>
                </div>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-gray-500">District</dt>
                        <dd class="font-medium text-gray-800">{{ $listing->animal->owner->district }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-gray-500">Village</dt>
                        <dd class="font-medium text-gray-800">{{ $listing->animal->owner->village ?: 'Not set' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-gray-500">Phone</dt>
                        <dd class="font-medium text-gray-800">
                            @if ($listing->animal->owner->phone)
                                <a href="tel:{{ $listing->animal->owner->phone }}" class="text-emerald-700 hover:text-emerald-900">{{ $listing->animal->owner->phone }}</a>
                            @else
                                Not set
                            @endif
                        </dd>
                    </div>
                </dl>

                @if (! $isOwner)
                    <p class="mt-5 rounded-lg bg-stone-50 p-3 text-xs leading-5 text-gray-500">
                        Please inspect the animal and agree on the sale before exchanging payment.
                    </p>
                @endif
            </section>

            <!-- Social Share Component -->
            <x-social-share
                :url="url()->current()"
                :title="$listing->animal->name ?: ($listing->animal->species->value . ' - ' . $listing->animal->tag_number)"
                :text="'Check out this ' . $listing->animal->species->value . ' (' . ($listing->animal->breed ?: 'Breed') . ') listed for sale in ' . ($listing->animal->owner->district ?: 'Teso') . ' on Tulime Livestock Marketplace for UGX ' . number_format($listing->asking_price)"
            />

            @if ($isOwner)
                <section class="rounded-xl border border-red-100 bg-red-50/60 p-5">
                    <h3 class="text-base font-semibold text-red-900">Manage listing</h3>
                    <p class="mt-2 text-sm leading-6 text-red-700">
                        Removing the listing keeps the animal record on your farm. You can list it again later.
                    </p>

                    <form method="POST" action="{{ route('listings.destroy', $listing) }}" class="mt-4" onsubmit="return confirm('Remove this listing from the marketplace?');">
                        @csrf
                        @method('delete')

                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-red-500">
                            Remove listing
                        </button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
</x-app-layout>
