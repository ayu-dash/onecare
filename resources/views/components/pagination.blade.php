@props([
    'from',
    'to',
    'total',
    'label' => 'data',
])

<div {{ $attributes->merge(['class' => 'mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row']) }}>
    <p class="text-xs text-neutral-500">
        Menampilkan <span class="font-semibold text-secondary">{{ $from }}–{{ $to }}</span> dari
        <span class="font-semibold text-secondary">{{ $total }}</span> {{ $label }}
    </p>

    <nav class="flex items-center gap-1" aria-label="Pagination">
        {{ $slot }}
    </nav>
</div>
