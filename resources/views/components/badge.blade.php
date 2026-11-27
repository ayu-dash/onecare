@props([
    'type' => 'status',
    'value' => '',
])

@php
    $value = (string) $value;
    $key = mb_strtolower(trim($value));

    $classes = match ($type) {
        'prioritas' => match ($key) {
            'tinggi' => 'bg-danger-100 text-danger-600',
            'sedang' => 'bg-warning-100 text-warning-600',
            'rendah' => 'bg-neutral-100 text-neutral-500',
            default => 'bg-neutral-100 text-neutral-500',
        },
        'unit' => match ($key) {
            'tersedia' => 'bg-success-50 text-success-700',
            'tersewa' => 'bg-info-50 text-info-700',
            'dalam perbaikan' => 'bg-warning-100 text-warning-700',
            default => 'bg-neutral-100 text-neutral-500',
        },
        default => match ($key) { // status
            'menunggu' => 'bg-warning-100 text-warning-700',
            'diproses' => 'bg-info-100 text-info-700',
            'ditugaskan' => 'bg-info-100 text-info-700',
            'selesai' => 'bg-success-50 text-success-700',
            'tersedia' => 'bg-success-50 text-success-700',
            'aktif' => 'bg-success-50 text-success-700',
            'ditolak' => 'bg-danger-100 text-danger-600',
            'dibatalkan' => 'bg-neutral-100 text-neutral-500',
            'nonaktif' => 'bg-neutral-100 text-neutral-500',
            'kedaluwarsa' => 'bg-danger-100 text-danger-600',
            'bertugas' => 'bg-warning-100 text-warning-700',
            'tersewa' => 'bg-info-50 text-info-700',
            'dalam perbaikan' => 'bg-warning-100 text-warning-700',
            default => 'bg-neutral-100 text-neutral-500',
        },
    };
@endphp

<span {{ $attributes->class(['badge', $classes]) }}>{{ $slot->isEmpty() ? $value : $slot }}</span>
