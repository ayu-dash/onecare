<?php

namespace App\Enums;

enum UnitStatus: string
{
    case Tersedia = 'Tersedia';
    case Tersewa = 'Tersewa';
    case DalamPerbaikan = 'Dalam Perbaikan';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
