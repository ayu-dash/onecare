@props([
    'unit',
    'lokasi',
    'tipeHunian' => null,
])

<div {{ $attributes->class(['rounded-2xl bg-neutral-50 p-4']) }}>
    <p class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Unit &amp; Lokasi Gedung</p>
    <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-neutral-500">apartment</span>
            <div>
                <p class="font-bold">{{ $unit }}</p>
                <p class="text-xs text-neutral-500">{{ $lokasi }}</p>
            </div>
        </div>
        @if ($tipeHunian)
            <div class="text-right">
                <p class="text-[10px] text-neutral-400">Tipe Hunian</p>
                <p class="text-sm font-bold">{{ $tipeHunian }}</p>
            </div>
        @endif
    </div>
</div>
