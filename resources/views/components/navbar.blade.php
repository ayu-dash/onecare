@php
    $user = auth()->user();
    $links = array_values(array_filter([
        ['label' => 'Beranda', 'icon' => 'dashboard', 'route' => 'dashboard', 'active' => ['dashboard'], 'show' => $user?->can('dashboard.view')],
        ['label' => 'Keluhan', 'icon' => 'warning', 'route' => 'keluhan.index', 'active' => ['keluhan.*'], 'show' => $user?->can('complaints.view') || $user?->can('complaints.update') || $user?->can('complaints.delete')],
        ['label' => 'Keluhan Saya', 'icon' => 'report', 'route' => 'keluhan.index', 'active' => ['keluhan.*', 'tenant.keluhan.*'], 'show' => !$user?->can('complaints.view') && !$user?->can('complaints.update') && !$user?->can('complaints.delete') && $user?->can('complaints.view-own')],
        ['label' => 'Buat Keluhan', 'icon' => 'add_circle', 'route' => 'keluhan.create', 'active' => ['keluhan.create'], 'show' => $user?->can('complaints.create') && !$user?->can('complaints.view') && !$user?->can('complaints.update') && !$user?->can('complaints.delete') && !$user?->can('complaints.view-own')],
        ['label' => 'Tugas', 'icon' => 'assignment', 'route' => 'teknisi.tugas.index', 'active' => ['teknisi.tugas.*'], 'show' => $user?->can('tasks.view')],
        ['label' => 'Tenant', 'icon' => 'group', 'route' => 'tenant.index', 'active' => ['tenant.*'], 'show' => $user?->can('tenants.view') || $user?->can('tenants.update') || $user?->can('tenants.delete')],
        ['label' => 'Buat Tenant', 'icon' => 'person_add', 'route' => 'tenant.index', 'active' => ['tenant.*'], 'show' => !$user?->can('tenants.view') && !$user?->can('tenants.update') && !$user?->can('tenants.delete') && $user?->can('tenants.create')],
        ['label' => 'Unit', 'icon' => 'apartment', 'route' => 'unit.index', 'active' => ['unit.*'], 'show' => $user?->can('units.view') || $user?->can('units.update') || $user?->can('units.delete')],
        ['label' => 'Buat Unit', 'icon' => 'add_home', 'route' => 'unit.index', 'active' => ['unit.*'], 'show' => !$user?->can('units.view') && !$user?->can('units.update') && !$user?->can('units.delete') && $user?->can('units.create')],
        ['label' => 'Teknisi', 'icon' => 'build', 'route' => 'teknisi.index', 'active' => ['teknisi.*'], 'show' => $user?->can('technicians.view') || $user?->can('technicians.update') || $user?->can('technicians.delete')],
        ['label' => 'Buat Teknisi', 'icon' => 'engineering', 'route' => 'teknisi.index', 'active' => ['teknisi.*'], 'show' => !$user?->can('technicians.view') && !$user?->can('technicians.update') && !$user?->can('technicians.delete') && $user?->can('technicians.create')],
        ['label' => 'RBAC', 'icon' => 'admin_panel_settings', 'route' => 'rbac.index', 'active' => ['rbac.*'], 'show' => $user?->can('rbac.view') || $user?->can('rbac.update')],
    ], fn ($l) => $l['show']));
    $mobilePrimary = array_slice($links, 0, 4);
    $mobileOverflow = array_slice($links, 4);
@endphp

<nav class="fixed inset-x-4 bottom-4 z-50 sm:bottom-4 sm:left-4 sm:right-auto sm:top-4 sm:w-16">
    {{-- Mobile bar --}}
    <div class="rounded-full bg-white px-4 py-3 shadow-lg sm:hidden">
        <ul class="flex items-center justify-between gap-1">
            @foreach ($mobilePrimary as $link)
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
                <button type="button" data-nav-drawer-toggle aria-label="Menu lainnya" aria-expanded="false" aria-controls="nav-drawer"
                    class="grid size-10 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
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
                <a href="{{ route('profile.index') }}" aria-label="Profile">
                    <img src="{{ auth()->user()->avatar_url }}"
                        alt="" class="size-10 rounded-full bg-neutral-100 object-cover">
                </a>
            </li>
        </ul>
    </div>
</nav>

{{-- Mobile drawer --}}
<div id="nav-drawer" class="hidden sm:hidden">
    <div data-nav-drawer-close class="fixed inset-0 z-40 bg-secondary/20"></div>
    <div class="fixed inset-x-4 bottom-24 z-50 rounded-3xl bg-white p-4 shadow-lg">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-sm font-medium text-neutral-500">Menu lainnya</p>
            <button type="button" data-nav-drawer-close aria-label="Tutup menu"
                class="grid size-8 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                <span class="material-symbols-outlined text-xl!">close</span>
            </button>
        </div>

        <ul class="flex flex-col gap-1">
            @foreach ($mobileOverflow as $link)
                @php $active = request()->routeIs($link['active'] ?? $link['route']); @endphp
                <li>
                    <a href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 rounded-2xl px-3 py-2
                            {{ $active ? 'bg-secondary text-white' : 'text-secondary hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                        <span class="text-sm font-medium">{{ $link['label'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 rounded-2xl px-3 py-2 text-secondary hover:bg-neutral-100">
                    <img src="{{ auth()->user()->avatar_url }}"
                        alt="" class="size-6 rounded-full bg-neutral-100 object-cover">
                    <span class="text-sm font-medium">Profil</span>
                </a>
            </li>

            <li>
                <button type="button" data-logout-open
                    class="flex w-full items-center gap-3 rounded-2xl px-3 py-2 text-secondary hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-sm font-medium">Keluar</span>
                </button>
            </li>
        </ul>
    </div>
</div>

<x-modal-logout />
