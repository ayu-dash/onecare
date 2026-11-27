<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    @php
        $tugas = [
            'kode' => $id ?? 'KLH-2026-0012',
            'judul' => 'AC kamar utama tidak dingin',
            'deskripsi' => 'AC di kamar tidur utama meneteskan air cukup deras dan tidak dingin meskipun sudah disetel di 18°C. Perlu pengecekan saluran pembuangan dan freon.',
            'status' => 'Diproses',
            'prioritas' => 'Tinggi',
            'kategori' => 'AC & Sirkulasi',
            'tanggal' => '25 Nov 2026, 09:15 WIB',
            'tenant' => 'Siti Rahmawati',
            'email' => 'siti.rahma@megaindo.co.id',
            'hp' => '+62 812-9842-1102',
            'masa_sewa' => 's/d 31 Des 2027',
            'unit' => 'Tower B - Unit 0502 (Lantai 5)',
            'lokasi' => 'Kamar Tidur Utama — Plafon dekat jendela balkon',
            'tipe_hunian' => '2-Bedroom Suite',
        ];

        $hpDigits = preg_replace('/\D/', '', $tugas['hp']);
        if (str_starts_with($hpDigits, '0')) {
            $hpDigits = '62' . substr($hpDigits, 1);
        }
        $waUrl = 'https://wa.me/' . $hpDigits . '?text=' . rawurlencode(
            "Halo {$tugas['tenant']}, saya teknisi yang menangani keluhan {$tugas['kode']} ({$tugas['judul']}) di unit {$tugas['unit']}."
        );
        $mailUrl = 'mailto:' . $tugas['email'] . '?subject=' . rawurlencode('Penanganan keluhan ' . $tugas['kode']);

        $fotos = [
            ['src' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-01.jpg'],
            ['src' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-02.jpg'],
        ];

        $riwayat = [
            ['label' => 'Diproses', 'waktu' => '25 Nov 2026, 10:30 WIB', 'judul' => 'Sedang Dikerjakan', 'isi' => 'Teknisi sedang melakukan pengecekan unit AC dan saluran pembuangan.'],
            ['label' => 'Menunggu', 'waktu' => '25 Nov 2026, 09:20 WIB', 'judul' => 'Tugas Diterima', 'isi' => 'Tugas ditugaskan oleh admin dan menunggu penanganan teknisi.'],
        ];
    @endphp

    <x-page role="teknisi">

        <section class="grid items-start gap-4 lg:grid-cols-2">
            {{-- KOLOM KIRI: detail keluhan --}}
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $tugas['kode'] }}</span>
                    <x-badge type="status" :value="$tugas['status']" />
                    <x-badge type="prioritas" :value="$tugas['prioritas']">Prioritas {{ $tugas['prioritas'] }}</x-badge>
                    <span class="badge bg-info-50 text-info-700">{{ $tugas['kategori'] }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span> {{ $tugas['tanggal'] }}
                </p>

                <h2 class="mt-4 text-xl font-bold leading-snug text-secondary">{{ $tugas['judul'] }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $tugas['deskripsi'] }}</p>

                <x-detail.unit-lokasi :unit="$tugas['unit']" :lokasi="$tugas['lokasi']" :tipe-hunian="$tugas['tipe_hunian']" class="mt-5" />

                <x-detail.foto-bukti :fotos="$fotos" class="mt-5" />

                <x-detail.pelapor
                    :tenant="$tugas['tenant']"
                    :hp="$tugas['hp']"
                    :email="$tugas['email']"
                    :masa-sewa="$tugas['masa_sewa']"
                    :wa-url="$waUrl"
                    :mail-url="$mailUrl"
                    :hp-digits="$hpDigits"
                />

                <div class="mt-5">
                    <button type="button" onclick="document.getElementById('modal-update-status').showModal()"
                            class="btn btn-primary w-full">
                        <span class="material-symbols-outlined text-[18px]!">edit_note</span> Perbarui Status
                    </button>
                </div>
            </div>

            <x-detail.riwayat :items="$riwayat" title="Riwayat Penanganan" />
        </section>
    </x-page>

    <x-modal-update-status
        :subtitle="$tugas['kode'] . ' — ' . $tugas['judul']"
        :current-status="$tugas['status']"
    />
</x-layout>
