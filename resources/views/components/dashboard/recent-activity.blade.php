@props(['activities' => []])

<div {{ $attributes->class(['card shadow-sm']) }}>
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold">Aktivitas Terbaru</h2>
        <span class="material-symbols-outlined text-neutral-400">history</span>
    </div>

    <ul class="mt-4 flex flex-col gap-4">
        @foreach ($activities as $activity)
            <x-dashboard.activity-item :activity="$activity" />
        @endforeach
    </ul>

    <a href="#" class="mt-5 flex items-center justify-center gap-1 text-sm text-neutral-400">
        Lihat riwayat log sistem
        <span class="material-symbols-outlined text-base!">chevron_right</span>
    </a>
</div>
