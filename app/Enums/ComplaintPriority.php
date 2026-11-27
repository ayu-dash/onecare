<?php

namespace App\Enums;

enum ComplaintPriority: string
{
    case Tinggi = 'Tinggi';
    case Sedang = 'Sedang';
    case Rendah = 'Rendah';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
