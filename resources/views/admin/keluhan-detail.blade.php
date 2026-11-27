<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Keluhan' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        @php
            $t = $complaint->tenant;
            $u = $t?->user;
            $unit = $complaint->unit;
            $hpDigits = preg_replace('/\D/', '', $t?->no_hp ?? '');
            if (str_starts_with($hpDigits, '0')) {
                $hpDigits = '62' . substr($hpDigits, 1);
            }
            $waUrl = 'https://wa.me/' . $hpDigits . '?text=' . rawurlencode(
                "Halo " . ($u?->name ?? 'Tenant') . ", kami dari tim pengelola menindaklanjuti keluhan {$complaint->kode} ({$complaint->judul}) di unit " . ($unit?->nama ?? '-') . "."
            );
            $mailUrl = 'mailto:' . ($u?->email ?? '') . '?subject=' . rawurlencode('Penanganan keluhan ' . $complaint->kode);

            $fotos = $complaint->photos->map(fn ($p) => [
                'src' => asset('storage/' . $p->path),
                'nama' => $p->nama_asli,
            ])->all();

            $riwayat = $complaint->histories->map(fn ($h) => [
                'label' => $h->status,
                'waktu' => $h->created_at?->translatedFormat('d M Y, H:i') . ' WIB',
                'judul' => $h->judul,
                'isi' => $h->keterangan,
                'file' => $h->lampiran_path ? ['nama' => $h->lampiran_nama ?? 'Lampiran', 'info' => $h->lampiran_info] : null,
            ])->all();

            $statusBadge = [
                'Tersedia' => 'bg-success-50 text-success-700',
                'Bertugas' => 'bg-warning-100 text-warning-700',
                'Nonaktif' => 'bg-neutral-100 text-neutral-500',
            ];
            $statusDot = [
                'Tersedia' => 'bg-success-700',
                'Bertugas' => 'bg-warning-600',
                'Nonaktif' => 'bg-neutral-400',
            ];
        @endphp

        <section class="grid items-start gap-4 lg:grid-cols-2">
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $complaint->kode }}</span>
                    <x-badge type="status" :value="$complaint->status->value" />
                    <x-badge type="prioritas" :value="$complaint->prioritas->value" />
                    <span class="badge bg-primary-50 text-primary-700">{{ $complaint->kategori }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    {{ $complaint->tanggal_lapor?->translatedFormat('d M Y, H:i') }} WIB
                </p>

                <h1 class="mt-4 text-xl font-bold leading-snug">{{ $complaint->judul }}</h1>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $complaint->deskripsi }}</p>

                <x-detail.unit-lokasi
                    :unit="$unit?->nama ?? '-'"
                    :lokasi="$unit?->lantai_label ?? '-'"
                    :tipe-hunian="$unit?->tipe"
                    class="mt-5"
                />

                @if (count($fotos))
                    <x-detail.foto-bukti :fotos="$fotos" title="Foto Bukti Kerusakan dari Tenant" :count-label="count($fotos) . ' Foto Terlampir'" class="mt-5" />
                @endif

                <x-detail.pelapor
                    :tenant="$u?->name ?? '-'"
                    :hp="$t?->no_hp ?? '-'"
                    :email="$u?->email ?? '-'"
                    :masa-sewa="$t?->tanggal_akhir_sewa ? 's/d ' . $t->tanggal_akhir_sewa->translatedFormat('d M Y') : null"
                    :wa-url="$waUrl"
                    :mail-url="$mailUrl"
                    :hp-digits="$hpDigits"
                />

                @can('complaints.update')
                    @if (in_array($complaint->status->value, ['Menunggu', 'Diproses', 'Ditugaskan']))
                        @php $canAssignReject = $complaint->status->value === 'Menunggu'; @endphp
                        <div class="mt-5 grid grid-cols-1 gap-2 {{ $canAssignReject ? 'sm:grid-cols-2' : '' }}">
                            @if ($canAssignReject)
                                <form method="POST" action="{{ route('keluhan.reject', $complaint) }}" class="sm:flex-1" onsubmit="return confirm('Tolak laporan keluhan ini?')">
                                    @csrf
                                    <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-full bg-danger-100 px-4 text-sm font-semibold text-danger-600 transition hover:bg-danger-100">
                                        <span class="material-symbols-outlined text-[18px]!">close</span> Tolak
                                    </button>
                                </form>
                                <button type="button" class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:flex-1" onclick="document.getElementById('modal-tugaskan').showModal()">
                                    <span class="material-symbols-outlined text-[18px]!">engineering</span> Tugaskan
                                </button>
                            @else
                                <form method="POST" action="{{ route('keluhan.cancel', $complaint) }}" onsubmit="return confirm('Batalkan keluhan ini?')">
                                    @csrf
                                    <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-full bg-danger-100 px-4 text-sm font-semibold text-danger-600 transition hover:bg-danger-200">
                                        <span class="material-symbols-outlined text-[18px]!">cancel</span> Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endcan
            </div>

            <div class="flex flex-col gap-4 lg:sticky lg:top-4">
                <x-detail.riwayat :items="$riwayat" title="Riwayat Tindak Lanjut" subtitle="Linimasa pembaruan status" :count-label="count($riwayat) . ' Aktivitas Tercatat'" />
            </div>
        </section>

        @can('complaints.update')
        <dialog id="modal-tugaskan"
                onclick="if (event.target === this) this.close()"
                class="m-auto w-[calc(100%-2rem)] max-w-md overflow-visible rounded-3xl bg-white p-0 shadow-xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('keluhan.assign', $complaint) }}" class="flex max-h-[90dvh] flex-col">
                @csrf

                <div class="flex items-start gap-3 p-5 pb-4">
                    <div class="grid size-11 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-bold leading-tight">Tugaskan Teknisi</h2>
                        <p class="text-xs text-neutral-400">Pilih teknisi yang tersedia untuk menangani keluhan ini</p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="grid size-8 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]!">close</span>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-5">
                    <div class="rounded-2xl bg-neutral-50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs">
                                <span class="font-mono font-bold">{{ $complaint->kode }}</span>
                                <span class="mx-1 text-neutral-300">•</span>
                                <span class="text-neutral-400">{{ $complaint->tanggal_lapor?->translatedFormat('d M Y, H:i') }}</span>
                            </p>
                            <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-1 text-[10px] font-semibold text-primary-700">
                                {{ $complaint->kategori }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm font-medium">{{ $complaint->judul }}</p>
                        <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-neutral-500">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">apartment</span> {{ $unit?->nama ?? '-' }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">person</span> {{ $u?->name ?? '-' }}
                            </span>
                        </p>
                    </div>

                    <label for="prioritas-tugas" class="mt-5 block text-sm font-semibold">Tingkat Prioritas Penanganan</label>
                    <div class="relative mt-2">
                        <select id="prioritas-tugas" name="prioritas"
                                class="h-11 w-full appearance-none rounded-xl bg-neutral-50 pl-4 pr-10 text-sm font-medium ring-1 ring-neutral-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="tinggi" @selected(mb_strtolower($complaint->prioritas->value) === 'tinggi')>Tinggi (Segera / &lt; 4 Jam)</option>
                            <option value="sedang" @selected(mb_strtolower($complaint->prioritas->value) === 'sedang')>Sedang (&lt; 24 Jam)</option>
                            <option value="rendah" @selected(mb_strtolower($complaint->prioritas->value) === 'rendah')>Rendah (&lt; 3 Hari)</option>
                        </select>
                        <span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-neutral-400">expand_more</span>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold">
                            Pilih Teknisi <span class="font-normal text-neutral-400">({{ $technicians->count() }} Terdaftar)</span>
                        </p>
                    </div>

                    <div class="mt-3 flex flex-col gap-2.5">
                        @forelse ($technicians as $tech)
                            @php $techStatus = $tech->status->value; @endphp
                            <label class="group flex cursor-pointer items-center gap-3 rounded-2xl border-2 border-transparent bg-neutral-50 p-3 transition hover:bg-neutral-100 has-checked:border-tertiary has-checked:bg-white has-checked:shadow-sm">
                                <input type="radio" name="technician_id" value="{{ $tech->id }}" class="sr-only" required @checked($complaint->technician_id === $tech->id)>

                                <div class="relative shrink-0">
                                    <img src="{{ $tech->foto ? asset('storage/' . $tech->foto) : 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' . urlencode($tech->user?->name ?? 'Teknisi') }}" alt="{{ $tech->user?->name }}" class="size-11 rounded-full bg-neutral-200 object-cover">
                                    <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full ring-2 ring-white {{ $statusDot[$techStatus] ?? 'bg-neutral-400' }}"></span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-sm font-bold">{{ $tech->user?->name }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusBadge[$techStatus] ?? 'bg-neutral-100 text-neutral-500' }}">{{ $techStatus }}</span>
                                    </div>
                                    <p class="text-xs text-neutral-500">{{ $tech->keahlian }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-1.5 text-[11px] text-neutral-500">
                                        <span>{{ $tech->selesai_count }} selesai</span>
                                        <span class="text-neutral-300">•</span>
                                        <span>{{ $tech->aktif_count }} Tugas Aktif</span>
                                    </p>
                                </div>

                                <span class="grid size-6 shrink-0 place-items-center rounded-full bg-neutral-100 text-transparent transition group-has-checked:bg-tertiary group-has-checked:text-white">
                                    <span class="material-symbols-outlined text-[16px]!">check</span>
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-neutral-400">Belum ada teknisi terdaftar.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 p-5 pt-4">
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="h-11 rounded-full bg-neutral-100 px-5 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex h-11 flex-1 items-center justify-center gap-1.5 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:flex-none">
                        Tugaskan Teknisi
                        <span class="material-symbols-outlined text-[18px]!">arrow_forward</span>
                    </button>
                </div>
            </form>
        </dialog>
        @endcan
    </x-page>
</x-layout>
