<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit listing</h2>
            <p class="mt-1 text-sm text-gray-500">Update the price, photos or comment settings for this animal.</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        @include('listings._form')
    </div>
</x-app-layout>
