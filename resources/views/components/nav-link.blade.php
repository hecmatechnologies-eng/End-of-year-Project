@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs sm:text-sm font-bold text-emerald-800 bg-emerald-50/90 border border-emerald-200/70 shadow-xs transition duration-150'
            : 'inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100/70 transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
