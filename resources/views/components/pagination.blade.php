@props([
    'paginator' => null,
    'from' => null,
    'to' => null,
    'total' => null,
    'label' => 'data',
])

@php
    $isPaginator = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $from = $isPaginator ? $paginator->firstItem() : $from;
    $to = $isPaginator ? $paginator->lastItem() : $to;
    $total = $isPaginator ? $paginator->total() : $total;
@endphp

<div {{ $attributes->merge(['class' => 'mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row']) }}>
    <p class="text-xs text-neutral-500">
        Menampilkan <span class="font-semibold text-secondary">{{ $from ?? 0 }}–{{ $to ?? 0 }}</span> dari
        <span class="font-semibold text-secondary">{{ $total ?? 0 }}</span> {{ $label }}
    </p>

    <nav class="flex items-center gap-1" aria-label="Pagination">
        @if ($isPaginator)
            @if ($paginator->onFirstPage())
                <span class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-400" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-600 transition hover:bg-neutral-200" aria-label="Sebelumnya">
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 1), min($paginator->lastPage(), $paginator->currentPage() + 1)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="grid size-9 place-items-center rounded-full bg-secondary text-sm font-semibold text-white" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-600 transition hover:bg-neutral-200" aria-label="Berikutnya">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </a>
            @else
                <span class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-400" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </span>
            @endif
        @else
            {{ $slot }}
        @endif
    </nav>
</div>
