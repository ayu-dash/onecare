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

    @if (session('success'))
        <div class="rounded-2xl bg-success-50 px-4 py-3 text-sm font-medium text-success-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl bg-danger-50 px-4 py-3 text-sm text-danger-700">
            <p class="font-semibold">Terjadi kesalahan.</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{ $slot }}
</div>
