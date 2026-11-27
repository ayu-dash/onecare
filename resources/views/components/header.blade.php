@props(['greeting' => 'Halo, Admin!'])

<header class="flex items-center gap-4 pt-6">
    {{-- avatar --}}
    <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ auth()->user()->name ?? 'Guest' }}"
        alt="avatar"
        class="size-10 shrink-0 rounded-full bg-white">

    {{-- sapaan --}}
    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-medium leading-tight">{{ $greeting }}</h1>
    </div>

    {{-- aksi --}}
    <div class="flex shrink-0 gap-3">
        <button type="button" aria-label="Notifikasi"
            class="grid size-12 place-items-center rounded-full bg-white shadow-sm transition-colors hover:bg-neutral-50">
            <span class="material-symbols-outlined">notifications</span>
        </button>
    </div>
</header>
