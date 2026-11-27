<?php

namespace App\Enums;

enum TechnicianStatus: string
{
    case Tersedia = 'Tersedia';
    case Bertugas = 'Bertugas';
    case Nonaktif = 'Nonaktif';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
