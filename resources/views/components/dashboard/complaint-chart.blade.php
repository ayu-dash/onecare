@props(['chart' => []])

@php
    $points = $chart['points'] ?? [];
    $linePath = $chart['linePath'] ?? '';
    $areaPath = $chart['areaPath'] ?? '';
    $average = $chart['average'] ?? 0;
    $peak = $chart['peak'] ?? ['label' => '-', 'count' => 0];
    $maxCount = max(1, collect($points)->max('count'));
@endphp

<div {{ $attributes->class(['card shadow-sm']) }}>
    <h2 class="text-xl font-bold">Keluhan per Bulan</h2>
    <p class="text-sm text-neutral-400">Tren laporan {{ count($points) }} bulan terakhir</p>

    <select class="mt-3 rounded-full bg-neutral-50 px-4 py-1.5 text-sm font-medium focus:outline-none">
        <option>Bulanan</option>
        <option>Mingguan</option>
    </select>

    <svg viewBox="0 0 300 120" class="mt-4 w-full text-primary-700">
        <defs>
            <linearGradient id="area" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="currentColor" stop-opacity=".2" />
                <stop offset="1" stop-color="currentColor" stop-opacity="0" />
            </linearGradient>
        </defs>

        <g stroke="currentColor" stroke-opacity=".15" stroke-dasharray="3 3">
            <line x1="0" y1="28" x2="300" y2="28" />
            <line x1="0" y1="60" x2="300" y2="60" />
            <line x1="0" y1="92" x2="300" y2="92" />
        </g>

        @if ($linePath && $areaPath)
            <path fill="url(#area)" d="{{ $areaPath }}" />
            <path fill="none" stroke="currentColor" stroke-width="2" d="{{ $linePath }}" />
            <g fill="white" stroke="currentColor" stroke-width="1.5">
                @foreach ($points as $p)
                    <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="3.5" />
                @endforeach
            </g>
        @endif
    </svg>

    <div class="grid text-center text-xs text-neutral-400" style="grid-template-columns: repeat({{ count($points) ?: 6 }}, minmax(0, 1fr));">
        @foreach ($points as $p)
            <span class="{{ ($p['label'] === ($peak['label'] ?? '') && ($p['count'] ?? 0) === ($peak['count'] ?? -1) && $maxCount > 0) ? 'font-medium text-secondary' : '' }}">
                {{ $p['label'] }}{{ ($p['label'] === ($peak['label'] ?? '') && ($p['count'] ?? 0) === ($peak['count'] ?? -1) && ($peak['count'] ?? 0) > 0) ? ' (Puncak)' : '' }}
            </span>
        @endforeach
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-2 rounded-full bg-neutral-50 px-4 py-2 text-sm font-medium">
            <span class="size-2 rounded-full bg-primary"></span>
            Rata-rata {{ $average }} keluhan/bulan
        </span>
        <span class="inline-flex items-center gap-2 rounded-full bg-primary-50 px-4 py-2 text-sm font-medium text-primary">
            <span class="material-symbols-outlined text-base!">show_chart</span>
            Puncak: {{ $peak['label'] ?? '-' }} ({{ $peak['count'] ?? 0 }} keluhan)
        </span>
    </div>
</div>
