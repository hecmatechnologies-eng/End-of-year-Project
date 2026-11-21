<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between" x-data="{ logModalOpen: false }">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                        Herd Health & Operations
                    </span>
                </div>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-gray-900">
                    Farm Activities Ledger
                </h2>
                <p class="mt-0.5 text-sm text-gray-500">
                    Comprehensive log of vaccinations, clinical treatments, booster schedules, and animal sales.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button
                    @click="$dispatch('open-log-modal')"
                    type="button"
                    class="vibe-btn vibe-btn-primary vibe-btn-md tactile-press shadow-xs"
                >
                    <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Record Activity</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{ logModalOpen: false }" @open-log-modal.window="logModalOpen = true">
        <!-- 4 Metric Cards Banner (Skill: 08-data-displays-feedback) -->
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-gray-200/90 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Total Activities</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>
                <p class="tabular-nums mt-3 text-3xl font-extrabold text-gray-900">{{ number_format($stats['total']) }}</p>
                <p class="mt-1 text-xs text-gray-500">Lifetime farm events</p>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Vaccinations</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </span>
                </div>
                <p class="tabular-nums mt-3 text-3xl font-extrabold text-emerald-700">{{ number_format($stats['vaccinations']) }}</p>
                <p class="mt-1 text-xs text-emerald-600 font-medium">Preventative herd doses</p>
            </div>

            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-sky-800">Treatments</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 text-sky-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </span>
                </div>
                <p class="tabular-nums mt-3 text-3xl font-extrabold text-sky-700">{{ number_format($stats['treatments']) }}</p>
                <p class="mt-1 text-xs text-sky-600 font-medium">Medical care records</p>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-800">Boosters Due Soon</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </span>
                </div>
                <p class="tabular-nums mt-3 text-3xl font-extrabold text-amber-700">{{ number_format($stats['upcoming_due']) }}</p>
                <p class="mt-1 text-xs text-amber-700 font-medium">Within the next 30 days</p>
            </div>
        </section>

        <!-- Filters & Search Toolbar -->
        <section class="rounded-2xl border border-gray-200/90 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('activities.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <!-- Activity Type Filter Pills -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <a
                        href="{{ route('activities.index', array_filter(['search' => $search, 'due' => $onlyDue ? '1' : null])) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ empty($selectedType) ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
                    >
                        All ({{ $stats['total'] }})
                    </a>

                    @foreach ($activityTypes as $type)
                        <a
                            href="{{ route('activities.index', array_filter(['type' => $type->value, 'search' => $search, 'due' => $onlyDue ? '1' : null])) }}"
                            class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $selectedType === $type->value ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
                        >
                            {{ $type->label() }}
                        </a>
                    @endforeach

                    <!-- Upcoming Boosters Toggle Pill -->
                    <a
                        href="{{ route('activities.index', array_filter(['type' => $selectedType, 'search' => $search, 'due' => $onlyDue ? null : '1'])) }}"
                        class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-bold transition border {{ $onlyDue ? 'bg-amber-500 border-amber-600 text-white shadow-xs' : 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' }}"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span>Due in 30 Days</span>
                        @if ($stats['upcoming_due'] > 0)
                            <span class="rounded-full bg-white/30 px-1.5 py-0.2 text-[10px]">{{ $stats['upcoming_due'] }}</span>
                        @endif
                    </a>
                </div>

                <!-- Search Input -->
                <div class="flex items-center gap-2">
                    <div class="relative w-full sm:w-64">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Tag, drug, or disease..."
                            class="block w-full rounded-lg border-gray-300 pl-9 pr-3 py-1.5 text-xs text-gray-900 placeholder:text-gray-400 focus:border-emerald-600 focus:ring-emerald-600"
                        />
                    </div>

                    @if ($selectedType)
                        <input type="hidden" name="type" value="{{ $selectedType }}" />
                    @endif
                    @if ($onlyDue)
                        <input type="hidden" name="due" value="1" />
                    @endif

                    <button type="submit" class="vibe-btn vibe-btn-secondary vibe-btn-sm">
                        Filter
                    </button>

                    @if ($search || $selectedType || $onlyDue)
                        <a href="{{ route('activities.index') }}" class="text-xs text-gray-500 hover:text-emerald-700 underline font-medium">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Activities Data Grid (Skill: 08-data-displays-feedback) -->
        <section class="rounded-2xl border border-gray-200/90 bg-white shadow-xs overflow-hidden">
            @if ($activities->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-gray-900">No activities match your filters</h3>
                    <p class="mt-1 text-sm text-gray-500">Record vaccinations, medical treatments, and animal sales to populate your herd ledger.</p>
                    <div class="mt-5">
                        <button
                            @click="logModalOpen = true"
                            type="button"
                            class="vibe-btn vibe-btn-primary vibe-btn-md shadow-xs"
                        >
                            + Record First Activity
                        </button>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-gray-100 bg-stone-50/70 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Animal / Scope</th>
                                <th scope="col" class="px-4 py-3.5">Type &amp; Subject</th>
                                <th scope="col" class="px-4 py-3.5">Details &amp; Specifications</th>
                                <th scope="col" class="px-4 py-3.5">Date</th>
                                <th scope="col" class="px-4 py-3.5">Next Due / Follow-up</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Fee / Cost</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($activities as $activity)
                                <tr class="hover:bg-stone-50/60 transition">
                                    <!-- Animal / Scope -->
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if ($activity->animal)
                                            <div class="flex items-center gap-2.5">
                                                <a href="{{ route('animals.show', $activity->animal) }}" class="group flex items-center gap-2.5">
                                                    <div class="h-8 w-8 rounded-lg bg-emerald-100/70 flex items-center justify-center text-xs font-bold text-emerald-800">
                                                        {{ strtoupper(substr($activity->animal->species->value, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-gray-900 group-hover:text-emerald-700 transition">
                                                            {{ $activity->animal->tag_number }}
                                                        </p>
                                                        <p class="text-[10px] text-gray-500 capitalize">
                                                            {{ $activity->animal->species->label() }} • {{ $activity->animal->breed ?: 'Local breed' }}
                                                        </p>
                                                    </div>
                                                </a>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-2.5">
                                                <div class="h-8 w-8 rounded-lg bg-stone-100 flex items-center justify-center text-stone-600">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-900">Farm-wide</p>
                                                    <p class="text-[10px] text-gray-500">
                                                        {{ data_get($activity->metadata, 'location') ?: 'General Farm' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Type & Subject -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div>
                                            <x-enum-badge :value="$activity->type" />
                                            @if ($activity->disease)
                                                <p class="mt-1 font-semibold text-gray-900">{{ $activity->disease }}</p>
                                            @elseif ($activity->type === \App\Enums\ActivityType::FarmMaintenance && data_get($activity->metadata, 'category'))
                                                <p class="mt-1 font-semibold text-gray-900">{{ data_get($activity->metadata, 'category') }}</p>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Details & Specifications -->
                                    <td class="px-4 py-4">
                                        <div class="space-y-0.5">
                                            @if ($activity->drug_administered)
                                                <p class="inline-flex items-center gap-1 font-semibold text-gray-900">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                                    </svg>
                                                    <span>{{ $activity->drug_administered }}</span>
                                                    @if ($activity->dosage)
                                                        <span class="text-gray-500 font-normal">({{ $activity->dosage }})</span>
                                                    @endif
                                                </p>
                                            @elseif (data_get($activity->metadata, 'materials'))
                                                <p class="font-semibold text-gray-900">
                                                    {{ data_get($activity->metadata, 'materials') }}
                                                </p>
                                            @endif

                                            @if ($activity->administered_by)
                                                <p class="flex items-center gap-1 text-[11px] text-gray-500">
                                                    <svg class="h-3 w-3 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    <span>{{ $activity->administered_by }}</span>
                                                </p>
                                            @endif

                                            @if ($activity->batch_number)
                                                <p class="text-[10px] font-mono text-gray-400">
                                                    Lot: {{ $activity->batch_number }}
                                                </p>
                                            @endif

                                            @if ($activity->notes)
                                                <p class="text-[11px] text-gray-600 line-clamp-1 italic">
                                                    "{{ $activity->notes }}"
                                                </p>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Date Administered -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="tabular-nums font-semibold text-gray-800">{{ $activity->occurred_on->format('d M Y') }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $activity->occurred_on->diffForHumans() }}</p>
                                    </td>

                                    <!-- Next Booster / Follow-up -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if ($activity->next_due_date)
                                            <div class="inline-flex flex-col">
                                                <span class="tabular-nums font-bold {{ $activity->isOverdue() ? 'text-red-700' : ($activity->isDueSoon() ? 'text-amber-700' : 'text-emerald-700') }}">
                                                    {{ $activity->next_due_date->format('d M Y') }}
                                                </span>
                                                @if ($activity->isOverdue())
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600">
                                                        <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                        </svg>
                                                        <span>{{ $activity->type === \App\Enums\ActivityType::FarmMaintenance ? 'Overdue maintenance' : 'Overdue booster' }}</span>
                                                    </span>
                                                @elseif ($activity->isDueSoon())
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-600">
                                                        <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                        </svg>
                                                        <span>Due in {{ now()->diffInDays($activity->next_due_date) }}d</span>
                                                    </span>
                                                @else
                                                    <span class="text-[10px] text-gray-400">
                                                        {{ $activity->type === \App\Enums\ActivityType::FarmMaintenance ? 'Scheduled maintenance' : 'Scheduled booster' }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>

                                    <!-- Fee / Amount -->
                                    <td class="px-4 py-4 whitespace-nowrap text-right">
                                        @if ($activity->amount !== null)
                                            <p class="tabular-nums font-bold text-gray-900">
                                                UGX {{ number_format((float) $activity->amount) }}
                                            </p>
                                            <p class="text-[10px] text-gray-500">
                                                {{ match ($activity->type) {
                                                    \App\Enums\ActivityType::Sale => 'Sale Price',
                                                    \App\Enums\ActivityType::FarmMaintenance => 'Maintenance Cost',
                                                    default => 'Medical Fee',
                                                } }}
                                            </p>
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>

                                    <!-- Action -->
                                    <td class="px-5 py-4 whitespace-nowrap text-right">
                                        @if ($activity->animal)
                                            <a
                                                href="{{ route('animals.show', $activity->animal) }}"
                                                class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-900 transition"
                                            >
                                                <span>Profile</span>
                                                <span>&rarr;</span>
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">Farm-wide</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($activities->hasPages())
                    <div class="border-t border-gray-100 p-4">
                        {{ $activities->links() }}
                    </div>
                @endif
            @endif
        </section>

        <!-- Quick Log Modal Dialog (Skill: 07-overlays-dialogs-sheets) -->
        <div
            x-show="logModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            style="display: none;"
        >
            <div
                x-show="logModalOpen"
                x-transition:enter="transition-opacity ease-linear duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="logModalOpen = false"
                class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="logModalOpen"
                    x-transition:enter="transition ease-out duration-250 transform"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150 transform"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative w-full max-w-xl rounded-2xl bg-white p-6 shadow-2xl ring-1 ring-gray-900/10"
                    x-data="{ type: 'vaccination' }"
                >
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-emerald-800">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </span>
                            <h3 class="text-base font-bold text-gray-900">Record Farm Activity</h3>
                        </div>
                        <button @click="logModalOpen = false" class="rounded-lg p-1 text-gray-400 hover:text-gray-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('activities.store') }}" class="mt-4 space-y-4">
                        @csrf

                        <!-- Animal Selector (hidden for Farm Maintenance) -->
                        <div x-show="type !== 'farm_maintenance'">
                            <x-input-label for="animal_id" :value="__('Select Animal from Herd *')" />
                            <select id="animal_id" name="animal_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-xs sm:text-sm" :required="type !== 'farm_maintenance'">
                                <option value="" disabled selected>Select an active animal...</option>
                                @foreach ($myAnimals as $animal)
                                    <option value="{{ $animal->id }}">
                                        Tag {{ $animal->tag_number }} — {{ ucfirst($animal->species->value) }} ({{ $animal->breed ?: 'Local breed' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Activity Type & Date -->
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <x-input-label for="modal_type" :value="__('Activity Type *')" />
                                <select id="modal_type" name="type" x-model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-xs sm:text-sm" required>
                                    @foreach ($activityTypes as $type)
                                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="modal_occurred_on" :value="__('Date of Event *')" />
                                <x-text-input id="modal_occurred_on" name="occurred_on" type="date" class="mt-1 block w-full text-xs sm:text-sm" :value="now()->format('Y-m-d')" max="{{ now()->format('Y-m-d') }}" required />
                            </div>
                        </div>

                        <!-- Clinical Specifications Section -->
                        <div x-show="type === 'vaccination' || type === 'treatment'" x-transition class="rounded-xl border border-emerald-100 bg-emerald-50/40 p-3.5 space-y-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Clinical Specifications</p>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="modal_disease" :value="__('Target Disease / Condition')" />
                                    <x-text-input id="modal_disease" name="disease" type="text" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination' && type !== 'treatment'" placeholder="e.g. Foot-and-Mouth Disease, ECF" />
                                </div>
                                <div>
                                    <x-input-label for="modal_drug" :value="__('Drug / Vaccine Name')" />
                                    <x-text-input id="modal_drug" name="drug_administered" type="text" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination' && type !== 'treatment'" placeholder="e.g. Aftovaxpur, Oxytetracycline" />
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-3">
                                <div>
                                    <x-input-label for="modal_dosage" :value="__('Dosage & Route')" />
                                    <x-text-input id="modal_dosage" name="dosage" type="text" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination' && type !== 'treatment'" placeholder="e.g. 2ml Subcut." />
                                </div>
                                <div>
                                    <x-input-label for="modal_next_due" :value="__('Next Booster Date')" />
                                    <x-text-input id="modal_next_due" name="next_due_date" type="date" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination' && type !== 'treatment'" />
                                </div>
                                <div>
                                    <x-input-label for="modal_vet" :value="__('Administering Vet')" />
                                    <x-text-input id="modal_vet" name="administered_by" type="text" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination' && type !== 'treatment'" placeholder="e.g. Dr. Opio" />
                                </div>
                            </div>

                            <div x-show="type === 'vaccination'" class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="modal_batch" :value="__('Vaccine Lot Number')" />
                                    <x-text-input id="modal_batch" name="batch_number" type="text" class="mt-1 block w-full text-xs" x-bind:disabled="type !== 'vaccination'" placeholder="e.g. LOT-2026-FMD" />
                                </div>
                            </div>
                        </div>

                        <!-- Farm Maintenance Specifications Section -->
                        <div x-show="type === 'farm_maintenance'" x-transition class="rounded-xl border border-stone-200 bg-stone-50/70 p-3.5 space-y-3" style="display: none;">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-700">Farm Maintenance Details</p>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="modal_maint_category" :value="__('Maintenance Category *')" />
                                    <select
                                        id="modal_maint_category"
                                        name="metadata[category]"
                                        x-bind:disabled="type !== 'farm_maintenance'"
                                        x-bind:required="type === 'farm_maintenance'"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-xs"
                                    >
                                        <option value="" disabled selected>Select category...</option>
                                        <option value="Fence & Paddock Repair">Fence &amp; Paddock Repair</option>
                                        <option value="Kraal & Pen Cleaning">Kraal &amp; Pen Cleaning / Spraying</option>
                                        <option value="Water System & Borehole">Water System &amp; Borehole</option>
                                        <option value="Dip Tank & Cattle Crush">Dip Tank &amp; Cattle Crush</option>
                                        <option value="Feed & Pasture Management">Feed &amp; Pasture Management</option>
                                        <option value="Equipment & Tools">Equipment &amp; Tools</option>
                                        <option value="Other Maintenance">Other Maintenance</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="modal_maint_location" :value="__('Farm Area / Facility')" />
                                    <x-text-input
                                        id="modal_maint_location"
                                        name="metadata[location]"
                                        type="text"
                                        class="mt-1 block w-full text-xs"
                                        x-bind:disabled="type !== 'farm_maintenance'"
                                        placeholder="e.g. East Paddock, Main Kraal"
                                    />
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-3">
                                <div>
                                    <x-input-label for="modal_maint_materials" :value="__('Materials / Supplies Used')" />
                                    <x-text-input
                                        id="modal_maint_materials"
                                        name="metadata[materials]"
                                        type="text"
                                        class="mt-1 block w-full text-xs"
                                        x-bind:disabled="type !== 'farm_maintenance'"
                                        placeholder="e.g. Barbed wire, 20L acaricide"
                                    />
                                </div>
                                <div>
                                    <x-input-label for="modal_maint_by" :value="__('Performed By')" />
                                    <x-text-input
                                        id="modal_maint_by"
                                        name="administered_by"
                                        type="text"
                                        class="mt-1 block w-full text-xs"
                                        x-bind:disabled="type !== 'farm_maintenance'"
                                        placeholder="e.g. Farm staff or contractor"
                                    />
                                </div>
                                <div>
                                    <x-input-label for="modal_maint_next" :value="__('Next Scheduled Date')" />
                                    <x-text-input
                                        id="modal_maint_next"
                                        name="next_due_date"
                                        type="date"
                                        class="mt-1 block w-full text-xs"
                                        x-bind:disabled="type !== 'farm_maintenance'"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Amount (Financial) -->
                        <div>
                            <x-input-label for="modal_amount">
                                <span x-text="type === 'sale' ? 'Sale Price (UGX) *' : (type === 'treatment' ? 'Treatment Cost (UGX)' : (type === 'farm_maintenance' ? 'Maintenance Cost (UGX)' : 'Vaccine Fee (UGX)'))"></span>
                            </x-input-label>
                            <x-text-input id="modal_amount" name="amount" type="number" min="0" step="1" class="mt-1 block w-full text-xs sm:text-sm" x-bind:required="type === 'sale'" placeholder="e.g. 150000" />
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="modal_notes">
                                <span x-text="type === 'farm_maintenance' ? 'Work Summary / Details' : 'Notes & Observations (optional)'"></span>
                            </x-input-label>
                            <textarea id="modal_notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-xs sm:text-sm" x-bind:placeholder="type === 'farm_maintenance' ? 'Describe the repair, cleaning, or maintenance carried out' : 'Notes, reaction, or buyer details'"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button @click="logModalOpen = false" type="button" class="vibe-btn vibe-btn-secondary vibe-btn-sm">
                                Cancel
                            </button>
                            <button type="submit" class="vibe-btn vibe-btn-primary vibe-btn-sm">
                                Save to Farm Ledger
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
