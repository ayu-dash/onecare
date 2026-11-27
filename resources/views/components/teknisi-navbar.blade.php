@php
    $links = [
        ['label' => 'Beranda', 'icon' => 'dashboard', 'route' => 'teknisi.dashboard'],
        ['label' => 'Tugas Saya', 'icon' => 'assignment', 'route' => 'teknisi.tugas.index'],
    ];
@endphp

<nav class="fixed inset-x-4 bottom-4 z-50 sm:bottom-4 sm:left-4 sm:right-auto sm:top-4 sm:w-16">
    {{-- Mobile bar --}}
    <div class="rounded-full bg-white px-4 py-3 shadow-lg sm:hidden">
        <ul class="flex items-center justify-between gap-1">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <li>
                    <a href="{{ route($link['route']) }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-gray-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li>
                <button type="button" data-logout-open aria-label="Logout"
                    class="grid size-10 place-items-center rounded-full text-gray-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profil"
                    class="grid size-10 place-items-center rounded-full">
                    <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ auth()->user()->name ?? 'Guest' }}"
                        alt="Foto profil" class="size-10 rounded-full bg-neutral-100">
                </a>
            </li>
        </ul>
    </div>

    {{-- Desktop sidebar --}}
    <div class="hidden h-full rounded-full bg-white px-0 py-5 shadow-lg sm:block">
        <ul class="flex h-full flex-col items-center gap-4">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <li class="{{ $link['class'] ?? '' }}">
                    <a href="{{ route($link['route']) }}" title="{{ $link['label'] }}" aria-label="{{ $link['label'] }}"
                        class="grid size-10 place-items-center rounded-full
                            {{ $active ? 'bg-secondary text-white' : 'text-gray-500 hover:bg-neutral-100' }}">
                        <span class="material-symbols-outlined">{{ $link['icon'] }}</span>
                    </a>
                </li>
            @endforeach

            <li class="sm:mt-auto">
                <button type="button" data-logout-open aria-label="Logout"
                    class="grid size-10 place-items-center rounded-full text-gray-500 hover:bg-neutral-100">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </li>

            <li>
                <a href="{{ route('profile.index') }}" aria-label="Profil">
                    <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ auth()->user()->name ?? 'Guest' }}"
                        alt="Foto profil" class="size-10 rounded-full bg-neutral-100">
                </a>
            </li>
        </ul>
    </div>
</nav>

<dialog id="modal-logout"
        class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <div class="p-6 text-center">
        <div class="mx-auto grid size-14 place-items-center rounded-full bg-red-50 text-red-500">
            <span class="material-symbols-outlined text-[28px]!">logout</span>
        </div>
        <h3 class="mt-4 text-lg font-bold text-gray-900">Konfirmasi Keluar</h3>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Apakah Anda yakin ingin keluar dari akun ini?</p>
    </div>
    <div class="flex items-center gap-3 border-t border-gray-100 px-6 py-4">
        <button type="button" data-logout-close
                class="h-11 flex-1 rounded-full bg-gray-100 px-5 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
            Batal
        </button>
        <form method="POST" action="{{ route('logout') }}" class="flex-1">
            @csrf
            <button type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-red-600 px-5 text-sm font-semibold text-white transition hover:bg-red-700">
                <span class="material-symbols-outlined text-[18px]!">logout</span>
                Keluar
            </button>
        </form>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const logoutModal = document.getElementById('modal-logout');
        if (!logoutModal) return;
        document.querySelectorAll('[data-logout-open]').forEach((btn) => btn.addEventListener('click', () => logoutModal.showModal()));
        logoutModal.querySelectorAll('[data-logout-close]').forEach((btn) => btn.addEventListener('click', () => logoutModal.close()));
        logoutModal.addEventListener('click', (e) => { if (e.target === logoutModal) logoutModal.close(); });
    });
</script>
