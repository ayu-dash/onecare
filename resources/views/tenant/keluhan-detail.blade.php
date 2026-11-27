<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    @php
        $keluhan = [
            'kode' => $id ?? 'KLH-2026-0012',
            'judul' => 'AC kamar utama tidak dingin',
            'deskripsi' => 'Sejak tadi malam sekitar pukul 22.00, AC di kamar tidur utama mulai meneteskan air cukup deras sampai membasahi lantai. Suhu AC juga tidak dingin meskipun sudah disetel di 18°C. Mohon penanganan teknisi segera.',
            'status' => 'Diproses',
            'prioritas' => 'Tinggi',
            'kategori' => 'AC & Sirkulasi',
            'tanggal' => '25 Nov 2026, 09:15 WIB',
            'unit' => 'Tower B - Unit 0502 (Lantai 5)',
            'lokasi' => 'Kamar Tidur Utama — Plafon dekat jendela balkon',
            'tipe_hunian' => '2-Bedroom Suite',
        ];

        $fotos = [
            ['src' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-01.jpg'],
            ['src' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-02.jpg'],
        ];

        $riwayat = [
            ['label' => 'Diproses', 'waktu' => '25 Nov 2026, 10:30 WIB', 'judul' => 'Teknisi Ditugaskan', 'isi' => 'Keluhan Anda sedang ditangani oleh teknisi Hendra Kurniawan.'],
            ['label' => 'Menunggu', 'waktu' => '25 Nov 2026, 09:20 WIB', 'judul' => 'Laporan Diterima', 'isi' => 'Laporan berhasil divalidasi dan masuk ke antrean penanganan.'],
            ['label' => 'Dibuat',   'waktu' => '25 Nov 2026, 09:15 WIB', 'judul' => 'Keluhan Diajukan', 'isi' => 'Anda mengirimkan keluhan melalui portal tenant.'],
        ];
    @endphp

    <x-page role="tenant">

        <section class="grid items-start gap-4 lg:grid-cols-2">
            {{-- Detail keluhan --}}
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">{{ $keluhan['kode'] }}</span>
                    <x-badge type="status" :value="$keluhan['status']" />
                    <x-badge type="prioritas" :value="$keluhan['prioritas']">Prioritas {{ $keluhan['prioritas'] }}</x-badge>
                    <span class="badge bg-info-50 text-info-700">{{ $keluhan['kategori'] }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    {{ $keluhan['tanggal'] }}
                </p>

                <h2 class="mt-4 text-xl font-bold leading-snug text-secondary">{{ $keluhan['judul'] }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $keluhan['deskripsi'] }}</p>

                <x-detail.unit-lokasi :unit="$keluhan['unit']" :lokasi="$keluhan['lokasi']" :tipe-hunian="$keluhan['tipe_hunian']" class="mt-5" />

                <x-detail.foto-bukti :fotos="$fotos" class="mt-5" />
            </div>

            <x-detail.riwayat :items="$riwayat" title="Riwayat Status" subtitle="Perkembangan penanganan keluhan Anda" :show-count="true" />
        </section>
    </x-page>
</x-layout>
