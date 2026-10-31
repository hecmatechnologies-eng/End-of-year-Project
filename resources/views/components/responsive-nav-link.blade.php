@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-2.5 w-full ps-3.5 pe-4 py-2.5 rounded-lg text-start text-sm font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 transition'
            : 'flex items-center gap-2.5 w-full ps-3.5 pe-4 py-2.5 rounded-lg text-start text-sm font-semibold text-gray-700 hover:text-gray-900 hover:bg-gray-50 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
