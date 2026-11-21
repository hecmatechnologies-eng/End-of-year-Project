@props(['value'])

@php
$color = match (true) {
    $value instanceof \App\Enums\AnimalStatus => match ($value) {
        \App\Enums\AnimalStatus::Alive => 'green',
        \App\Enums\AnimalStatus::Sold => 'blue',
        \App\Enums\AnimalStatus::Dead => 'gray',
    },
    $value instanceof \App\Enums\ListingStatus => match ($value) {
        \App\Enums\ListingStatus::Active => 'green',
        \App\Enums\ListingStatus::Sold => 'blue',
        \App\Enums\ListingStatus::Withdrawn => 'gray',
    },
    $value instanceof \App\Enums\ActivityType => match ($value) {
        \App\Enums\ActivityType::Vaccination => 'green',
        \App\Enums\ActivityType::Treatment => 'yellow',
        \App\Enums\ActivityType::Sale => 'blue',
        \App\Enums\ActivityType::FarmMaintenance => 'gray',
    },
    default => 'gray',
};
@endphp

<x-badge :color="$color">{{ $value->label() }}</x-badge>
