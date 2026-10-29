<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Add an animal</h2>
            <p class="mt-1 text-sm text-gray-500">Create the individual record that will hold this animal's birth, health and sale history.</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        @include('animals._form')
    </div>
</x-app-layout>
