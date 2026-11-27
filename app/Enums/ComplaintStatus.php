<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Menunggu = 'Menunggu';
    case Diproses = 'Diproses';
    case Ditugaskan = 'Ditugaskan';
    case Selesai = 'Selesai';
    case Ditolak = 'Ditolak';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
