@props([
    'type' => 'success',
    'message' => '',
    'duration' => 4000,
])

@php
    $styles = match ($type) {
        'error', 'danger' => 'bg-danger-50 text-danger-700 ring-danger-100',
        'warning' => 'bg-warning-50 text-warning-700 ring-warning-100',
        'info' => 'bg-info-50 text-info-700 ring-info-100',
        default => 'bg-success-50 text-success-700 ring-success-100',
    };

    $icon = match ($type) {
        'error', 'danger' => 'error',
        'warning' => 'warning',
        'info' => 'info',
        default => 'check_circle',
    };
@endphp

<div {{ $attributes->merge([
    'class' => "pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl px-4 py-3 text-sm shadow-lg ring-1 {$styles}",
    'data-toast' => '',
    'data-toast-duration' => $duration,
    'role' => 'status',
    'aria-live' => 'polite',
]) }}>
    <span class="material-symbols-outlined mt-0.5 text-[20px]!">{{ $icon }}</span>
    <p class="min-w-0 flex-1 font-medium">{{ $message ?: $slot }}</p>
    <button type="button" data-toast-close class="grid size-7 shrink-0 place-items-center rounded-full transition hover:bg-black/5" aria-label="Tutup">
        <span class="material-symbols-outlined text-[18px]!">close</span>
    </button>
</div>
