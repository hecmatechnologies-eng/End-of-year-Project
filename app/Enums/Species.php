<?php

namespace App\Enums;

enum Species: string
{
    case Cattle = 'cattle';
    case Goat = 'goat';
    case Sheep = 'sheep';
    case Poultry = 'poultry';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Cattle => 'Cattle',
            self::Goat => 'Goat',
            self::Sheep => 'Sheep',
            self::Poultry => 'Poultry',
            self::Other => 'Other',
        };
    }
}
