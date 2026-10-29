<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Sell an animal</h2>
            <p class="mt-1 text-sm text-gray-500">A listing makes an existing animal visible to other farmers.</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        @if ($animals->isEmpty())
            <x-empty-state title="No animals ready to list" description="You need a living animal without an existing listing. Add a new animal or edit an existing profile first.">
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('animals.create') }}" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-emerald-500">
                        Add an animal
                    </a>
                    <a href="{{ route('animals.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50">
                        View my animals
                    </a>
                </div>
            </x-empty-state>
        @else
            @include('listings._form')
        @endif
    </div>
</x-app-layout>
