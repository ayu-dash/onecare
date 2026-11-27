<div {{ $attributes->class(['card shadow-sm']) }}>
    <h2 class="text-xl font-bold">Keluhan per Bulan</h2>
    <p class="text-sm text-neutral-400">Tren laporan 6 bulan terakhir</p>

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

        <path fill="url(#area)"
            d="M25,92 C50,92 50,68 75,68 C100,68 100,60 125,60 C150,60 150,52 175,52 C200,52 200,28 225,28 C250,28 250,36 275,36 L275,120 L25,120 Z" />
        <path fill="none" stroke="currentColor" stroke-width="2"
            d="M25,92 C50,92 50,68 75,68 C100,68 100,60 125,60 C150,60 150,52 175,52 C200,52 200,28 225,28 C250,28 250,36 275,36" />

        <g fill="white" stroke="currentColor" stroke-width="1.5">
            <circle cx="25" cy="92" r="3.5" />
            <circle cx="75" cy="68" r="3.5" />
            <circle cx="125" cy="60" r="3.5" />
            <circle cx="175" cy="52" r="3.5" />
            <circle cx="225" cy="28" r="3.5" />
            <circle cx="275" cy="36" r="3.5" />
        </g>
    </svg>

    <div class="grid grid-cols-6 text-center text-xs text-neutral-400">
        <span>Mei</span>
        <span>Jun</span>
        <span>Jul</span>
        <span>Agu</span>
        <span class="font-medium text-secondary">Sep (Puncak)</span>
        <span>Okt</span>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-2 rounded-full bg-neutral-50 px-4 py-2 text-sm font-medium">
            <span class="size-2 rounded-full bg-primary"></span>
            Rata-rata 21 keluhan/bulan
        </span>
        <span class="inline-flex items-center gap-2 rounded-full bg-primary-50 px-4 py-2 text-sm font-medium text-primary">
            <span class="material-symbols-outlined text-base!">show_chart</span>
            Puncak: Sep (28 keluhan)
        </span>
    </div>
</div>
