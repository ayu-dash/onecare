@props([
    'fotos' => [],
    'title' => 'Foto Bukti',
    'countLabel' => null,
])

@php
    $count = count($fotos);
    $countLabel = $countLabel ?? $count . ' foto';
@endphp

<div {{ $attributes }}>
    <p class="flex items-center gap-2 text-sm font-semibold text-secondary">
        <span class="material-symbols-outlined text-[18px]! text-neutral-500">image</span>
        {{ $title }}
        <span class="text-xs font-normal text-neutral-400">({{ $countLabel }})</span>
    </p>

    <div class="mt-3 grid grid-cols-2 gap-3">
        @foreach ($fotos as $foto)
            <a href="{{ $foto['src'] }}" target="_blank" rel="noopener noreferrer"
               class="group relative block aspect-4/3 overflow-hidden rounded-2xl bg-neutral-200">
                <img src="{{ $foto['src'] }}" alt="{{ $foto['nama'] }}"
                     class="size-full object-cover transition duration-300 group-hover:scale-105">
                <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-linear-to-t from-black/60 to-transparent p-2 text-white">
                    <span class="truncate text-[10px]">{{ $foto['nama'] }}</span>
                    <span class="material-symbols-outlined text-[16px]!">zoom_in</span>
                </div>
            </a>
        @endforeach
    </div>
</div>
