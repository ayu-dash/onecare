@props(['label', 'value', 'icon'])

<div {{ $attributes->class(['rounded-3xl bg-linear-to-br from-tertiary to-primary-700 p-5 text-white shadow-sm']) }}>
    <div class="flex items-start justify-between">
        <div class="grid size-12 place-items-center rounded-full bg-white/20">
            <span class="material-symbols-outlined">{{ $icon }}</span>
        </div>
    </div>

    <p class="mt-4 text-sm font-medium text-white/80">{{ $label }}</p>
    <div class="flex items-end justify-between">
        <div>
            <p class="text-3xl font-bold">{{ $value }}</p>
        </div>
    </div>
</div>
