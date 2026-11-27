@php
    $user = auth()->user();
    $links = [
        ...( $user?->can('dashboard.view') ? [['label' => 'Beranda', 'icon' => 'dashboard', 'route' => 'dashboard', 'active' => ['dashboard', 'teknisi.dashboard']]] : []),
        ['label' => 'Tugas Saya', 'icon' => 'assignment', 'route' => 'teknisi.tugas.index', 'active' => ['teknisi.tugas.*']],
    ];
    if ($user?->can('complaints.manage')) {
        $links[] = ['label' => 'Kelola Keluhan', 'icon' => 'warning', 'route' => 'keluhan.index', 'active' => ['keluhan.*']];
    }
    if ($user?->can('tenants.manage')) {
        $links[] = ['label' => 'Tenant', 'icon' => 'group', 'route' => 'tenant.index', 'active' => ['tenant.*']];
    }
    if ($user?->can('units.manage')) {
        $links[] = ['label' => 'Unit', 'icon' => 'apartment', 'route' => 'unit.index', 'active' => ['unit.*']];
    }
    if ($user?->can('technicians.manage')) {
        $links[] = ['label' => 'Teknisi', 'icon' => 'build', 'route' => 'teknisi.index', 'active' => ['teknisi.*']];
    }
    if ($user?->can('rbac.manage')) {
        $links[] = ['label' => 'RBAC', 'icon' => 'admin_panel_settings', 'route' => 'rbac.index', 'active' => ['rbac.*']];
    }
@endphp

<nav class="fixed inset-x-4 bottom-4 z-50 sm:bottom-4 sm:left-4 sm:right-auto sm:top-4 sm:w-16">
    {{-- Mobile bar --}}
    <div class="rounded-full bg-white px-4 py-3 shadow-lg sm:hidden">
        <ul class="flex items-center justify-between gap-1">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['active'] ?? $link['route']); @endphp
                <li>
                    <a href="{{ route($link['route']) }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-neutral-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <button type="button" data-logout-open aria-label="Logout"
                    class="grid size-10 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profil"
                    class="grid size-10 place-items-center rounded-full">
                    <img src="{{ auth()->user()->avatar_url }}"
                        alt="Foto profil" class="size-10 rounded-full bg-neutral-100 object-cover">
                </a>
            </li>
        </ul>
    </div>

    {{-- Desktop sidebar --}}
    <div class="hidden h-full rounded-full bg-white px-0 py-5 shadow-lg sm:block">
        <ul class="flex h-full flex-col items-center gap-4">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['active'] ?? $link['route']); @endphp
                <li class="{{ $link['class'] ?? '' }}">
                    <a href="{{ route($link['route']) }}" title="{{ $link['label'] }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-neutral-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li class="sm:mt-auto">
                <button type="button" data-logout-open aria-label="Logout"
                    class="grid size-10 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profil">
                    <img src="{{ auth()->user()->avatar_url }}"
                        alt="Foto profil" class="size-10 rounded-full bg-neutral-100 object-cover">
                </a>
            </li>
        </ul>
    </div>
</nav>

<x-modal-logout />
