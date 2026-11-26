<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Keluhan' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        @php
            $badge = 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold';

            $fotos = [
                ['src' => asset('images/foto_ac_bocor_01.jpg'),   'nama' => 'foto_ac_bocor_01.jpg'],
                ['src' => asset('images/genangan_parket_02.jpg'), 'nama' => 'genangan_parket_02.jpg'],
            ];

            $riwayat = [
                [
                    'label' => 'Menunggu Penugasan',
                    'class' => 'bg-amber-100 text-amber-700',
                    'waktu' => 'Hari Ini, 09:30 WIB',
                    'judul' => 'Sistem Otomatis (Tiket Masuk)',
                    'isi'   => 'Laporan tiket berhasil divalidasi oleh sistem dan masuk ke dalam antrean disposisi teknisi Tower B.',
                ],
                [
                    'label' => 'Laporan Dibuat',
                    'class' => 'bg-gray-100 text-gray-600',
                    'waktu' => 'Hari Ini, 09:15 WIB',
                    'judul' => 'Siti Rahmawati (Tenant)',
                    'isi'   => 'Tiket pengaduan diterbitkan melalui portal tenant dengan prioritas Tinggi.',
                    'file'  => ['nama' => 'foto_ac_bocor_01.jpg', 'info' => '1.8 MB • Unggahan Awal'],
                ],
            ];
        @endphp

        {{-- bento grid --}}
        <section class="grid items-start gap-4 lg:grid-cols-2">

            {{-- ================= KOLOM KIRI: detail keluhan ================= --}}
            <div class="card shadow-sm">
                {{-- badges --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $badge }} bg-gray-100 font-mono text-gray-500">KLH-20261120-001</span>
                    <span class="{{ $badge }} bg-amber-100 text-amber-700">
                        <span class="size-1.5 rounded-full bg-amber-500"></span> Menunggu
                    </span>
                    <span class="{{ $badge }} bg-red-100 text-red-600">
                        <span class="material-symbols-outlined text-[14px]!">priority_high</span> Prioritas Tinggi
                    </span>
                    <span class="{{ $badge }} bg-primary-50 text-primary-700">
                        <span class="size-1.5 rounded-full bg-gray-400"></span> AC &amp; Sirkulasi
                    </span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-gray-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    20 Nov 2026, 09:15 WIB (16 mnt lalu)
                </p>

                {{-- judul + deskripsi --}}
                <h1 class="mt-4 text-xl font-bold leading-snug">
                    Pipa Saluran AC Bocor &amp; Menggenangi Lantai Kamar Utama
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-gray-500">
                    Sejak tadi malam sekitar pukul 22.00, AC di kamar tidur utama mulai meneteskan air cukup deras
                    sampai membasahi lantai parket dan dinding mulai lembap. Suhu AC juga tidak dingin meskipun sudah
                    disetel di 18°C. Mohon penanganan teknisi segera sebelum merusak lantai kayu parket.
                </p>

                {{-- unit & lokasi --}}
                <div class="mt-5 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Unit &amp; Lokasi Gedung</p>
                    <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-gray-500">apartment</span>
                            <div>
                                <p class="font-bold">Tower B - Unit 0502 (Lantai 5)</p>
                                <p class="text-xs text-gray-500">Kamar Tidur Utama — Plafon dekat jendela balkon</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400">Tipe Hunian</p>
                            <p class="text-sm font-bold">2-Bedroom Suite</p>
                        </div>
                    </div>
                </div>

                {{-- foto bukti --}}
                <div class="mt-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="flex items-center gap-2 text-sm font-semibold">
                            <span class="material-symbols-outlined text-[18px]! text-gray-500">image</span>
                            Foto Bukti Kerusakan dari Tenant
                            <span class="text-xs font-normal text-gray-400">({{ count($fotos) }} Foto Terlampir)</span>
                        </p>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        @foreach ($fotos as $foto)
                            <a href="{{ $foto['src'] }}" target="_blank"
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

                {{-- info pelapor --}}
                <div class="mt-5 border-t border-gray-100 pt-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Informasi Pelapor / Tenant</p>
                        <span class="{{ $badge }} bg-primary-50 text-primary-700">
                            <span class="size-1.5 rounded-full bg-primary"></span> Tenant Aktif
                        </span>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-neutral-50 p-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/siti-rahmawati.jpg') }}" alt="Siti Rahmawati"
                                 class="size-12 rounded-full bg-gray-200 object-cover">
                            <div>
                                <p class="font-bold">Siti Rahmawati</p>
                                <p class="text-xs text-gray-400">Masa Sewa: s/d 31 Des 2027</p>
                                <p class="mt-1 flex flex-wrap gap-x-3 text-[11px] text-gray-500">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[13px]!">call</span> +62 812-8899-2341
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[13px]!">mail</span> siti.rm@gmail.com
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="#" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white px-3 text-xs font-semibold ring-1 ring-gray-200 transition hover:bg-gray-50">
                                <span class="material-symbols-outlined text-[16px]! text-primary">chat</span> WhatsApp
                            </a>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-white ring-1 ring-gray-200 transition hover:bg-gray-50" aria-label="Telepon">
                                <span class="material-symbols-outlined text-[18px]!">call</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- aksi --}}
                <div class="mt-5 grid grid-cols-2 gap-2 sm:flex sm:items-center">
                    <button type="button" class="inline-flex h-11 items-center justify-center gap-1.5 rounded-full bg-red-100 px-4 text-sm font-semibold text-red-600 transition hover:bg-red-200 sm:flex-1">
                        <span class="material-symbols-outlined text-[18px]!">close</span> Tolak Laporan
                    </button>
                    <button type="button" class="inline-flex h-11 items-center justify-center gap-1.5 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:flex-1" onclick="document.getElementById('modal-tugaskan').showModal()">
                        <span class="material-symbols-outlined text-[18px]!">engineering</span> Tugaskan Teknisi
                    </button>
                </div>
            </div>

            {{-- ================= KOLOM KANAN ================= --}}
            <div class="flex flex-col gap-4 lg:sticky lg:top-4">

                {{-- riwayat tindak lanjut + disposisi --}}
                <div class="card shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">Riwayat Tindak Lanjut</h2>
                            <p class="text-xs text-gray-400">Linimasa pembaruan status</p>
                        </div>
                        <span class="{{ $badge }} shrink-0 bg-gray-100 text-gray-500">{{ count($riwayat) }} Aktivitas Tercatat</span>
                    </div>

                    {{-- timeline --}}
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

                                <p class="mt-2 text-sm font-bold">{{ $r['judul'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-gray-500">{{ $r['isi'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        @php
            $teknisiList = [
                ['id' => 1, 'nama' => 'Hendra Kurniawan', 'status' => 'Tersedia', 'keahlian' => 'Spesialis AC & Pendingin',   'rating' => '4.9', 'selesai' => 52, 'aktif' => 1, 'foto' => asset('images/teknisi/hendra.jpg')],
                ['id' => 2, 'nama' => 'Rizky Pratama',    'status' => 'Tersedia', 'keahlian' => 'Kelistrikan & Mekanikal',    'rating' => '4.8', 'selesai' => 28, 'aktif' => 2, 'foto' => asset('images/teknisi/rizky.jpg')],
                ['id' => 3, 'nama' => 'Bambang Sudiro',   'status' => 'Bertugas', 'keahlian' => 'Plumbing & Sanitasi Air',    'rating' => '4.8', 'selesai' => 45, 'aktif' => 4, 'foto' => asset('images/teknisi/bambang.jpg')],
                ['id' => 4, 'nama' => 'Dimas Wahyudi',    'status' => 'Bertugas', 'keahlian' => 'Struktural & Fasilitas',     'rating' => '4.7', 'selesai' => 19, 'aktif' => 3, 'foto' => asset('images/teknisi/dimas.jpg')],
            ];

            $statusBadge = [
                'Tersedia' => 'bg-primary-50 text-primary-700',
                'Bertugas' => 'bg-amber-100 text-amber-700',
            ];
            $statusDot = [
                'Tersedia' => 'bg-emerald-500',
                'Bertugas' => 'bg-amber-500',
            ];
        @endphp

        {{-- ================= MODAL TUGASKAN TEKNISI ================= --}}
        <dialog id="modal-tugaskan"
                onclick="if (event.target === this) this.close()"
                class="m-auto w-[calc(100%-2rem)] max-w-md overflow-visible rounded-3xl bg-white p-0 shadow-xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">

            <form method="POST" action="#" class="flex max-h-[90dvh] flex-col">
                @csrf
                <input type="hidden" name="keluhan_id" value="KLH-2023-0841">

                {{-- header --}}
                <div class="flex items-start gap-3 p-5 pb-4">
                    <div class="grid size-11 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-bold leading-tight">Tugaskan Teknisi</h2>
                        <p class="text-xs text-gray-400">Pilih teknisi yang tersedia untuk menangani keluhan ini</p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="grid size-8 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]!">close</span>
                    </button>
                </div>

                {{-- konten scroll --}}
                <div class="flex-1 overflow-y-auto px-5">

                    {{-- ringkasan tiket --}}
                    <div class="rounded-2xl bg-neutral-50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs">
                                <span class="font-mono font-bold">KLH-2023-0841</span>
                                <span class="mx-1 text-gray-300">•</span>
                                <span class="text-gray-400">Hari ini, 14:15</span>
                            </p>
                            <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-1 text-[10px] font-semibold text-primary-700">
                                AC &amp; Sirkulasi
                            </span>
                        </div>
                        <p class="mt-2 text-sm font-medium">AC Mati &amp; Bocor di Ruang Tamu</p>
                        <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">apartment</span> Tower A – 1204
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">person</span> Budi Santoso
                            </span>
                        </p>
                    </div>

                    {{-- tingkat prioritas --}}
                    <label for="prioritas-tugas" class="mt-5 block text-sm font-semibold">Tingkat Prioritas Penanganan</label>
                    <div class="relative mt-2">
                        <select id="prioritas-tugas" name="prioritas"
                                class="h-11 w-full appearance-none rounded-xl bg-neutral-50 pl-4 pr-10 text-sm font-medium ring-1 ring-gray-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="tinggi" selected>Tinggi (Segera / &lt; 4 Jam)</option>
                            <option value="sedang">Sedang (&lt; 24 Jam)</option>
                            <option value="rendah">Rendah (&lt; 3 Hari)</option>
                        </select>
                        <span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400">expand_more</span>
                    </div>

                    {{-- pilih teknisi --}}
                    <div class="mt-5 flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold">
                            Pilih Teknisi <span class="font-normal text-gray-400">({{ count($teknisiList) }} Terdaftar)</span>
                        </p>
                        <p class="hidden text-[11px] text-gray-400 sm:block">Pilih salah satu teknisi yang kompeten &amp; tersedia</p>
                    </div>

                    <div class="mt-3 flex flex-col gap-2.5">
                        @foreach ($teknisiList as $t)
                            <label class="group flex cursor-pointer items-center gap-3 rounded-2xl border-2 border-transparent bg-neutral-50 p-3 transition hover:bg-neutral-100 has-checked:border-tertiary has-checked:bg-white has-checked:shadow-sm">
                                <input type="radio" name="teknisi_id" value="{{ $t['id'] }}" class="sr-only" required @checked($loop->first)>

                                {{-- avatar + dot status --}}
                                <div class="relative shrink-0">
                                    <img src="{{ $t['foto'] }}" alt="{{ $t['nama'] }}" class="size-11 rounded-full bg-gray-200 object-cover">
                                    <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full ring-2 ring-white {{ $statusDot[$t['status']] }}"></span>
                                </div>

                                {{-- info --}}
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-sm font-bold">{{ $t['nama'] }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusBadge[$t['status']] }}">{{ $t['status'] }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500">{{ $t['keahlian'] }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-1.5 text-[11px] text-gray-500">
                                        <span class="text-gray-300">•</span>
                                        <span>{{ $t['selesai'] }} selesai</span>
                                        <span class="text-gray-300">•</span>
                                        <span>{{ $t['aktif'] }} Tugas Aktif</span>
                                    </p>
                                </div>

                                {{-- indikator pilihan --}}
                                <span class="grid size-6 shrink-0 place-items-center rounded-full bg-gray-100 text-transparent transition group-has-checked:bg-tertiary group-has-checked:text-white">
                                    <span class="material-symbols-outlined text-[16px]!">check</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                </div>

                {{-- footer --}}
                <div class="flex items-center justify-end gap-2 p-5 pt-4">
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="h-11 rounded-full bg-gray-100 px-5 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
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
    </div>

    
</x-layout>