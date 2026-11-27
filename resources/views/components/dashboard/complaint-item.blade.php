@props(['complaint'])

@php
    $priority = $complaint['priority'] ?? '';
    $priorityClass = match ($priority) {
        'tinggi' => 'bg-danger-100 text-danger-600',
        'sedang' => 'bg-warning-100 text-warning-700',
        'rendah' => 'bg-neutral-100 text-neutral-500',
        default => 'bg-neutral-100 text-neutral-500',
    };
    $priorityLabel = match ($priority) {
        'tinggi' => 'Tinggi',
        'sedang' => 'Sedang',
        'rendah' => 'Rendah',
        default => ucfirst($priority),
    };
@endphp

<div {{ $attributes->class(['rounded-2xl bg-neutral-50 p-3']) }}>
    <div class="flex flex-wrap items-center gap-2">
        <p class="font-bold">{{ $complaint['title'] }}</p>
        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $priorityClass }}">{{ $priorityLabel }}</span>
    </div>
    <p class="mt-1 text-sm text-neutral-500">
        <span class="font-semibold text-secondary">{{ $complaint['unit'] }}</span> • Tenant: {{ $complaint['tenant'] }} •
        <span class="material-symbols-outlined align-middle text-base!">schedule</span> {{ $complaint['time'] }}
    </p>
    <a href="{{ route('keluhan.show', $complaint['id']) }}" class="mt-3 block w-full rounded-xl bg-tertiary py-2 text-center text-sm font-semibold text-white hover:opacity-90">
        Lihat Detail
    </a>
</div>
