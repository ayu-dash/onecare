@props(['complaints' => [], 'total' => 0, 'unassigned' => 0])

<div {{ $attributes->class(['card shadow-sm']) }}>
    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-xl font-bold">Keluhan Baru</h2>
            <p class="text-sm text-neutral-400">{{ $unassigned }} keluhan belum ditugaskan</p>
        </div>
        <a href="{{ route('keluhan.index') }}" class="flex items-center gap-1 text-sm font-medium text-primary">
            Lihat Semua ({{ $total }})
            <span class="material-symbols-outlined text-base!">arrow_forward</span>
        </a>
    </div>

    <div class="mt-4 flex flex-col gap-3">
        @foreach ($complaints as $complaint)
            <x-dashboard.complaint-item :complaint="$complaint" />
        @endforeach
    </div>
</div>
