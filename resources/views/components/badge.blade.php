@props(['color' => 'gray'])

@php
$colors = [
    'green' => 'bg-emerald-100 text-emerald-800',
    'red' => 'bg-red-100 text-red-800',
    'yellow' => 'bg-amber-100 text-amber-800',
    'blue' => 'bg-sky-100 text-sky-800',
    'orange' => 'bg-orange-100 text-orange-800',
    'gray' => 'bg-gray-100 text-gray-700',
];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold '.($colors[$color] ?? $colors['gray'])]) }}>
    {{ $slot }}
</span>
