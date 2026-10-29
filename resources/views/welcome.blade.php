<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Tulime Livestock System') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-gradient-to-br from-emerald-50 via-stone-50 to-amber-50">
            <header class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <x-application-logo class="h-10 w-10 text-emerald-600" />
                    <span class="leading-tight">
                        <span class="block text-lg font-bold text-gray-900">Tulime</span>
                        <span class="block text-[11px] font-medium uppercase tracking-wide text-gray-500">Livestock System</span>
                    </span>
                </a>

                <nav class="flex items-center gap-3 text-sm font-medium">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-white transition hover:bg-emerald-500">
                            Go to dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-gray-600 transition hover:text-gray-900">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-white transition hover:bg-emerald-500">
                            Create farm account
                        </a>
                    @endauth
                </nav>
            </header>

            <main class="mx-auto max-w-7xl px-4 pb-16 pt-10 sm:px-6 lg:px-8 lg:pt-16">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <section>
                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-white/70 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-700">
                            Built for Teso livestock farmers
                        </span>

                        <h1 class="mt-5 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                            Keep better records.
                            <span class="block text-emerald-700">Sell with confidence.</span>
                        </h1>

                        <p class="mt-5 max-w-xl text-lg leading-8 text-gray-600">
                            Tulime brings your herd records and local livestock market together in one simple, mobile-friendly system.
                            Track births, vaccinations, treatments and sales, then list an animal for other farmers to see.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-md bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500">
                                    Open my farm
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="rounded-md bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500">
                                    Register your farm
                                </a>
                                <a href="{{ route('login') }}" class="rounded-md border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                                    I already have an account
                                </a>
                            @endauth
                        </div>
                    </section>

                    <section class="relative">
                        <div class="rounded-2xl border border-emerald-100 bg-white/80 p-6 shadow-xl backdrop-blur">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Farm snapshot</p>
                                    <p class="mt-1 text-lg font-bold text-gray-900">Arapai Mixed Farm</p>
                                </div>
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Soroti</span>
                            </div>

                            <div class="mt-6 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-emerald-50 p-4">
                                    <p class="text-3xl font-bold text-emerald-700">24</p>
                                    <p class="mt-1 text-sm font-medium text-emerald-900">Animals recorded</p>
                                </div>
                                <div class="rounded-xl bg-amber-50 p-4">
                                    <p class="text-3xl font-bold text-amber-700">6</p>
                                    <p class="mt-1 text-sm font-medium text-amber-900">Animals for sale</p>
                                </div>
                            </div>

                            <div class="mt-4 space-y-3">
                                <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-3">
                                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Vaccination recorded</p>
                                        <p class="text-xs text-gray-500">TYLI-0241 &middot; 2 days ago</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-3">
                                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8m-8 4h5m6-4a8 8 0 11-16 0 8 8 0 0116 0Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">New buyer question</p>
                                        <p class="text-xs text-gray-500">"Is this heifer still available?"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <section class="mt-16 grid gap-5 md:grid-cols-3">
                    <article class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5A2.5 2.5 0 016.5 5h11A2.5 2.5 0 0120 7.5v9a2.5 2.5 0 01-2.5 2.5h-11A2.5 2.5 0 014 16.5v-9Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9h8M8 13h5" />
                            </svg>
                        </div>
                        <h2 class="mt-4 text-base font-semibold text-gray-900">Animal profiles</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-600">
                            Give every animal a tag, birth date and breed record. Vaccinations, treatments and sales stay on its timeline.
                        </p>
                    </article>

                    <article class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M5 7l1 12h12l1-12M9 7V5a3 3 0 016 0v2" />
                            </svg>
                        </div>
                        <h2 class="mt-4 text-base font-semibold text-gray-900">Local marketplace</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-600">
                            Make an existing animal visible to other farmers. Add photos, set a price and manage the listing when it sells.
                        </p>
                    </article>

                    <article class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6 3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v9a2 2 0 002 2h1v3Z" />
                            </svg>
                        </div>
                        <h2 class="mt-4 text-base font-semibold text-gray-900">Questions on the listing</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-600">
                            Buyers comment directly on a listing. Owners see every question in one place and can turn messages on or off.
                        </p>
                    </article>
                </section>
            </main>

            <footer class="border-t border-emerald-100/70 bg-white/50">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-6 text-xs text-gray-500 sm:flex-row sm:px-6 lg:px-8">
                    <p>{{ config('app.name') }}</p>
                    <p>Records for healthier herds and fairer local sales.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
