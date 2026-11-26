<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Keluhan' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-tenant-navbar></x-tenant-navbar>
        <x-header></x-header>

        @php
            $badge = 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold';

            $keluhan = [
                'kode' => $id ?? 'KLH-2026-0012',
                'judul' => 'AC kamar utama tidak dingin',
                'deskripsi' => 'Sejak tadi malam sekitar pukul 22.00, AC di kamar tidur utama mulai meneteskan air cukup deras sampai membasahi lantai. Suhu AC juga tidak dingin meskipun sudah disetel di 18°C. Mohon penanganan teknisi segera.',
                'status' => 'Diproses',
                'prioritas' => 'Tinggi',
                'kategori' => 'AC & Sirkulasi',
                'tanggal' => '25 Nov 2026, 09:15 WIB',
                'unit' => 'Tower B - Unit 0502',
                'lokasi' => 'Kamar Tidur Utama',
            ];

            $statusClass = [
                'Menunggu' => 'bg-amber-100 text-amber-700',
                'Diproses' => 'bg-primary-50 text-primary-700',
                'Selesai'  => 'bg-emerald-50 text-emerald-700',
                'Ditolak'  => 'bg-red-100 text-red-600',
            ];
            $prioritasClass = [
                'Tinggi' => 'bg-red-100 text-red-600',
                'Sedang' => 'bg-amber-100 text-amber-600',
                'Rendah' => 'bg-gray-100 text-gray-500',
            ];

            $fotos = [
                ['src' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-01.jpg'],
                ['src' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-02.jpg'],
            ];

            $riwayat = [
                ['label' => 'Diproses', 'class' => 'bg-primary-50 text-primary-700', 'waktu' => '25 Nov 2026, 10:30 WIB', 'judul' => 'Teknisi Ditugaskan', 'isi' => 'Keluhan Anda sedang ditangani oleh teknisi Hendra Kurniawan.'],
                ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-700', 'waktu' => '25 Nov 2026, 09:20 WIB', 'judul' => 'Laporan Diterima', 'isi' => 'Laporan berhasil divalidasi dan masuk ke antrean penanganan.'],
                ['label' => 'Dibuat', 'class' => 'bg-gray-100 text-gray-600', 'waktu' => '25 Nov 2026, 09:15 WIB', 'judul' => 'Keluhan Diajukan', 'isi' => 'Anda mengirimkan keluhan melalui portal tenant.'],
            ];
        @endphp

        <section class="grid items-start gap-4 lg:grid-cols-2">
            {{-- Detail keluhan --}}
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $badge }} bg-gray-100 font-mono text-gray-500">{{ $keluhan['kode'] }}</span>
                    <span class="{{ $badge }} {{ $statusClass[$keluhan['status']] ?? 'bg-gray-100 text-gray-500' }}">{{ $keluhan['status'] }}</span>
                    <span class="{{ $badge }} {{ $prioritasClass[$keluhan['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">Prioritas {{ $keluhan['prioritas'] }}</span>
                    <span class="{{ $badge }} bg-blue-50 text-blue-700">{{ $keluhan['kategori'] }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-gray-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    {{ $keluhan['tanggal'] }}
                </p>

                <h2 class="mt-4 text-xl font-bold leading-snug text-gray-900">{{ $keluhan['judul'] }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $keluhan['deskripsi'] }}</p>

                <div class="mt-5 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Lokasi Keluhan</p>
                    <div class="mt-2 flex items-start gap-3">
                        <span class="material-symbols-outlined text-gray-500">location_on</span>
                        <div>
                            <p class="font-bold text-gray-800">{{ $keluhan['unit'] }}</p>
                            <p class="text-xs text-gray-500">{{ $keluhan['lokasi'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <span class="material-symbols-outlined text-[18px]! text-gray-500">image</span>
                        Foto Bukti
                        <span class="text-xs font-normal text-gray-400">({{ count($fotos) }} foto)</span>
                    </p>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        @foreach ($fotos as $foto)
                            <a href="{{ $foto['src'] }}" target="_blank" rel="noopener noreferrer"
                               class="group relative block aspect-4/3 overflow-hidden rounded-2xl bg-gray-200">
                                <img src="{{ $foto['src'] }}" alt="{{ $foto['nama'] }}"
                                     class="size-full object-cover transition duration-300 group-hover:scale-105">
                                <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-linear-to-t from-black/60 to-transparent p-2 text-white">
                                    <span class="truncate text-[10px]">{{ $foto['nama'] }}</span>
                                    <span class="material-symbols-outlined text-[16px]!">zoom_in</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Riwayat status --}}
            <div class="card shadow-sm lg:sticky lg:top-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Riwayat Status</h2>
                        <p class="text-xs text-gray-400">Perkembangan penanganan keluhan Anda</p>
                    </div>
                    <span class="{{ $badge }} bg-gray-100 text-gray-500">{{ count($riwayat) }} Aktivitas</span>
                </div>

                <ol class="relative mt-5 ml-2 border-l border-gray-200">
                    @foreach ($riwayat as $r)
                        <li class="relative pb-6 pl-6 last:pb-0">
                            <span class="absolute -left-[7px] top-1 grid size-3.5 place-items-center rounded-full bg-white ring-2 ring-primary">
                                <span class="size-1.5 rounded-full bg-primary"></span>
                            </span>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="{{ $badge }} {{ $r['class'] }}">{{ $r['label'] }}</span>
                                <span class="text-[11px] text-gray-400">{{ $r['waktu'] }}</span>
                            </div>

                            <p class="mt-2 text-sm font-bold text-gray-800">{{ $r['judul'] }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-gray-500">{{ $r['isi'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    </div>
</x-layout>
