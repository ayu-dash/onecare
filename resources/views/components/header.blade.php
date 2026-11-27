@props(['greeting' => 'Halo, Admin!'])

@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
    $notifications = $user?->notifications()->latest()->limit(8)->get() ?? collect();
@endphp

<header class="flex items-center gap-4 pt-6">
    <img src="{{ $user->avatar_url }}"
        alt="avatar"
        class="size-10 shrink-0 rounded-full bg-white object-cover">

    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-medium leading-tight">{{ $greeting }}</h1>
    </div>

    <div class="relative flex shrink-0 gap-3">
        <button type="button" data-notif-toggle aria-label="Notifikasi"
            class="relative grid size-12 place-items-center rounded-full bg-white shadow-sm transition-colors hover:bg-neutral-50">
            <span class="material-symbols-outlined">notifications</span>
            @if ($unreadCount > 0)
                <span class="absolute -right-0.5 -top-0.5 grid min-w-5 h-5 place-items-center rounded-full bg-danger-500 px-1 text-[10px] font-bold text-white">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
            @endif
        </button>

        <div data-notif-panel class="absolute right-0 top-14 z-50 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-black/5">
            <div class="flex items-center justify-between border-b border-neutral-100 px-4 py-3">
                <p class="text-sm font-semibold text-secondary">Notifikasi</p>
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.readAll') }}">
                        @csrf
                        <button type="submit" class="text-xs font-medium text-primary hover:underline">Tandai semua dibaca</button>
                    </form>
                @endif
            </div>

            <div class="max-h-96 overflow-y-auto">
                @forelse ($notifications as $n)
                    @php
                        $data = $n->data ?? [];
                        $isUnread = is_null($n->read_at);
                        $url = route('notifications.read', $n->id);
                    @endphp
                    <a href="{{ $url }}" class="flex gap-3 border-b border-neutral-50 px-4 py-3 transition hover:bg-neutral-50 {{ $isUnread ? 'bg-primary-50/30' : '' }}">
                        <div class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-full {{ $isUnread ? 'bg-primary-50 text-primary' : 'bg-neutral-100 text-neutral-400' }}">
                            <span class="material-symbols-outlined text-[18px]!">notifications</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-secondary">{{ $data['title'] ?? 'Notifikasi' }}</p>
                            <p class="mt-0.5 text-xs text-neutral-500 line-clamp-2">{{ $data['message'] ?? '' }}</p>
                            <p class="mt-1 text-[11px] text-neutral-400">{{ $n->created_at?->diffForHumans() }}</p>
                        </div>
                        @if ($isUnread)
                            <span class="mt-2 size-2 shrink-0 rounded-full bg-primary"></span>
                        @endif
                    </a>
                @empty
                    <div class="px-4 py-8 text-center text-sm text-neutral-400">Belum ada notifikasi.</div>
                @endforelse
            </div>
        </div>
    </div>
</header>

<script>
    (() => {
        const root = document.currentScript?.previousElementSibling?.closest('header') || document.querySelector('header');
        const toggle = root?.querySelector('[data-notif-toggle]');
        const panel = root?.querySelector('[data-notif-panel]');
        if (!toggle || !panel) return;
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            panel.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!panel.classList.contains('hidden') && !root.contains(e.target)) panel.classList.add('hidden');
        });
    })();
</script>
