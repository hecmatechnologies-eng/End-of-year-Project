<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tulime Livestock System') }} — Farmer Authentication</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-emerald-50/70 via-stone-50 to-amber-50/40 font-sans text-gray-900 antialiased selection:bg-emerald-500 selection:text-white min-h-screen flex flex-col justify-between">
        <!-- Top Navigation Anchor Bar -->
        <header class="w-full px-4 pt-6 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-5xl items-center justify-between">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 rounded-lg">
                    <x-application-logo class="h-9 w-9 transition-transform group-hover:scale-105 shrink-0" />
                    <span class="leading-tight">
                        <span class="block text-base font-bold tracking-tight text-gray-900">Tulime</span>
                        <span class="block text-[9px] font-semibold uppercase tracking-widest text-emerald-700">Livestock System</span>
                    </span>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('listings.index') }}" class="hidden sm:inline-flex text-xs font-semibold text-gray-600 hover:text-gray-900 transition">
                        Browse Marketplace
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 rounded-full border border-gray-200/80 bg-white/80 px-3 py-1 text-xs font-semibold text-gray-700 backdrop-blur-sm transition hover:border-emerald-300 hover:text-emerald-800 shadow-xs">
                        &larr; <span>Back to home</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Centered Elevation Card (Pattern B from 06-form-architecture-auth) -->
        <main class="mx-auto my-auto w-full max-w-[440px] px-4 py-8">
            <div class="relative rounded-2xl border border-emerald-100/80 bg-white p-7 shadow-xl ring-1 ring-gray-900/5 sm:p-8">
                {{ $slot }}
            </div>
        </main>

        <!-- Bottom Trust Footer -->
        <footer class="w-full px-4 py-6 text-center text-xs text-gray-500">
            <p>Designed for farmers in Eastern Uganda • <span class="font-medium text-emerald-700">Teso Sub-Region</span></p>
        </footer>
    </body>
</html>
