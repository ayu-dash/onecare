@props([
    'role' => 'admin',
    'greeting' => null,
])

@php
    $greeting = $greeting ?? match ($role) {
        'teknisi' => 'Halo, Teknisi!',
        'tenant' => 'Halo, Tenant!',
        default => 'Halo, Admin!',
    };
@endphp

<div {{ $attributes->class(['min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24']) }}>
    @if ($role === 'teknisi')
        <x-teknisi-navbar />
    @elseif ($role === 'tenant')
        <x-tenant-navbar />
    @else
        <x-navbar />
    @endif

    <x-header :greeting="$greeting" />

    {{ $slot }}
</div>
