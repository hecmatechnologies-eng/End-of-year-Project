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
        <!-- Vertical Side Nav App Shell (Side-by-side on lg+ screens) -->
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Vertical Navigation Sidebar (Desktop sticky sidebar + Mobile drawer) -->
            @include('layouts.navigation')

            <!-- Main App Content Column -->
            <div class="flex-1 flex flex-col min-w-0">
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

                <!-- Shell Footer -->
                <footer class="mt-auto border-t border-gray-200/70 bg-white/60 py-6 text-xs text-gray-500">
                    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 sm:flex-row sm:px-6 lg:px-8">
                        <div class="flex items-center gap-2">
                            <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold text-gray-800">{{ config('app.name') }}</span>
                            <span>&copy; {{ date('Y') }} — Teso Livestock Farmer Network</span>
                        </div>
                        <div class="flex items-center gap-5">
                            <a href="{{ route('listings.index') }}" class="hover:text-emerald-700 transition">Marketplace</a>
                            <a href="{{ route('animals.index') }}" class="hover:text-emerald-700 transition">Herd Records</a>
                            <a href="{{ route('profile.edit') }}" class="hover:text-emerald-700 transition">Farm Settings</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
