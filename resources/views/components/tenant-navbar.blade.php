@php
    $user = auth()->user();
    $links = [];
    if ($user?->can('dashboard.view')) {
        $links[] = ['label' => 'Beranda', 'icon' => 'dashboard', 'route' => 'dashboard', 'active' => ['dashboard', 'tenant.dashboard']];
    }
    if ($user?->can('complaints.view') || $user?->can('complaints.update') || $user?->can('complaints.delete')) {
        $links[] = ['label' => 'Kelola Keluhan', 'icon' => 'assignment', 'route' => 'keluhan.index', 'active' => ['keluhan.*']];
    } elseif ($user?->can('complaints.view-own')) {
        $links[] = ['label' => 'Keluhan Saya', 'icon' => 'warning', 'route' => 'keluhan.index', 'active' => ['keluhan.*', 'tenant.keluhan.*']];
    } elseif ($user?->can('complaints.create')) {
        $links[] = ['label' => 'Buat Keluhan', 'icon' => 'add_circle', 'route' => 'keluhan.create', 'active' => ['keluhan.create']];
    }
    if ($user?->can('tasks.view')) {
        $links[] = ['label' => 'Tugas Saya', 'icon' => 'task', 'route' => 'teknisi.tugas.index', 'active' => ['teknisi.tugas.*']];
    }
    if ($user?->can('tenants.view') || $user?->can('tenants.update') || $user?->can('tenants.delete')) {
        $links[] = ['label' => 'Tenant', 'icon' => 'group', 'route' => 'tenant.index', 'active' => ['tenant.*']];
    } elseif ($user?->can('tenants.create')) {
        $links[] = ['label' => 'Buat Tenant', 'icon' => 'person_add', 'route' => 'tenant.index', 'active' => ['tenant.*']];
    }
    if ($user?->can('units.view') || $user?->can('units.update') || $user?->can('units.delete')) {
        $links[] = ['label' => 'Unit', 'icon' => 'apartment', 'route' => 'unit.index', 'active' => ['unit.*']];
    } elseif ($user?->can('units.create')) {
        $links[] = ['label' => 'Buat Unit', 'icon' => 'add_home', 'route' => 'unit.index', 'active' => ['unit.*']];
    }
    if ($user?->can('technicians.view') || $user?->can('technicians.update') || $user?->can('technicians.delete')) {
        $links[] = ['label' => 'Teknisi', 'icon' => 'build', 'route' => 'teknisi.index', 'active' => ['teknisi.*']];
    } elseif ($user?->can('technicians.create')) {
        $links[] = ['label' => 'Buat Teknisi', 'icon' => 'engineering', 'route' => 'teknisi.index', 'active' => ['teknisi.*']];
    }
    if ($user?->can('rbac.view') || $user?->can('rbac.update')) {
        $links[] = ['label' => 'RBAC', 'icon' => 'admin_panel_settings', 'route' => 'rbac.index', 'active' => ['rbac.*']];
    }
    $avatar = $user?->avatar_url;
@endphp
<nav class="fixed inset-x-4 bottom-4 z-50 sm:bottom-4 sm:left-4 sm:right-auto sm:top-4 sm:w-16">
    {{-- Mobile bar --}}
    <div class="rounded-full bg-white px-3 py-2 shadow-lg sm:hidden">
        <ul class="flex items-center justify-around">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['active'] ?? $link['route']); @endphp
                <li>
                    <a href="{{ route($link['route']) }}" aria-label="{{ $link['label'] }}"
                        class="grid size-11 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-neutral-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profil"
                    class="grid size-11 place-items-center rounded-full hover:bg-neutral-100">
                    <img src="{{ $avatar }}" alt="" class="size-8 rounded-full bg-neutral-100 object-cover">
                </a>
            </li>

            <li>
                <button type="button" data-logout-open aria-label="Keluar"
                    class="grid size-11 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>
        </ul>
    </div>

    {{-- Desktop sidebar --}}
    <div class="hidden h-full rounded-full bg-white px-0 py-5 shadow-lg sm:block">
        <ul class="flex h-full flex-col items-center gap-4">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['active'] ?? $link['route']); @endphp
                <li>
                    <a href="{{ route($link['route']) }}" title="{{ $link['label'] }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-neutral-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li class="sm:mt-auto">
                <button type="button" data-logout-open title="Keluar" aria-label="Keluar"
                    class="grid size-10 place-items-center rounded-full text-neutral-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" title="Profil" aria-label="Profil">
                    <img src="{{ $avatar }}" alt="" class="size-10 rounded-full bg-neutral-100 object-cover">
                </a>
            </li>
        </ul>
    </div>
</nav>

<x-modal-logout />
