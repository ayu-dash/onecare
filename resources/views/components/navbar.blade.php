@php
    $links = [
        ['label' => 'Beranda', 'icon' => 'dashboard', 'route' => 'dashboard'],
        ['label' => 'Keluhan', 'icon' => 'warning', 'route' => 'keluhan.index'],
        ['label' => 'Tenant', 'icon' => 'group', 'route' => 'tenant.index'],
        ['label' => 'Unit', 'icon' => 'apartment', 'route' => 'unit.index'],
        ['label' => 'Teknisi', 'icon' => 'build', 'route' => 'teknisi.index'],
        ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'pengaturan.index', 'class' => 'sm:mt-auto'],
    ];
    $mobilePrimary = array_slice($links, 0, 4);
    $mobileOverflow = array_slice($links, 4);
@endphp

<nav class="fixed inset-x-4 bottom-4 z-50 sm:bottom-4 sm:left-4 sm:right-auto sm:top-4 sm:w-16">
    {{-- Mobile bar --}}
    <div class="rounded-full bg-white px-4 py-3 shadow-lg sm:hidden">
        <ul class="flex items-center justify-between gap-1">
            @foreach ($mobilePrimary as $link)
                @php $active = request()->routeIs(Str::before($link['route'], '.') . '*'); @endphp
                <li>
                    <a href="{{ route($link['route']) }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-gray-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <button type="button" data-nav-drawer-toggle aria-label="Menu lainnya" aria-expanded="false" aria-controls="nav-drawer"
                    class="grid size-10 place-items-center rounded-full text-gray-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </li>
        </ul>
    </div>

    {{-- Desktop sidebar --}}
    <div class="hidden h-full rounded-full bg-white px-0 py-5 shadow-lg sm:block">
        <ul class="flex h-full flex-col items-center gap-4">
            @foreach ($links as $link)
                @php $active = request()->routeIs(Str::before($link['route'], '.') . '*'); @endphp
                <li class="{{ $link['class'] ?? '' }}">
                    <a href="{{ route($link['route']) }}" title="{{ $link['label'] }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-gray-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Logout"
                        class="grid size-10 place-items-center rounded-full text-gray-500 hover:bg-neutral-100">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profile">
                    <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ auth()->user()->name ?? 'Guest' }}"
                        alt="" class="size-10 rounded-full bg-neutral-100">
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
            <p class="text-sm font-medium text-gray-500">Menu lainnya</p>
            <button type="button" data-nav-drawer-close aria-label="Tutup menu"
                class="grid size-8 place-items-center rounded-full text-gray-500 hover:bg-neutral-100">
                <span class="material-symbols-outlined text-xl!">close</span>
            </button>
        </div>

        <ul class="flex flex-col gap-1">
            @foreach ($mobileOverflow as $link)
                @php $active = request()->routeIs(Str::before($link['route'], '.') . '*'); @endphp
                <li>
                    <a href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 rounded-2xl px-3 py-2
                            {{ $active ? 'bg-secondary text-white' : 'text-gray-700 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                        <span class="text-sm font-medium">{{ $link['label'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 rounded-2xl px-3 py-2 text-gray-700 hover:bg-neutral-100">
                    <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ auth()->user()->name ?? 'Guest' }}"
                        alt="" class="size-6 rounded-full bg-neutral-100">
                    <span class="text-sm font-medium">Profil</span>
                </a>
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-2xl px-3 py-2 text-gray-700 hover:bg-neutral-100">
                        <span class="material-symbols-outlined">logout</span>
                        <span class="text-sm font-medium">Keluar</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('nav-drawer');
        const toggle = document.querySelector('[data-nav-drawer-toggle]');
        if (!drawer || !toggle) return;

        const closeButtons = drawer.querySelectorAll('[data-nav-drawer-close]');
        const setOpen = (open) => {
            drawer.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };

        toggle.addEventListener('click', () => setOpen(drawer.classList.contains('hidden')));
        closeButtons.forEach((btn) => btn.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });
    });
</script>
