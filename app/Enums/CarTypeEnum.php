<?php

namespace App\Enums;

enum CarTypeEnum: int
{
    case Economy = 1;
    case SUV = 2;
    case Sedan = 3;
    case Compact = 4;
    case Luxury = 5;

    public static function getLabel(mixed $value): string
    {
        return match ($value) {
            Self::Economy => 'Economy',
            Self::SUV => 'SUV',
            Self::Sedan => 'Sedan',
            Self::Compact => 'Compact',
            Self::Luxury => 'Luxury',
        };
    }
}
