<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tulime Livestock System') }} — Farmer OS</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50/70 font-sans text-gray-900 antialiased selection:bg-emerald-500 selection:text-white">
        @auth
            <!-- Vertical Side Nav App Shell (Side-by-side on lg+ screens) -->
            <div class="min-h-screen flex flex-col lg:flex-row">
                <!-- Vertical Navigation Sidebar (Desktop sticky sidebar + Mobile drawer) -->
                @include('layouts.navigation')

                <!-- Main App Content Column -->
                <div class="flex-1 flex flex-col min-w-0">
        @else
            <!-- Public Top Navigation Shell for unauthenticated visitors -->
            <div class="min-h-screen flex flex-col">
                <header class="sticky top-0 z-50 border-b border-emerald-100/70 bg-white/90 backdrop-blur-md">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                        <a href="{{ route('home') }}" class="group flex items-center gap-2.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2">
                            <x-application-logo class="h-9 w-9 transition-transform group-hover:scale-105" />
                            <span class="leading-tight">
                                <span class="block text-lg font-bold tracking-tight text-gray-900">Tulime</span>
                                <span class="block text-[10px] font-semibold uppercase tracking-widest text-emerald-700">Livestock System</span>
                            </span>
                        </a>

                        <nav class="flex items-center gap-2 sm:gap-3">
                            <a href="{{ route('listings.index') }}" class="vibe-btn vibe-btn-ghost vibe-btn-sm text-emerald-700 font-semibold">
                                Marketplace
                            </a>
                            <a href="{{ route('login') }}" class="vibe-btn vibe-btn-secondary vibe-btn-sm">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="vibe-btn vibe-btn-primary vibe-btn-sm">
                                Create account
                            </a>
                        </nav>
                    </div>
                </header>

                <!-- Main App Content Column -->
                <div class="flex-1 flex flex-col min-w-0">
        @endauth
                <!-- Page Heading Slot -->
                @isset($header)
                    <header class="border-b border-gray-200/80 bg-white/70 backdrop-blur-xs transition">
                        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Main Page Content Slot -->
                <main class="flex-1 mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <!-- Flash Status Alert Banner -->
                    @if (session('status'))
                        @php
                            $statusMessage = match (session('status')) {
                                'profile-updated' => 'Your farm profile has been saved successfully.',
                                'password-updated' => 'Your password has been changed securely.',
                                default => session('status'),
                            };
                        @endphp

                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-200/90 bg-emerald-50/90 p-4 text-sm font-semibold text-emerald-950 shadow-xs"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white shadow-xs">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <p class="truncate">{{ $statusMessage }}</p>
                            </div>
                            <button
                                type="button"
                                @click="show = false"
                                class="rounded-lg p-1 text-emerald-700 hover:bg-emerald-100 hover:text-emerald-900 transition focus:outline-none"
                                aria-label="Dismiss alert"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <!-- Validation Error Summary -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-900 shadow-xs">
                            <div class="flex items-center gap-2 font-bold text-red-800">
                                <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Please review the highlighted items:</span>
                            </div>
                            <ul class="mt-2 list-disc space-y-1 ps-8 text-xs font-medium text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
