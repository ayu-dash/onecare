@props(['activity'])

@php
    $status = $activity['status'] ?? '';
    $statusConfig = match ($status) {
        'proses' => ['label' => 'Diproses', 'iconBg' => 'bg-info-100 text-info-600', 'badge' => 'bg-info-100 text-info-700'],
        'selesai' => ['label' => 'Selesai', 'iconBg' => 'bg-success-50 text-success-700', 'badge' => 'bg-success-50 text-success-700'],
        'menunggu' => ['label' => 'Menunggu', 'iconBg' => 'bg-warning-100 text-warning-600', 'badge' => 'bg-warning-100 text-warning-700'],
        default => ['label' => ucfirst($status), 'iconBg' => 'bg-neutral-100 text-neutral-500', 'badge' => 'bg-neutral-100 text-neutral-500'],
    };
@endphp

<li {{ $attributes->class(['flex gap-3']) }}>
    <div class="grid size-10 shrink-0 place-items-center rounded-full {{ $statusConfig['iconBg'] }}">
        <span class="material-symbols-outlined text-xl!">{{ $activity['icon'] }}</span>
    </div>
    <div>
        <p>{{ $activity['text'] }}</p>
        <p class="mt-1 flex items-center gap-2 text-sm text-neutral-400">
            {{ $activity['time'] }}
            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusConfig['badge'] }}">{{ $statusConfig['label'] }}</span>
        </p>
    </div>
</li>
