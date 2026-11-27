<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Keluhan' }}</x-slot:title>

    @php
        $unit = $complaint->unit;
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

    <x-page role="tenant">
        <section class="grid items-start gap-4 lg:grid-cols-2">
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $complaint->kode }}</span>
                    <x-badge type="status" :value="$complaint->status->value" />
                    <x-badge type="prioritas" :value="$complaint->prioritas->value">Prioritas {{ $complaint->prioritas->value }}</x-badge>
                    <span class="badge bg-info-50 text-info-700">{{ $complaint->kategori }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    {{ $complaint->tanggal_lapor?->translatedFormat('d M Y, H:i') }} WIB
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

                @if (! in_array($complaint->status->value, ['Selesai', 'Ditolak', 'Dibatalkan']))
                    <div class="mt-5 border-t border-neutral-100 pt-4">
                        <form method="POST" action="{{ route('keluhan.cancel', $complaint) }}" onsubmit="return confirm('Batalkan keluhan ini?')">
                            @csrf
                            <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-neutral-100 px-5 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                                <span class="material-symbols-outlined text-[18px]!">cancel</span> Batalkan Keluhan
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <x-detail.riwayat :items="$riwayat" title="Riwayat Status" subtitle="Perkembangan penanganan keluhan Anda" :show-count="true" />
        </section>
    </x-page>
</x-layout>
