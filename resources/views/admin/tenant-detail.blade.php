<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Tenant' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        @php
            $nama = $tenant->user?->name ?? '-';
            $email = $tenant->user?->email ?? '-';
            $hp = $tenant->no_hp ?? '-';
            $isActive = (bool) $tenant->user?->is_active;
            $isExpired = $tenant->tanggal_akhir_sewa?->isBefore(now()->startOfDay()) ?? false;
            $statusLabel = $isExpired ? 'Kedaluwarsa' : ($isActive ? 'Aktif' : 'Nonaktif');
            $kode = 'TNT-' . str_pad((string) $tenant->id, 4, '0', STR_PAD_LEFT);
        @endphp

        <section class="grid items-start gap-4 lg:grid-cols-2">
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $kode }}</span>
                    <x-badge type="status" :value="$statusLabel" />
                    <span class="badge bg-info-50 text-info-700">
                        <span class="material-symbols-outlined text-[14px]!">apartment</span> {{ $tenant->tipe_tenant ?? 'Residensial' }}
                    </span>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <img src="{{ $tenant->foto ? asset('storage/' . $tenant->foto) : 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' . urlencode($nama) }}"
                         alt="{{ $nama }}"
                         class="size-20 rounded-full bg-neutral-200 object-cover">
                    <div class="min-w-0 flex-1">
                        <h1 class="text-xl font-bold leading-snug">{{ $nama }}</h1>
                        <p class="text-sm text-neutral-500">{{ $tenant->nama_usaha ?? ($tenant->tipe_tenant ?? '-') }}</p>
                        <p class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-neutral-500">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">mail</span> {{ $email }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">call</span> {{ $hp }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="mt-5 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Informasi Tenant</p>
                    <dl class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="text-xs text-neutral-400">Nama Lengkap / PIC</dt>
                            <dd class="font-medium text-secondary">{{ $nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-neutral-400">Nama Usaha</dt>
                            <dd class="font-medium text-secondary">{{ $tenant->nama_usaha ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-neutral-400">Email</dt>
                            <dd class="font-medium text-secondary break-all">{{ $email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-neutral-400">Nomor HP / WhatsApp</dt>
                            <dd class="font-medium text-secondary">{{ $hp }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-4 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Unit &amp; Masa Sewa</p>
                    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-neutral-500">apartment</span>
                            <div>
                                <p class="font-bold">{{ $tenant->unit?->nama ?? '-' }}</p>
                                <p class="text-xs text-neutral-500">{{ $tenant->unit?->lantai_label ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-neutral-400">Tipe Unit</p>
                            <p class="text-sm font-bold">{{ $tenant->unit?->tipe ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="text-xs text-neutral-400">Mulai Sewa</dt>
                            <dd class="font-medium text-secondary">{{ $tenant->tanggal_mulai_sewa?->translatedFormat('d M Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-neutral-400">Akhir Sewa</dt>
                            <dd class="font-medium text-secondary">{{ $tenant->tanggal_akhir_sewa?->translatedFormat('d M Y') ?? '-' }}</dd>
                        </div>
                    </div>
                </div>

                <div class="mt-4 grid gap-2 sm:grid-cols-2">
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $hp) }}" target="_blank"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-primary-50 px-4 text-sm font-semibold text-primary-700 transition hover:bg-primary-100">
                        <span class="material-symbols-outlined text-[18px]!">chat</span> WhatsApp
                    </a>
                    <a href="mailto:{{ $email }}"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-danger-50 px-4 text-sm font-semibold text-danger-700 transition hover:bg-neutral-200">
                        <span class="material-symbols-outlined text-[18px]!">mail</span> Kirim Email
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:sticky lg:top-4">
                <div class="card shadow-sm">
                    <h2 class="text-lg font-bold">Ringkasan</h2>
                    <div class="mt-4 grid grid-cols-3 gap-3">
                        <div class="rounded-2xl bg-neutral-50 p-3 text-center">
                            <p class="text-2xl font-bold text-secondary">{{ $tenantStats['total'] }}</p>
                            <p class="text-[11px] text-neutral-500">Total Keluhan</p>
                        </div>
                        <div class="rounded-2xl bg-warning-50 p-3 text-center">
                            <p class="text-2xl font-bold text-warning-700">{{ $tenantStats['aktif'] }}</p>
                            <p class="text-[11px] text-warning-700/80">Aktif</p>
                        </div>
                        <div class="rounded-2xl bg-primary-50 p-3 text-center">
                            <p class="text-2xl font-bold text-primary-700">{{ $tenantStats['selesai'] }}</p>
                            <p class="text-[11px] text-primary-700/80">Selesai</p>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">Riwayat Keluhan</h2>
                        </div>
                    </div>

                    <div class="mt-4 divide-y divide-neutral-100">
                        @forelse ($tenant->complaints as $k)
                            <div class="flex items-start justify-between gap-3 rounded-xl bg-neutral-50/50 px-3.5 py-3 transition hover:bg-neutral-100 mb-1">
                                <div class="min-w-0">
                                    <p class="font-mono text-[11px] text-neutral-400">{{ $k->kode }}</p>
                                    <p class="mt-0.5 text-sm font-medium text-secondary">{{ $k->judul }}</p>
                                    <p class="mt-1 text-[11px] text-neutral-400">{{ $k->tanggal_lapor?->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1.5">
                                    <x-badge type="status" :value="$k->status->value" />
                                    <x-badge type="prioritas" :value="$k->prioritas->value" />
                                </div>
                            </div>
                        @empty
                            <p class="py-4 text-sm text-neutral-400">Belum ada riwayat keluhan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </x-page>
</x-layout>
