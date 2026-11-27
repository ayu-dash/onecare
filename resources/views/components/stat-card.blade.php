@props([
    'label',
    'value',
    'icon',
    'iconClass' => 'bg-primary-50 text-primary',
    'labelClass' => 'text-neutral-500',
    'valueClass' => '',
])

<div {{ $attributes->merge(['class' => 'card shadow-sm']) }}>
    <div class="flex items-start justify-between">
        <div class="grid size-12 place-items-center rounded-full {{ $iconClass }}">
            <span class="material-symbols-outlined">{{ $icon }}</span>
        </div>
        {{ $badge ?? '' }}
    </div>

    <p class="mt-4 text-sm font-medium {{ $labelClass }}">{{ $label }}</p>
    <div class="flex items-end justify-between">
        <p class="text-3xl font-bold {{ $valueClass }}">{{ $value }}</p>
        {{ $extra ?? '' }}
    </div>
</div>
