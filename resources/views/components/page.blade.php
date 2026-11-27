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

    @if (session('success') || session('error') || $errors->any())
        <div class="pointer-events-none fixed right-4 top-4 z-[60] flex w-full max-w-sm flex-col gap-3">
            @if (session('success'))
                <x-toast type="success" :message="session('success')" />
            @endif

            @if (session('error'))
                <x-toast type="error" :message="session('error')" />
            @endif

            @if ($errors->any())
                <x-toast type="error" :message="$errors->first()" />
            @endif
        </div>
    @endif

    {{ $slot }}
</div>
