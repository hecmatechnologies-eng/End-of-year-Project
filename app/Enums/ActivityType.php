<?php

namespace App\Enums;

enum ActivityType: string
{
    case Vaccination = 'vaccination';
    case Treatment = 'treatment';
    case Sale = 'sale';
    case FarmMaintenance = 'farm_maintenance';

    public function label(): string
    {
        return match ($this) {
            self::Vaccination => 'Vaccination',
            self::Treatment => 'Treatment',
            self::Sale => 'Sale',
            self::FarmMaintenance => 'Farm Maintenance',
        };
    }
}
