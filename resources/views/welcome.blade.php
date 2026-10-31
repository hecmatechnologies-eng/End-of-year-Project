<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Tulime Livestock System') }} — Modern Herd Records & Agricultural Marketplace</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-emerald-50/70 via-stone-50 to-amber-50/40 font-sans text-gray-900 antialiased selection:bg-emerald-500 selection:text-white">
        <!-- Floating Navigation Header -->
        <header class="sticky top-0 z-50 border-b border-emerald-100/70 bg-white/80 backdrop-blur-md transition-all">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2">
                    <x-application-logo class="h-9 w-9 transition-transform group-hover:scale-105" />
                    <span class="leading-tight">
                        <span class="block text-lg font-bold tracking-tight text-gray-900">Tulime</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-emerald-700">Livestock System</span>
                    </span>
                </a>

                <!-- Navigation Links / Actions -->
                <nav class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('listings.index') }}" class="vibe-btn vibe-btn-ghost vibe-btn-sm text-gray-600 hover:text-gray-900">
                        Marketplace
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="vibe-btn vibe-btn-primary vibe-btn-sm">
                            <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="vibe-btn vibe-btn-secondary vibe-btn-sm">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="vibe-btn vibe-btn-primary vibe-btn-sm">
                            Create account
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <section class="pb-16 pt-12 sm:pt-16 lg:pb-24 lg:pt-20">
                <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-8">
                    <!-- Left Column: Copy & CTA -->
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200/90 bg-emerald-50/80 px-3.5 py-1 text-xs font-semibold text-emerald-800 shadow-xs">
                            <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Dedicated to Teso Livestock Farmers • Uganda</span>
                        </div>

                        <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                            Keep better records.
                            <span class="block text-emerald-700">Sell with real confidence.</span>
                        </h1>

                        <p class="mt-6 max-w-2xl text-lg leading-relaxed text-gray-600 sm:text-xl">
                            Tulime brings complete livestock health records and a transparent peer-to-peer agricultural marketplace together in one simple, mobile-friendly platform. Track births, vaccinations, treatments, and sales—then connect directly with verified local buyers.
                        </p>

                        <!-- Call-To-Action Primitives -->
                        <div class="mt-8 flex flex-wrap items-center gap-3.5 sm:gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="vibe-btn vibe-btn-primary vibe-btn-lg">
                                    <span>Go to Farm Dashboard</span>
                                    <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </a>
                                <a href="{{ route('listings.index') }}" class="vibe-btn vibe-btn-secondary vibe-btn-lg">
                                    <span>Browse Marketplace</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="vibe-btn vibe-btn-primary vibe-btn-lg">
                                    <span>Get started for free</span>
                                    <svg class="h-4 w-4 shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                                <a href="{{ route('listings.index') }}" class="vibe-btn vibe-btn-secondary vibe-btn-lg">
                                    <span>View live marketplace</span>
                                </a>
                            @endauth
                        </div>

                        <!-- Micro Trust Metrics -->
                        <div class="mt-10 grid grid-cols-3 gap-4 border-t border-emerald-100/80 pt-6 sm:gap-6">
                            <div>
                                <p class="tabular-numbers text-2xl font-extrabold text-gray-900 sm:text-3xl">8</p>
                                <p class="mt-0.5 text-xs font-medium text-gray-500">Teso Districts Supported</p>
                            </div>
                            <div>
                                <p class="tabular-numbers text-2xl font-extrabold text-emerald-700 sm:text-3xl">0 UGX</p>
                                <p class="mt-0.5 text-xs font-medium text-gray-500">Middleman Fees</p>
                            </div>
                            <div>
                                <p class="tabular-numbers text-2xl font-extrabold text-gray-900 sm:text-3xl">100%</p>
                                <p class="mt-0.5 text-xs font-medium text-gray-500">Verified Animal History</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Animated "Fake App Recording" Hero Demo Card -->
                    <div class="lg:col-span-5" x-data="tulimeDemo()" x-init="start()">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            <!-- Background Glow Effect -->
                            <div class="demo-glow-bg" aria-hidden="true"></div>

                            <!-- Browser Window Frame -->
                            <div class="demo-window">
                                <!-- Chrome bar -->
                                <div class="demo-window__chrome">
                                    <span class="demo-window__dot" style="background:#ff5f57"></span>
                                    <span class="demo-window__dot" style="background:#ffbd2e"></span>
                                    <span class="demo-window__dot" style="background:#28c840"></span>
                                    <span class="demo-window__addressbar">tulime.app/dashboard</span>
                                </div>

                                <!-- App screen body -->
                                <div class="demo-screen flex relative" style="min-height: 330px;">
                                    <!-- Sidebar nav -->
                                    <nav class="demo-sidebar hidden sm:flex flex-col gap-1 select-none" aria-hidden="true">
                                        <div class="px-2 pb-2.5 mb-1 border-b border-gray-100 flex items-center gap-1.5">
                                            <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">Tulime</span>
                                        </div>
                                        <!-- Nav items -->
                                        <div class="demo-nav-item" :class="{ 'active': step === 0 }">
                                            <svg class="h-3.5 w-3.5 shrink-0" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                                            <span>Dashboard</span>
                                        </div>
                                        <div class="demo-nav-item" :class="{ 'active': step >= 1 && step <= 3 }">
                                            <svg class="h-3.5 w-3.5 shrink-0" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                                            <span>My Herd</span>
                                        </div>
                                        <div class="demo-nav-item" :class="{ 'active': step >= 4 }">
                                            <svg class="h-3.5 w-3.5 shrink-0" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            <span>Market</span>
                                        </div>
                                        <div class="demo-nav-item mt-auto text-gray-400">
                                            <svg class="h-3.5 w-3.5 shrink-0" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Profile</span>
                                        </div>
                                    </nav>

                                    <!-- Main Content Area -->
                                    <div class="flex-1 p-4 relative overflow-hidden select-none">
                                        <!-- Step 0: Farm Overview -->
                                        <div x-show="step === 0" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="space-y-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Arapai Farm • Soroti</p>
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                                    Online
                                                </span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2.5">
                                                <div class="rounded-xl border border-emerald-100 bg-white p-3 shadow-xs">
                                                    <p class="tabular-numbers text-2xl font-extrabold text-emerald-700">24</p>
                                                    <p class="text-[11px] font-semibold text-gray-800">Total Animals</p>
                                                    <p class="text-[10px] text-gray-500">Cattle & Goats</p>
                                                </div>
                                                <div class="rounded-xl border border-amber-100 bg-white p-3 shadow-xs">
                                                    <p class="tabular-numbers text-2xl font-extrabold text-amber-600">6</p>
                                                    <p class="text-[11px] font-semibold text-gray-800">In Market</p>
                                                    <p class="text-[10px] text-gray-500">Peer Listings</p>
                                                </div>
                                            </div>
                                            <div class="rounded-lg border border-gray-100 bg-white p-2.5 flex items-center gap-2.5">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700 text-xs font-bold">✓</span>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Vaccination Up-to-Date</p>
                                                    <p class="text-[10px] text-gray-500">Next FMD booster in 18 days</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Steps 1-3: Herd Registry & Add Animal -->
                                        <div x-show="step >= 1 && step <= 3" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-2">
                                            <div class="flex items-center justify-between mb-2">
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Herd Registry</p>
                                                <div
                                                    class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-[11px] font-bold text-white transition-all shadow-xs"
                                                    :class="step === 1 ? 'bg-emerald-600 scale-105 ring-2 ring-emerald-400 shadow-md' : 'bg-emerald-600'"
                                                >
                                                    <span>+ Add Animal</span>
                                                </div>
                                            </div>

                                            <div class="demo-animal-card">
                                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-100 font-bold text-[10px] text-amber-800">
                                                    🐮
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Zebu Bull • TYLI-001</p>
                                                    <p class="text-[10px] text-gray-500">Cattle • 3 yrs • Soroti</p>
                                                </div>
                                                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700">Healthy</span>
                                            </div>

                                            <div class="demo-animal-card">
                                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-sky-100 font-bold text-[10px] text-sky-800">
                                                    🐮
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Ankole Cow • TYLI-004</p>
                                                    <p class="text-[10px] text-gray-500">Cattle • 5 yrs • Soroti</p>
                                                </div>
                                                <span class="rounded bg-amber-50 px-1.5 py-0.5 text-[9px] font-bold text-amber-700">For Sale</span>
                                            </div>

                                            <!-- New animal added appears at step 3 -->
                                            <div x-show="step === 3" x-transition:enter="demo-card-appear" class="demo-animal-card highlighted">
                                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 font-bold text-[10px] text-emerald-800">
                                                    🐐
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Boer Goat • TYLI-025</p>
                                                    <p class="text-[10px] text-gray-500">Goat • 1 yr • Soroti</p>
                                                </div>
                                                <span class="demo-badge-pop rounded bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold text-emerald-800">New ✓</span>
                                            </div>

                                            <!-- Step 2: Overlay Form for Adding Animal -->
                                            <div
                                                x-show="step === 2"
                                                x-transition:enter="transition ease-out duration-150"
                                                x-transition:enter-start="opacity-0 scale-95"
                                                x-transition:enter-end="opacity-100 scale-100"
                                                class="absolute inset-2 z-20 flex flex-col justify-between rounded-xl border border-emerald-200 bg-white/95 p-3.5 shadow-xl backdrop-blur-sm"
                                            >
                                                <div>
                                                    <div class="flex items-center justify-between border-b border-gray-100 pb-1.5">
                                                        <p class="text-[11px] font-bold text-gray-900">Register New Animal</p>
                                                        <span class="text-[9px] font-semibold text-emerald-700">Farm Tag Scoped</span>
                                                    </div>
                                                    <div class="mt-2.5 space-y-1.5">
                                                        <div class="rounded border border-emerald-300 bg-emerald-50/70 px-2 py-1 text-[10px] text-emerald-950 font-medium">
                                                            Tag: <strong class="text-emerald-800">TYLI-025</strong>
                                                        </div>
                                                        <div class="rounded border border-gray-200 bg-gray-50 px-2 py-1 text-[10px] text-gray-700 font-medium">
                                                            Species: <strong>Goat</strong> • Breed: <strong>Boer</strong>
                                                        </div>
                                                        <div class="rounded border border-gray-200 bg-gray-50 px-2 py-1 text-[10px] text-gray-700 font-medium">
                                                            Sex: <strong>Male</strong> • Birth: <strong>May 2025</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="w-full rounded-lg bg-emerald-600 py-1.5 text-center text-[11px] font-bold text-white shadow-sm ring-2 ring-emerald-400"
                                                >
                                                    Save to Herd Registry
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Steps 4-6: Marketplace Listing View -->
                                        <div x-show="step >= 4" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-2.5">
                                            <div class="flex items-center justify-between mb-1">
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Peer Marketplace</p>
                                                <span class="text-[10px] font-semibold text-emerald-700">Teso Farmers</span>
                                            </div>

                                            <div class="demo-animal-card" :class="{ 'highlighted': step === 5 }">
                                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-sky-100 font-bold text-[10px] text-sky-800">
                                                    🐮
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Ankole Cow • TYLI-004</p>
                                                    <p class="text-[10px] font-extrabold text-emerald-700">UGX 2,800,000</p>
                                                </div>
                                                <span
                                                    class="rounded px-2 py-0.5 text-[9px] font-bold transition-all"
                                                    :class="step >= 6 ? 'demo-badge-pop bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600'"
                                                    x-text="step >= 6 ? '🟢 Live' : 'Draft'"
                                                >
                                                </span>
                                            </div>

                                            <div class="demo-animal-card">
                                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 font-bold text-[10px] text-emerald-800">
                                                    🐐
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-[11px] font-bold text-gray-900">Boer Goat • TYLI-025</p>
                                                    <p class="text-[10px] font-extrabold text-emerald-700">UGX 450,000</p>
                                                </div>
                                                <span class="rounded bg-emerald-600 px-2 py-0.5 text-[9px] font-bold text-white">🟢 Live</span>
                                            </div>

                                            <!-- Step 6: Confirmation toast -->
                                            <div
                                                x-show="step >= 6"
                                                x-transition:enter="demo-card-appear"
                                                class="rounded-lg border border-emerald-200 bg-emerald-50/90 p-2.5 flex items-center gap-2"
                                            >
                                                <svg class="h-4 w-4 shrink-0 text-emerald-600" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <p class="text-[10px] font-semibold text-emerald-900">Listing published! Buyers can now contact you directly.</p>
                                            </div>
                                        </div>

                                        <!-- Fake Animated Cursor -->
                                        <div
                                            class="demo-cursor"
                                            :class="{ 'clicking': clicking }"
                                            :style="`top: ${cursorY}%; left: ${cursorX}%;`"
                                            aria-hidden="true"
                                        >
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.25))">
                                                <path d="M3 2L17 9.5L10.5 11.5L8 18L3 2Z" fill="white" stroke="#111827" stroke-width="1.3" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Window Footer / Status Bar -->
                                <div class="flex items-center justify-between border-t border-gray-100 bg-white px-4 py-2" aria-hidden="true">
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-[10px] font-medium text-gray-600" x-text="statusText"></span>
                                    </div>
                                    <!-- Step progress dots -->
                                    <div class="flex items-center gap-1">
                                        <template x-for="i in 7" :key="i">
                                            <span
                                                class="h-1 rounded-full transition-all duration-300"
                                                :class="(i - 1) === step ? 'w-3.5 bg-emerald-600' : 'w-1 bg-gray-200'"
                                            ></span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Live badge callout -->
                            <div class="mt-4 flex items-center justify-center gap-2">
                                <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-medium text-gray-500">Interactive preview of the Tulime Farm OS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Three Core Feature Pillars -->
            <section class="border-t border-emerald-100/70 py-16 lg:py-24">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-emerald-700">Built For Real Farm Operations</h2>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Everything a livestock farmer needs to prosper</p>
                    <p class="mt-4 text-base leading-relaxed text-gray-600">
                        Designed specifically for smallholder and commercial livestock producers in Eastern Uganda—simple enough for feature phones, powerful enough for entire herds.
                    </p>
                </div>

                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    <!-- Pillar 1 -->
                    <article class="hover-float rounded-2xl border border-gray-200/80 bg-white p-7 shadow-xs">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 shadow-xs">
                            <svg class="h-6 w-6 shrink-0" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-gray-900">1. Individual Herd Registry</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Give every animal a unique ear tag, species designation, sex, birth date, and breed classification. Tag numbers are scoped to your farm so you can organize your herd your way.
                        </p>
                        <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                            <span>Scoped per-farm identifiers</span> &rarr;
                        </div>
                    </article>

                    <!-- Pillar 2 -->
                    <article class="hover-float rounded-2xl border border-gray-200/80 bg-white p-7 shadow-xs">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-700 shadow-xs">
                            <svg class="h-6 w-6 shrink-0" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-gray-900">2. Medical & Activity Timeline</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Log routine vaccinations, veterinary antibiotic treatments, dietary transitions, and weight changes. Build an undeniable health record that guarantees buyer trust when selling.
                        </p>
                        <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700">
                            <span>Proof of vaccination history</span> &rarr;
                        </div>
                    </article>

                    <!-- Pillar 3 -->
                    <article class="hover-float rounded-2xl border border-gray-200/80 bg-white p-7 shadow-xs">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-100 text-sky-700 shadow-xs">
                            <svg class="h-6 w-6 shrink-0" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-gray-900">3. Direct Peer Marketplace</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Convert any registered animal into a live marketplace listing in one click. Upload photos, set asking prices in Ugandan Shillings (UGX), and receive direct inquiries from serious buyers.
                        </p>
                        <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-sky-700">
                            <span>Social sharing via TikTok & WhatsApp</span> &rarr;
                        </div>
                    </article>
                </div>
            </section>

            <!-- Supported Districts Cloud -->
            <section class="border-t border-emerald-100/70 py-12 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Supported Districts in the Teso Sub-Region</p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                    @foreach (config('tulime.districts', ['Amuria', 'Bukedea', 'Kaberamaido', 'Katakwi', 'Kumi', 'Ngora', 'Serere', 'Soroti']) as $district)
                        <span class="rounded-full border border-emerald-200/80 bg-white px-4 py-1.5 text-xs font-semibold text-gray-800 shadow-xs transition hover:border-emerald-500 hover:text-emerald-700">
                            📍 {{ $district }}
                        </span>
                    @endforeach
                </div>
            </section>

            <!-- Final Call-to-Action Card -->
            <section class="pb-16 pt-6 sm:pb-24">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 px-6 py-12 text-white shadow-xl sm:px-12 lg:py-16">
                    <div class="relative z-10 mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                            Ready to modernize your farm records?
                        </h2>
                        <p class="mt-4 text-base text-emerald-100 sm:text-lg">
                            Join progressive livestock farmers across Teso. Create your account in seconds and register your first animal today.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                            @auth
                                <a href="{{ route('animals.create') }}" class="vibe-btn vibe-btn-lg bg-white text-emerald-900 shadow-sm hover:bg-emerald-50">
                                    <span>Add an animal to herd</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="vibe-btn vibe-btn-lg bg-white text-emerald-900 shadow-sm hover:bg-emerald-50">
                                    <span>Create free account</span>
                                </a>
                                <a href="{{ route('login') }}" class="vibe-btn vibe-btn-lg border border-white/40 bg-emerald-800/60 text-white hover:bg-emerald-800">
                                    <span>Sign in to farm</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-emerald-100/80 bg-white/60">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-gray-500 sm:flex-row sm:px-6 lg:px-8">
                <div class="flex items-center gap-2">
                    <x-application-logo class="h-6 w-6" />
                    <span class="font-bold text-gray-800">Tulime Livestock System</span>
                    <span>&copy; {{ date('Y') }} — Built for Eastern Uganda</span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('listings.index') }}" class="hover:text-emerald-700">Marketplace</a>
                    <a href="{{ route('login') }}" class="hover:text-emerald-700">Sign In</a>
                    <a href="{{ route('register') }}" class="hover:text-emerald-700">Register</a>
                </div>
            </div>
        </footer>
    </body>
</html>
