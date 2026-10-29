<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tulime Livestock System') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center bg-gradient-to-br from-emerald-50 via-stone-50 to-amber-50 px-4 pt-8 sm:justify-center sm:pt-0">
            <div class="text-center">
                <a href="/" class="inline-flex flex-col items-center gap-2">
                    <x-application-logo class="h-16 w-16 text-emerald-600" />
                    <span class="text-xl font-bold tracking-tight text-gray-900">Tulime Livestock System</span>
                    <span class="text-sm text-gray-600">Healthy records. Better livestock decisions.</span>
                </a>
            </div>

            <div class="mt-6 w-full overflow-hidden rounded-xl bg-white px-6 py-6 shadow-md ring-1 ring-gray-200 sm:max-w-xl">
                {{ $slot }}
            </div>

            <p class="mt-6 pb-8 text-xs text-gray-500 sm:pb-0">Built for farmers in the Teso sub-region.</p>
        </div>
    </body>
</html>
