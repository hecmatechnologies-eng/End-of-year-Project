<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Good to see you, {{ Auth::user()->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ Auth::user()->farm_name ?: 'Farm profile pending' }}{{ Auth::user()->district ? ' · '.Auth::user()->district : '' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('animals.create') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                    Add animal
                </a>
                <a href="{{ route('listings.create') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-emerald-500">
                    Sell an animal
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (! Auth::user()->farm_name || ! Auth::user()->district)
            <div class="flex flex-col gap-4 rounded-xl border border-emerald-200 bg-gradient-to-r from-emerald-50 via-white to-amber-50 p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white shadow-sm">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Step 2: Complete your Farm Profile</h3>
                        <p class="mt-0.5 text-sm text-gray-600">Add your farm name, district, and contact details so other farmers recognize you in the marketplace.</p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-sm transition hover:bg-emerald-500">
                    Complete farm profile &rarr;
                </a>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Animals" :value="$stats['animals']" :hint="$stats['alive'].' currently alive'" />
            <x-stat-card label="Active listings" :value="$stats['listings']" hint="Visible in the marketplace" />
            <x-stat-card label="Unread questions" :value="$stats['unread_messages']" hint="Comments on your listings" />
            <x-stat-card label="Farm activities" :value="$stats['activities']" hint="Lifetime records across your herd" />
        </section>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Your animals</h3>
                            <p class="mt-1 text-sm text-gray-500">The most recent additions to your herd.</p>
                        </div>
                        <a href="{{ route('animals.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">View all</a>
                    </div>

                    @if ($recentAnimals->isEmpty())
                        <div class="mt-5">
                            <x-empty-state title="No animals recorded yet" description="Start by adding an animal profile. Birth, health and sale events will build its history.">
                                <a href="{{ route('animals.create') }}" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-emerald-500">
                                    Add your first animal
                                </a>
                            </x-empty-state>
                        </div>
                    @else
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($recentAnimals as $animal)
                                <a href="{{ route('animals.show', $animal) }}" class="group flex gap-3 rounded-lg border border-gray-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                    <img src="{{ $animal->listing?->cover_photo_url ?? asset('images/animal-placeholder.svg') }}" alt="{{ $animal->name ?? $animal->tag_number }}" class="h-20 w-24 shrink-0 rounded-md object-cover">

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-gray-900 group-hover:text-emerald-800">{{ $animal->name ?: 'Unnamed animal' }}</p>
                                                <p class="mt-0.5 text-xs text-gray-500">{{ $animal->tag_number }}</p>
                                            </div>

                                            <x-enum-badge :value="$animal->status" />
                                        </div>

                                        <p class="mt-2 text-xs text-gray-500">
                                            {{ $animal->species->label() }}{{ $animal->breed ? ' · '.$animal->breed : '' }}
                                        </p>

                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Recent activity</h3>
                            <p class="mt-1 text-sm text-gray-500">Vaccinations, treatments and sales across your herd.</p>
                        </div>
                    </div>

                    @if ($recentActivities->isEmpty())
                        <p class="mt-5 text-sm text-gray-500">No activity has been recorded yet. Open an animal profile to add the first record.</p>
                    @else
                        <div class="mt-4 divide-y divide-gray-100">
                            @foreach ($recentActivities as $activity)
                                <div class="flex items-start justify-between gap-3 py-3">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <x-enum-badge :value="$activity->type" />

                                        <div class="min-w-0">
                                            @if ($activity->animal)
                                                <a href="{{ route('animals.show', $activity->animal) }}" class="truncate text-sm font-medium text-gray-800 hover:text-emerald-700">
                                                    {{ $activity->animal->name ?: $activity->animal->tag_number }}
                                                </a>
                                            @else
                                                <a href="{{ route('activities.index', ['type' => \App\Enums\ActivityType::FarmMaintenance->value]) }}" class="truncate text-sm font-medium text-gray-800 hover:text-emerald-700">
                                                    {{ data_get($activity->metadata, 'category') ?: 'Farm Maintenance' }}
                                                    @if (data_get($activity->metadata, 'location'))
                                                        <span class="text-gray-500 font-normal">· {{ data_get($activity->metadata, 'location') }}</span>
                                                    @endif
                                                </a>
                                            @endif
                                            <p class="mt-0.5 text-xs text-gray-500">
                                                {{ $activity->occurred_on->format('d M Y') }}
                                                @if ($activity->amount !== null)
                                                    · UGX {{ number_format((float) $activity->amount) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <span class="shrink-0 text-xs text-gray-400">{{ $activity->created_at->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <div class="space-y-6">
                <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Buyer questions</h3>
                            <p class="mt-1 text-sm text-gray-500">Unread comments on your listings.</p>
                        </div>
                        @if ($stats['unread_messages'] > 0)
                            <x-badge color="yellow">{{ $stats['unread_messages'] }} new</x-badge>
                        @endif
                    </div>

                    @if ($unreadMessages->isEmpty())
                        <p class="mt-5 text-sm text-gray-500">You have no unread questions right now.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($unreadMessages as $message)
                                <a href="{{ route('listings.show', $message->listing) }}" class="block rounded-lg border border-gray-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-semibold text-gray-800">{{ $message->sender->name }}</p>
                                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $message->body }}</p>
                                    <p class="mt-2 text-xs font-medium text-emerald-700">{{ $message->listing->animal->tag_number }} · {{ $message->listing->animal->name ?: 'Unnamed animal' }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Your listings</h3>
                            <p class="mt-1 text-sm text-gray-500">Animals currently visible to other farmers.</p>
                        </div>
                        <a href="{{ route('listings.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">Marketplace</a>
                    </div>

                    @if ($activeListings->isEmpty())
                        <p class="mt-5 text-sm text-gray-500">You have no active listings. Choose an animal and add photos and a price to start selling.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($activeListings as $listing)
                                <a href="{{ route('listings.show', $listing) }}" class="flex gap-3 rounded-lg border border-gray-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                    <img src="{{ $listing->cover_photo_url }}" alt="{{ $listing->animal->name ?? $listing->animal->tag_number }}" class="h-16 w-20 shrink-0 rounded-md object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-gray-900">{{ $listing->animal->name ?: $listing->animal->tag_number }}</p>
                                        <p class="mt-1 text-sm font-bold text-emerald-700">UGX {{ number_format((float) $listing->asking_price) }}</p>
                                        <p class="mt-1 text-xs text-gray-500">{{ $listing->animal->species->label() }} · {{ $listing->messages_count ?? 0 }} comments</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
