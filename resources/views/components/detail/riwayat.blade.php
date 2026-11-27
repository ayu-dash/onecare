@props([
    'items' => [],
    'title' => 'Riwayat Penanganan',
])

<div {{ $attributes->class(['card shadow-sm lg:sticky lg:top-4']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-secondary">{{ $title }}</h2>
        </div>
    </div>

    <ol class="relative mt-5 ml-2 border-l border-neutral-200">
        @foreach ($items as $r)
            <li class="relative pb-6 pl-6 last:pb-0">
                <span class="absolute -left-1.75 top-1 grid size-3.5 place-items-center rounded-full bg-white ring-2 ring-primary">
                    <span class="size-1.5 rounded-full bg-primary"></span>
                </span>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    @if (!empty($r['class']))
                        <span class="badge {{ $r['class'] }}">{{ $r['label'] }}</span>
                    @else
                        <x-badge type="status" :value="$r['label']" />
                    @endif
                    <span class="text-[11px] text-neutral-400">{{ $r['waktu'] }}</span>
                </div>

                <p class="mt-2 text-sm font-bold text-secondary">{{ $r['judul'] }}</p>
                <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">{{ $r['isi'] }}</p>

            </li>
        @endforeach
    </ol>
</div>
