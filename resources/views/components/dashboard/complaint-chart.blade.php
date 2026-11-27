@props(['chart' => []])

@php
    $points = $chart['points'] ?? [];
    $average = $chart['average'] ?? 0;
    $peak = $chart['peak'] ?? ['label' => '-', 'count' => 0];
    $labels = collect($points)->pluck('label')->values();
    $counts = collect($points)->pluck('count')->values();
    $chartId = 'complaint-chart-' . \Illuminate\Support\Str::random(8);
@endphp

<div {{ $attributes->class(['card shadow-sm']) }}>
    <h2 class="text-xl font-bold">Keluhan per Bulan</h2>
    <p class="text-sm text-neutral-400">Tren laporan {{ count($points) }} bulan terakhir</p>

    <div class="mt-4 h-56 w-full">
        <canvas id="{{ $chartId }}"></canvas>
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

@once
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endonce
<script>
    (() => {
        const el = document.getElementById(@json($chartId));
        if (!el || !window.Chart) return;
        const labels = @json($labels);
        const data = @json($counts);
        const ctx = el.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        gradient.addColorStop(0, 'rgba(74, 107, 87, 0.20)');
        gradient.addColorStop(1, 'rgba(74, 107, 87, 0.00)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Keluhan',
                    data,
                    borderColor: '#2d4d3b',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#2d4d3b',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#737373' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#737373' },
                        grid: { color: 'rgba(74, 107, 87, 0.12)', drawBorder: false }
                    }
                }
            }
        });
    })();
</script>
