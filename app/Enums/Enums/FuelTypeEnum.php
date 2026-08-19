<?php

namespace App\Enums\Enums;

enum FuelTypeEnum: int
{
    case Petrol = 1;
    case Diesel = 2;
    case Hybrid = 3;
    case Electric = 4;
    case CNG = 5;

    public static function getLabel(mixed $value): string
    {
        return match ($value) {
            Self::Petrol => 'Petrol',
            Self::Diesel => 'v',
            Self::Hybrid => 'Hybrid',
            Self::Electric => 'Electric',
            Self::CNG => 'CNG',
        };
    }
}
