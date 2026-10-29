<?php

namespace App\Enums;

enum AnimalStatus: string
{
    case Alive = 'alive';
    case Sold = 'sold';
    case Dead = 'dead';

    public function label(): string
    {
        return match ($this) {
            self::Alive => 'Alive',
            self::Sold => 'Sold',
            self::Dead => 'Dead',
        };
    }
}
