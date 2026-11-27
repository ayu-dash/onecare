@props([
    'tenant',
    'hp',
    'email',
    'masaSewa' => null,
    'waUrl' => '#',
    'mailUrl' => '#',
    'hpDigits' => '',
])

<div {{ $attributes->class(['mt-5 border-t border-neutral-100 pt-4']) }}>
    <p class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Informasi Pelapor / Tenant</p>

    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-neutral-50 p-3">
        <div class="flex items-center gap-3">
            <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed={{ urlencode($tenant) }}"
                 alt="{{ $tenant }}"
                 class="size-12 rounded-full bg-neutral-200 object-cover">
            <div>
                <p class="font-bold">{{ $tenant }}</p>
                @if ($masaSewa)
                    <p class="text-xs text-neutral-400">Masa Sewa: {{ $masaSewa }}</p>
                @endif
                <p class="mt-1 flex flex-wrap gap-x-3 text-[11px] text-neutral-500">
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]!">call</span> {{ $hp }}
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]!">mail</span> {{ $email }}
                    </span>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white px-3 text-xs font-semibold ring-1 ring-neutral-200 transition hover:bg-neutral-50">
                <span class="material-symbols-outlined text-[16px]! text-primary">chat</span> WhatsApp
            </a>
            <a href="{{ $mailUrl }}"
               class="grid size-9 place-items-center rounded-full bg-white ring-1 ring-neutral-200 transition hover:bg-neutral-50" aria-label="Email">
                <span class="material-symbols-outlined text-[18px]!">email</span>
            </a>
            <a href="tel:+{{ $hpDigits }}"
               class="grid size-9 place-items-center rounded-full bg-white ring-1 ring-neutral-200 transition hover:bg-neutral-50" aria-label="Telepon">
                <span class="material-symbols-outlined text-[18px]!">call</span>
            </a>
        </div>
    </div>
</div>
