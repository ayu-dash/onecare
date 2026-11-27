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

    <div class="relative flex shrink-0 gap-3" data-notif-root data-notif-url="{{ route('notifications.index') }}">
        <button type="button" data-notif-toggle aria-label="Notifikasi"
            class="relative grid size-12 place-items-center rounded-full bg-white shadow-sm transition-colors hover:bg-neutral-50">
            <span class="material-symbols-outlined">notifications</span>
            <span data-notif-badge class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute -right-0.5 -top-0.5 grid min-w-5 h-5 place-items-center rounded-full bg-danger-500 px-1 text-[10px] font-bold text-white">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        </button>

        <div data-notif-panel class="absolute right-0 top-14 z-50 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-black/5">
            <div class="flex items-center justify-between border-b border-neutral-100 px-4 py-3">
                <p class="text-sm font-semibold text-secondary">Notifikasi</p>
                <form method="POST" action="{{ route('notifications.readAll') }}" data-notif-readall class="{{ $unreadCount > 0 ? '' : 'hidden' }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-primary hover:underline">Tandai semua dibaca</button>
                </form>
            </div>

            <div class="max-h-96 overflow-y-auto" data-notif-list>
                @forelse ($notifications as $n)
                    @php
                        $data = $n->data ?? [];
                        $isUnread = is_null($n->read_at);
                    @endphp
                    <a href="{{ route('notifications.read', $n->id) }}" class="flex gap-3 border-b border-neutral-50 px-4 py-3 transition hover:bg-neutral-50 {{ $isUnread ? 'bg-primary-50/30' : '' }}">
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
        const root = document.querySelector('[data-notif-root]');
        if (!root) return;
        const toggle = root.querySelector('[data-notif-toggle]');
        const panel = root.querySelector('[data-notif-panel]');
        const badge = root.querySelector('[data-notif-badge]');
        const list = root.querySelector('[data-notif-list]');
        const readAll = root.querySelector('[data-notif-readall]');
        const url = root.dataset.notifUrl;

        toggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            panel.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!panel.classList.contains('hidden') && !root.contains(e.target)) panel.classList.add('hidden');
        });

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));

        const render = (data) => {
            const unread = Number(data.unread || 0);
            badge.textContent = unread > 99 ? '99+' : String(unread);
            badge.classList.toggle('hidden', unread <= 0);
            readAll.classList.toggle('hidden', unread <= 0);

            const items = Array.isArray(data.notifications) ? data.notifications : [];
            if (!items.length) {
                list.innerHTML = '<div class="px-4 py-8 text-center text-sm text-neutral-400">Belum ada notifikasi.</div>';
                return;
            }
            list.innerHTML = items.map(n => {
                const unreadItem = !n.read_at;
                return `
                    <a href="${esc(n.url)}" class="flex gap-3 border-b border-neutral-50 px-4 py-3 transition hover:bg-neutral-50 ${unreadItem ? 'bg-primary-50/30' : ''}">
                        <div class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-full ${unreadItem ? 'bg-primary-50 text-primary' : 'bg-neutral-100 text-neutral-400'}">
                            <span class="material-symbols-outlined text-[18px]!">notifications</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-secondary">${esc(n.title)}</p>
                            <p class="mt-0.5 text-xs text-neutral-500 line-clamp-2">${esc(n.message)}</p>
                            <p class="mt-1 text-[11px] text-neutral-400">${esc(n.time || '')}</p>
                        </div>
                        ${unreadItem ? '<span class="mt-2 size-2 shrink-0 rounded-full bg-primary"></span>' : ''}
                    </a>`;
            }).join('');
        };

        const poll = async () => {
            if (document.hidden) return;
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                if (!res.ok) return;
                render(await res.json());
            } catch (_) {}
        };

        setInterval(poll, 15000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
    })();
</script>
