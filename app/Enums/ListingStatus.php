<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Active = 'active';
    case Sold = 'sold';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Sold => 'Sold',
            self::Withdrawn => 'Withdrawn',
        };
    }
}
