@props(['percent', 'target', 'onTime', 'total'])

<div {{ $attributes->class(['card shadow-sm']) }}>
    <h2 class="text-xl font-bold">Keluhan Selesai</h2>
    <p class="text-sm text-neutral-400">Kinerja resolusi periode aktif</p>

    <div class="relative mx-auto mt-6 max-w-52">
        <svg viewBox="0 0 200 110" class="w-full" fill="none" stroke-width="14" stroke-linecap="round">
            <path d="M20,100 A80,80 0 0 1 180,100" pathLength="100" class="stroke-primary-100" />
            <path d="M20,100 A80,80 0 0 1 180,100" pathLength="100" stroke-dasharray="{{ $percent }} 100"
                class="stroke-primary-400" />
        </svg>
        <p class="absolute inset-x-0 bottom-0 text-center text-4xl font-bold">{{ $percent }}%</p>
    </div>

    <p class="mx-auto mt-2 w-fit rounded-full bg-neutral-50 px-3 py-1 text-xs text-neutral-500">
        Target gedung: {{ $target }}%
    </p>

    <p class="mt-4 rounded-2xl bg-neutral-50 p-3 text-sm">
        {{ $onTime }} dari {{ $total }} terselesaikan tepat waktu (&lt; 24 jam)
    </p>
</div>
