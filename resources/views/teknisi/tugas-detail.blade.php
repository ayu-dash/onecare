<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Tugas' }}</x-slot:title>

    @php
        $t = $complaint->tenant;
        $u = $t?->user;
        $unit = $complaint->unit;
        $hp = $t?->no_hp ?? '-';
        $hpDigits = preg_replace('/\D/', '', $hp);
        if (str_starts_with($hpDigits, '0')) {
            $hpDigits = '62' . substr($hpDigits, 1);
        }
        $waUrl = 'https://wa.me/' . $hpDigits . '?text=' . rawurlencode(
            "Halo " . ($u?->name ?? 'Tenant') . ", saya teknisi yang menangani keluhan {$complaint->kode} ({$complaint->judul}) di unit " . ($unit?->nama ?? '-') . "."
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
    @endphp

    <x-page role="teknisi">
        <section class="grid items-start gap-4 lg:grid-cols-2">
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $complaint->kode }}</span>
                    <x-badge type="status" :value="$complaint->status->value" />
                    <x-badge type="prioritas" :value="$complaint->prioritas->value">Prioritas {{ $complaint->prioritas->value }}</x-badge>
                    <span class="badge bg-info-50 text-info-700">{{ $complaint->kategori }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span> {{ $complaint->tanggal_lapor?->translatedFormat('d M Y, H:i') }} WIB
                </p>

                <h2 class="mt-4 text-xl font-bold leading-snug text-secondary">{{ $complaint->judul }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $complaint->deskripsi }}</p>

                <x-detail.unit-lokasi
                    :unit="$unit?->nama ?? '-'"
                    :lokasi="$unit?->lantai_label ?? '-'"
                    :tipe-hunian="$unit?->tipe"
                    class="mt-5"
                />

                @if (count($fotos))
                    <x-detail.foto-bukti :fotos="$fotos" class="mt-5" />
                @endif

                <x-detail.pelapor
                    :tenant="$u?->name ?? '-'"
                    :hp="$hp"
                    :email="$u?->email ?? '-'"
                    :masa-sewa="$t?->tanggal_akhir_sewa ? 's/d ' . $t->tanggal_akhir_sewa->translatedFormat('d M Y') : null"
                    :wa-url="$waUrl"
                    :mail-url="$mailUrl"
                    :hp-digits="$hpDigits"
                />

                @if (! in_array($complaint->status->value, ['Selesai', 'Ditolak', 'Dibatalkan']))
                    <div class="mt-5">
                        <button type="button" onclick="document.getElementById('modal-update-status').showModal()"
                                class="btn btn-primary w-full">
                            <span class="material-symbols-outlined text-[18px]!">edit_note</span> Perbarui Status
                        </button>
                    </div>
                @endif
            </div>

            <x-detail.riwayat :items="$riwayat" title="Riwayat Penanganan" />
        </section>
    </x-page>

    <x-modal-update-status
        :action="route('teknisi.tugas.status', $complaint)"
        :subtitle="$complaint->kode . ' — ' . $complaint->judul"
        :current-status="$complaint->status->value"
    />
</x-layout>
